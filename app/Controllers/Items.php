<?php

namespace App\Controllers;

use App\Models\HistorialModel;
use App\Models\ItemModel;
use App\Models\JardinModel;

class Items extends BaseController
{
    private ItemModel $items;

    public function __construct()
    {
        $this->items = new ItemModel();
    }

    // Id del usuario: SIEMPRE sale de la sesión, nunca de lo que manda el navegador
    private function uid(): int
    {
        return (int) session()->get('usuario_id');
    }

    // Busca un ítem que pertenezca al usuario logueado
    private function propio(int $id): ?array
    {
        return $this->items->where('usuario_id', $this->uid())->find($id);
    }

    private function noEncontrado()
    {
        return $this->response->setStatusCode(404)
                              ->setJSON(['mensaje' => 'Ítem no encontrado.']);
    }

    private function validar()
    {
        $reglas = [
            'titulo'            => 'required|max_length[120]',
            'categoria_id'      => 'required|is_not_unique[categorias.id]',
            'fecha_vencimiento' => 'required|valid_date[Y-m-d]',
            'monto'             => 'permit_empty|decimal',
        ];
        $mensajes = [
            'titulo'            => ['required' => 'El título es obligatorio.'],
            'categoria_id'      => ['required' => 'Elegí una categoría.',
                                    'is_not_unique' => 'La categoría no existe.'],
            'fecha_vencimiento' => ['required' => 'La fecha es obligatoria.',
                                    'valid_date' => 'La fecha no es válida.'],
            'monto'             => ['decimal' => 'El monto debe ser un número.'],
        ];

        if (! $this->validate($reglas, $mensajes)) {
            return $this->response->setStatusCode(422)
                                  ->setJSON(['errores' => $this->validator->getErrors()]);
        }
        return null;
    }

    private function datos(): array
    {
        $monto = $this->request->getPost('monto');

        return [
            'categoria_id'      => (int) $this->request->getPost('categoria_id'),
            'titulo'            => trim((string) $this->request->getPost('titulo')),
            'descripcion'       => trim((string) $this->request->getPost('descripcion')),
            'fecha_vencimiento' => $this->request->getPost('fecha_vencimiento'),
            'monto'             => ($monto === '' || $monto === null) ? null : $monto,
        ];
    }

    private function historial(int $itemId, string $accion, ?array $detalle = null): void
    {
        (new HistorialModel())->insert([
            'item_id'    => $itemId,
            'usuario_id' => $this->uid(),
            'accion'     => $accion,
            'detalle'    => $detalle ? json_encode($detalle, JSON_UNESCAPED_UNICODE) : null,
        ]);
    }

    /* ---------- Acciones (el CRUD) ---------- */

    // READ
    public function listar()
    {
        $items = $this->items
            ->select('items.*, categorias.nombre AS categoria, categorias.color')
            ->join('categorias', 'categorias.id = items.categoria_id')
            ->where('items.usuario_id', $this->uid())
            ->orderBy('items.completado', 'ASC')
            ->orderBy('items.fecha_vencimiento', 'ASC')
            ->findAll();

        return $this->response->setJSON($items);
    }

    // CREATE
    public function crear()
    {
        if ($error = $this->validar()) {
            return $error;
        }

        $datos = $this->datos();
        $datos['usuario_id'] = $this->uid();

        $id = $this->items->insert($datos, true);
        $this->historial($id, 'crear', $datos);

        return $this->response->setJSON(['ok' => true, 'id' => $id]);
    }

    // UPDATE
    public function editar(int $id)
    {
        if (! $this->propio($id)) {
            return $this->noEncontrado();
        }
        if ($error = $this->validar()) {
            return $error;
        }

        $datos = $this->datos();
        $this->items->update($id, $datos);
        $this->historial($id, 'editar', $datos);

        return $this->response->setJSON(['ok' => true]);
    }

    // Marcar como completado: suma 1 de agua a la planta
    public function completar(int $id)
    {
        $item = $this->propio($id);
        if (! $item) {
            return $this->noEncontrado();
        }

        if (! $item['completado']) {
            $db = db_connect();
            $db->transStart();

            $this->items->update($id, [
                'completado'       => 1,
                'fecha_completado' => date('Y-m-d H:i:s'),
            ]);
            $db->table('jardin')
               ->set('agua', 'agua + 1', false)
               ->where('usuario_id', $this->uid())
               ->update();

            $db->transComplete();
            $this->historial($id, 'completar', ['titulo' => $item['titulo']]);
        }

        $jardin = (new JardinModel())->where('usuario_id', $this->uid())->first();

        return $this->response->setJSON(['ok' => true, 'agua' => (int) $jardin['agua']]);
    }

    // DELETE (soft delete: el Modelo completa deleted_at)
    public function eliminar(int $id)
    {
        $item = $this->propio($id);
        if (! $item) {
            return $this->noEncontrado();
        }

        $this->items->delete($id);
        $this->historial($id, 'eliminar', ['titulo' => $item['titulo']]);

        return $this->response->setJSON(['ok' => true]);
    }

        // Progreso por categoría: total de ítems y cuántos están completados
    public function progreso()
    {
        $sql = 'SELECT c.id, c.nombre, c.color,
                       COUNT(i.id) AS total,
                       COALESCE(SUM(i.completado), 0) AS completados
                FROM categorias c
                LEFT JOIN items i
                       ON i.categoria_id = c.id
                      AND i.usuario_id = ?
                      AND i.deleted_at IS NULL
                GROUP BY c.id, c.nombre, c.color
                ORDER BY c.id';

        $filas = db_connect()->query($sql, [$this->uid()])->getResultArray();

        return $this->response->setJSON($filas);
    }

}

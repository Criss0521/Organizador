<?php

namespace App\Controllers;

class Historial extends BaseController
{
    public function index()
    {
        // Se consulta con el builder (no con ItemModel) a propósito:
        // el Modelo oculta los ítems eliminados, y acá queremos verlos.
        $registros = db_connect()->table('historial_items h')
            ->select('h.accion, h.fecha, i.titulo, i.deleted_at')
            ->join('items i', 'i.id = h.item_id')
            ->where('h.usuario_id', (int) session()->get('usuario_id'))
            ->orderBy('h.id', 'DESC')
            ->limit(200)
            ->get()
            ->getResultArray();

        return view('historial', [
            'nombre'    => session()->get('nombre'),
            'registros' => $registros,
        ]);
    }
}
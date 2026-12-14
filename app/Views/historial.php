<?php

/**
 * @var string $nombre
 * @var array  $registros
 */

$etiquetas = [
    'crear'     => 'Creado',
    'editar'    => 'Editado',
    'completar' => 'Completado',
    'eliminar'  => 'Eliminado',
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Organizador - Historial</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/tema.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/principal.css') ?>">
</head>
<body>
<?= view('partes/encabezado') ?>
<div class="layout sin-derecha">

    <?= view('partes/sidebar', ['activo' => 'historial', 'nombre' => $nombre]) ?>

    <main class="contenido">
        <section class="tarjeta">
            <h2>Historial de cambios</h2>
            <p class="suave">Registro de todo lo que hiciste. Los ítems eliminados siguen guardados (soft delete).</p>

            <?php if (empty($registros)): ?>
                <p class="vacio">Todavía no hay movimientos.</p>
            <?php else: ?>
                <div class="tabla-scroll">
                    <table class="tabla">
                        <thead>
                            <tr><th>Fecha</th><th>Acción</th><th>Ítem</th></tr>
                        </thead>
                        <tbody>
                        <?php foreach ($registros as $r): ?>
                            <tr>
                                <td><?= esc(date('d/m/Y H:i', strtotime($r['fecha']))) ?></td>
                                <td>
                                    <span class="chip chip-<?= esc($r['accion']) ?>">
                                        <?= esc($etiquetas[$r['accion']] ?? $r['accion']) ?>
                                    </span>
                                </td>
                                <td>
                                    <?= esc($r['titulo']) ?>
                                    <?php if ($r['deleted_at']): ?>
                                        <span class="suave">(eliminado)</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </main>

</div>
</body>
</html>
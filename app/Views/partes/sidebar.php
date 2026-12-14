<?php
/**
 * @var string $activo
 * @var string $nombre
 */
?>

<aside class="sidebar">
    <h1>Organizador</h1>
    <nav>
        <a href="<?= base_url() ?>" class="<?= $activo === 'items' ? 'activo' : '' ?>">Mis ítems</a>
        <a href="<?= base_url('calendario') ?>" class="<?= $activo === 'calendario' ? 'activo' : '' ?>">Calendario</a>
        <a href="<?= base_url('historial') ?>" class="<?= $activo === 'historial' ? 'activo' : '' ?>">Historial</a>
    </nav>
    <div class="usuario">
        <span><?= esc($nombre) ?></span>
        <a href="<?= base_url('auth/logout') ?>">Cerrar sesión</a>
    </div>
</aside>
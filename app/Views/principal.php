<?php
/**
 * @var string $nombre
 * @var array  $categorias
 * @var int    $agua
 */
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Organizador</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/tema.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/principal.css') ?>">
</head>
<body>
<?= view('partes/encabezado') ?>
<div class="layout">

        <?= view('partes/sidebar', ['activo' => 'items', 'nombre' => $nombre]) ?>

    <main class="contenido">
        <section class="tarjeta">
            <h2 id="titulo-form">Nuevo ítem</h2>
            <form id="form-item">
                <input type="hidden" id="item-id">
                <input class="ancho" type="text" name="titulo" placeholder="Título" maxlength="120" required>
                <select name="categoria_id" required>
                    <option value="">Categoría</option>
                    <?php foreach ($categorias as $c): ?>
                        <option value="<?= (int) $c['id'] ?>"><?= esc($c['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
                <input type="date" name="fecha_vencimiento" required>
                <input type="number" name="monto" step="0.01" min="0" placeholder="Monto (opcional)">
                <textarea class="ancho" name="descripcion" rows="2" placeholder="Descripción (opcional)"></textarea>
                <div class="ancho acciones">
                    <button type="submit">Guardar</button>
                    <button type="button" id="cancelar" class="secundario" hidden>Cancelar</button>
                </div>
                <p class="ancho mensaje" id="msg-item"></p>
            </form>
        </section>

        <section class="tarjeta">
            <h2>Mis ítems</h2>
            <div id="avisos"></div>
            <ul id="lista-items" class="lista"></ul>
        </section>
    </main>

        <aside class="panel-derecho">
        <section class="tarjeta planta-card" id="planta" data-agua="<?= (int) $agua ?>">
            <h2>Mi planta</h2>
            <div class="planta-dibujo" id="planta-dibujo" aria-hidden="true"></div>
            <p class="planta-etapa" id="planta-etapa"></p>
            <div class="barra"><div class="barra-relleno" id="planta-barra"></div></div>
            <p class="suave" id="planta-texto"></p>
            <p class="suave">Agua acumulada: <strong id="agua"><?= (int) $agua ?></strong></p>
        </section>
        <section class="tarjeta">
            <h2>Mi progreso</h2>
            <div id="progreso"></div>
        </section>
    </aside>

</div>

<script>const BASE_URL = "<?= base_url() ?>";</script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="<?= base_url('assets/js/planta.js') ?>"></script>
<script src="<?= base_url('assets/js/items.js') ?>"></script>
</body>
</html>
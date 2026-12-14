<?php
/**
 * @var string $nombre
 */
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Organizador - Calendario</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/tema.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/principal.css') ?>">
</head>
<body>
<?= view('partes/encabezado') ?>
<div class="layout sin-derecha">

    <?= view('partes/sidebar', ['activo' => 'calendario', 'nombre' => $nombre]) ?>

    <main class="contenido">
        <section class="tarjeta">
            <h2>Calendario</h2>
            <p class="suave">Hacé clic en un día para crear un ítem con esa fecha.</p>
            <div id="calendario"></div>
        </section>
    </main>

</div>

<script>const BASE_URL = "<?= base_url() ?>";</script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fullcalendar/core@6.1.15/locales/es.global.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="<?= base_url('assets/js/calendario.js') ?>"></script>
</body>
</html>
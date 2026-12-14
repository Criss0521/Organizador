<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Organizador - Crear cuenta</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/tema.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/auth.css') ?>">
</head>
<body>
<main class="caja">
    <h1>Organizador</h1>

    <form id="form-registro">
        <h2>Crear cuenta</h2>
        <input type="text" name="nombre" placeholder="Nombre" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Contraseña (mínimo 6)" required>
        <button type="submit">Registrarme</button>
        <p class="mensaje" id="msg-registro"></p>
        <p>¿Ya tenés cuenta? <a href="<?= base_url('login') ?>">Iniciar sesión</a></p>
    </form>
</main>

<script>const BASE_URL = "<?= base_url() ?>";</script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="<?= base_url('assets/js/auth.js') ?>"></script>
</body>
</html>
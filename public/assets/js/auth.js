$(function () {
    function enviar(url, $form, $msg) {
        $msg.text('');
        $.ajax({
            url: BASE_URL + url,
            method: 'POST',
            data: $form.serialize(),
            dataType: 'json'
        })
        .done(function () {
            window.location.href = BASE_URL;
        })
        .fail(function (xhr) {
            const r = xhr.responseJSON || {};
            let texto = r.mensaje || 'Ocurrió un error. Intentá de nuevo.';
            if (r.errores) {
                texto = Object.values(r.errores).join(' ');
            }
            $msg.text(texto);
        });
    }

    $('#form-login').on('submit', function (e) {
        e.preventDefault();
        enviar('auth/login', $(this), $('#msg-login'));
    });

    $('#form-registro').on('submit', function (e) {
        e.preventDefault();
        enviar('auth/registro', $(this), $('#msg-registro'));
    });
});
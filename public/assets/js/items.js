$(function () {
    const $lista = $('#lista-items');
    const $form  = $('#form-item');
    const $msg   = $('#msg-item');
    let items = [];

    function post(url, datos) {
        return $.ajax({ url: BASE_URL + url, method: 'POST', data: datos, dataType: 'json' });
    }

    // Días que faltan para la fecha (negativo = ya venció)
    function diasHasta(fechaISO) {
        const hoy = new Date(); hoy.setHours(0, 0, 0, 0);
        const f = new Date(fechaISO + 'T00:00:00');
        return Math.round((f - hoy) / 86400000);
    }

    function estado(it) {
        if (Number(it.completado)) return 'completado';
        const d = diasHasta(it.fecha_vencimiento);
        if (d < 0) return 'vencido';
        if (d <= 3) return 'pronto';
        return 'ok';
    }

    const ETIQUETAS = { completado: 'Completado', vencido: 'Vencido', pronto: 'Vence pronto' };

        // Avisos de vencimiento (usa estado() que ya existe)
    function pintarAvisos() {
        let vencidos = 0, pronto = 0;
        items.forEach(function (it) {
            const e = estado(it);
            if (e === 'vencido') vencidos++;
            if (e === 'pronto') pronto++;
        });

        const $a = $('#avisos').empty();
        if (vencidos) {
            $a.append($('<div class="aviso aviso-vencido">').text(
                '⚠️ Tenés ' + vencidos + (vencidos === 1 ? ' ítem vencido.' : ' ítems vencidos.')));
        }
        if (pronto) {
            $a.append($('<div class="aviso aviso-pronto">').text(
                '⏰ ' + pronto + (pronto === 1 ? ' ítem vence' : ' ítems vencen') +
                ' en los próximos 3 días.'));
        }
    }

    // Mensaje flotante de felicitación
    function toast(texto) {
        const $t = $('<div class="toast">').text(texto).appendTo('body');
        setTimeout(function () { $t.addClass('visible'); }, 10);
        setTimeout(function () {
            $t.removeClass('visible');
            setTimeout(function () { $t.remove(); }, 400);
        }, 3500);
    }

    // Barras de progreso por categoría
    let completasPrevias = null;   // null = todavía no cargó nunca
    let todoPrevio = false;

    function cargarProgreso() {
        $.getJSON(BASE_URL + 'items/progreso', function (cats) {
            const $p = $('#progreso').empty();
            const ahora = {};
            let totalGlobal = 0, hechosGlobal = 0;

            cats.forEach(function (c) {
                const total  = Number(c.total);
                const hechos = Number(c.completados);
                const pct    = total ? Math.round(hechos / total * 100) : 0;
                const lista  = total > 0 && hechos === total;
                totalGlobal += total;
                hechosGlobal += hechos;
                ahora[c.id] = lista;

                const $fila = $('<div class="prog">');
                $fila.append($('<div class="prog-cab">').append(
                    $('<span>').text(c.nombre),
                    $('<span>').text(total ? hechos + '/' + total : 'sin ítems')
                ));
                $fila.append($('<div class="barra">').append(
                    $('<div class="barra-relleno">').css({ width: pct + '%', background: c.color })
                ));
                if (lista) $fila.append($('<span class="prog-ok">').text('🎉 ¡Completada!'));
                $p.append($fila);

                // Felicitación solo cuando la categoría ACABA de completarse
                if (completasPrevias && lista && !completasPrevias[c.id]) {
                    toast('🎉 ¡Completaste todos tus ítems de ' + c.nombre + '!');
                }
            });

            const todoAhora = totalGlobal > 0 && hechosGlobal === totalGlobal;
            if (todoAhora) {
                $p.append($('<p class="prog-todo">').text('🏆 ¡Completaste todo!'));
            }
            if (completasPrevias !== null && todoAhora && !todoPrevio) {
                toast('🏆 ¡Felicitaciones! Completaste todos tus ítems.');
            }

            completasPrevias = ahora;
            todoPrevio = todoAhora;
        });
    }

    function pintar() {
        pintarAvisos();
        $lista.empty();
        if (!items.length) {
            $lista.append($('<li class="vacio">').text('Todavía no tenés ítems. Creá el primero arriba.'));
            return;
        }
        items.forEach(function (it) {
            const est = estado(it);
            const $li = $('<li class="item">')
                .addClass('est-' + est)
                .css('border-left-color', it.color)
                .data('id', it.id);

            let meta = it.categoria + ' · vence ' + it.fecha_vencimiento;
            if (it.monto) meta += ' · $' + it.monto;

            const $info = $('<div class="info">');
            $info.append($('<strong>').text(it.titulo));
            $info.append($('<span class="meta">').text(meta));
            if (it.descripcion) $info.append($('<span class="desc">').text(it.descripcion));
            if (ETIQUETAS[est]) $info.append($('<span class="estado">').text(ETIQUETAS[est]));

            const $bot = $('<div class="botones">');
            if (!Number(it.completado)) {
                $bot.append($('<button class="mini" data-accion="completar">').text('Completar'));
            }
            $bot.append($('<button class="mini secundario" data-accion="editar">').text('Editar'));
            $bot.append($('<button class="mini peligro" data-accion="eliminar">').text('Eliminar'));

            $li.append($info, $bot);
            $lista.append($li);
        });
    }

    function cargar() {
        $.getJSON(BASE_URL + 'items/listar', function (data) {
            items = data;
            pintar();
        });
        cargarProgreso();
    }

    function reiniciarForm() {
        $form[0].reset();
        $('#item-id').val('');
        $('#titulo-form').text('Nuevo ítem');
        $('#cancelar').prop('hidden', true);
        $msg.text('');
    }

    // Crear o editar
    $form.on('submit', function (e) {
        e.preventDefault();
        $msg.text('');
        const id  = $('#item-id').val();
        const url = id ? 'items/editar/' + id : 'items/crear';

        post(url, $form.serialize())
            .done(function () { reiniciarForm(); cargar(); })
            .fail(function (xhr) {
                const r = xhr.responseJSON || {};
                $msg.text(r.errores ? Object.values(r.errores).join(' ')
                                    : (r.mensaje || 'Ocurrió un error.'));
            });
    });

    $('#cancelar').on('click', reiniciarForm);

    // Botones de cada fila (delegación de eventos: las filas se crean dinámicamente)
    $lista.on('click', 'button[data-accion]', function () {
        const accion = $(this).data('accion');
        const id = $(this).closest('li').data('id');
        const it = items.find(function (x) { return Number(x.id) === Number(id); });

        if (accion === 'completar') {
            post('items/completar/' + id).done(function (r) {
                Planta.actualizar(r.agua);
                cargar();
            });
        }
        if (accion === 'eliminar') {
            if (confirm('¿Eliminar "' + it.titulo + '"?')) {
                post('items/eliminar/' + id).done(cargar);
            }
        }
        if (accion === 'editar') {
            $('#item-id').val(it.id);
            $form.find('[name=titulo]').val(it.titulo);
            $form.find('[name=categoria_id]').val(it.categoria_id);
            $form.find('[name=fecha_vencimiento]').val(it.fecha_vencimiento);
            $form.find('[name=monto]').val(it.monto || '');
            $form.find('[name=descripcion]').val(it.descripcion || '');
            $('#titulo-form').text('Editar ítem');
            $('#cancelar').prop('hidden', false);
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    });

        // Si llega desde el calendario (?fecha=YYYY-MM-DD), precarga la fecha
    const fechaParam = new URLSearchParams(window.location.search).get('fecha');
    if (fechaParam) {
        $form.find('[name=fecha_vencimiento]').val(fechaParam);
        $form.find('[name=titulo]').trigger('focus');
    }

    cargar();
});
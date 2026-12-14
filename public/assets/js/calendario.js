$(function () {
    $.getJSON(BASE_URL + 'items/listar', function (items) {

        // Cada ítem se convierte en un evento con el color de su categoría
        const eventos = items.map(function (it) {
            const hecho = Number(it.completado) === 1;
            return {
                title: (hecho ? '✓ ' : '') + it.titulo,
                start: it.fecha_vencimiento,
                allDay: true,
                color: it.color,
                classNames: hecho ? ['ev-completado'] : []
            };
        });

        const calendario = new FullCalendar.Calendar(document.getElementById('calendario'), {
            locale: 'es',
            firstDay: 1,
            height: 'auto',
            headerToolbar: { left: 'prev,next today', center: 'title', right: '' },
            buttonText: { today: 'Hoy' },
            events: eventos,
            dateClick: function (info) {
                // Va a la pantalla principal con la fecha elegida
                window.location.href = BASE_URL + '?fecha=' + info.dateStr;
            }
        });

        calendario.render();
    });
});
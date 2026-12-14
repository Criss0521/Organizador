const Planta = (function () {
        // Cada cuántas tareas completadas la planta pasa a la etapa siguiente
    const TAREAS_POR_ETAPA = 15;

    const FORMAS = [
        { emoji: '🌰', nombre: 'Semilla' },
        { emoji: '🌱', nombre: 'Brote' },
        { emoji: '🌿', nombre: 'Planta joven' },
        { emoji: '🪴', nombre: 'Planta grande' },
        { emoji: '🌳', nombre: 'Árbol frondoso' }
    ];

    // Arma las etapas: la 1ª empieza en 0, la 2ª en 15, la 3ª en 30, etc.
    const ETAPAS = FORMAS.map(function (forma, i) {
        return { desde: i * TAREAS_POR_ETAPA, emoji: forma.emoji, nombre: forma.nombre };
    });

    let etapaActual = null;

    // Qué posición del arreglo corresponde a esa cantidad de agua
    function indiceDe(agua) {
        let idx = 0;
        ETAPAS.forEach(function (e, i) {
            if (agua >= e.desde) idx = i;
        });
        return idx;
    }

    function actualizar(agua) {
        agua = Number(agua) || 0;
        const idx = indiceDe(agua);
        const etapa = ETAPAS[idx];
        const siguiente = ETAPAS[idx + 1];

        $('#agua').text(agua);
        $('#planta-dibujo').text(etapa.emoji);
        $('#planta-etapa').text(etapa.nombre);

        // Progreso hacia la próxima etapa
        let porcentaje = 100;
        let texto = '¡Tu planta llegó al máximo!';
        if (siguiente) {
            const falta = siguiente.desde - agua;
            porcentaje = ((agua - etapa.desde) / (siguiente.desde - etapa.desde)) * 100;
            texto = 'Te ' + (falta === 1 ? 'falta 1 tarea' : 'faltan ' + falta + ' tareas') +
                    ' para: ' + siguiente.nombre;
        }
        $('#planta-barra').css('width', porcentaje + '%');
        $('#planta-texto').text(texto);

        // Si pasó a una etapa nueva (y no es la carga inicial): animación y felicitación
        if (etapaActual !== null && idx > etapaActual) {
            $('#planta-dibujo').removeClass('crece');
            void document.getElementById('planta-dibujo').offsetWidth; // reinicia la animación
            $('#planta-dibujo').addClass('crece');
            $('#planta-texto').text('🎉 ¡Felicitaciones! Tu planta ahora es: ' + etapa.nombre);
        }
        etapaActual = idx;
    }

    // Al cargar la página, lee el agua que dejó PHP en el atributo data-agua
    $(function () {
        actualizar($('#planta').data('agua'));
    });

    return { actualizar: actualizar };
})();
$(document).ready(function() {
    $('#formTramite').on('submit', function(e) {
        e.preventDefault();
        if (!$('#ciudadanoId').val()) {
            Swal.fire('Error', 'Debe seleccionar un ciudadano', 'warning');
            return;
        }
        showLoading();
        $.post('/Muni-IA/tramites', $(this).serialize(), function(r) {
            hideLoading();
            if (r.success) {
                Swal.fire('Registrado', 'Trámite ' + r.codigo + ' creado', 'success').then(function() {
                    location.href = '/Muni-IA/tramites/' + r.id;
                });
            } else {
                Swal.fire('Error', r.error || 'Error al registrar', 'error');
            }
        });
    });

    $('#formCiudadano').on('submit', function(e) {
        e.preventDefault();
        $.post('/Muni-IA/ciudadanos', $(this).serialize(), function(r) {
            location.reload();
        }).fail(function(xhr) {
            Swal.fire('Error', 'Error al crear ciudadano', 'error');
        });
    });

    $('#buscarDoc').on('keypress', function(e) {
        if (e.which === 13) { e.preventDefault(); buscarCiudadano(); }
    });

    $('select[name=fk_tipo_tramite_id]').on('change', function() {
        var opt = $(this).find('option:selected');
        if (opt.val()) {
            $('select[name=complejidad]').val(opt.data('complejidad'));
        }
    });
});

function buscarCiudadano() {
    var q = $('#buscarDoc').val();
    if (!q) return;
    var tipo = q.length === 11 ? 'ruc' : 'dni';
    if (q.length > 3 && isNaN(q)) tipo = 'nombre';

    $.post('/Muni-IA/ciudadanos/buscar', { q: q, tipo: tipo }, function(data) {
        if (data.length === 1) {
            seleccionarCiudadano(data[0]);
        } else if (data.length > 1) {
            var opts = '';
            data.forEach(function(c) {
                var nombre = c.nombres || c.razon_social || '';
                opts += '<a class="dropdown-item" href="#" onclick="seleccionarCiudadano(' + JSON.stringify(c).replace(/"/g, "'") + ')">' + nombre + ' ' + (c.apellidos || '') + ' - ' + c.num_documento + '</a>';
            });
            Swal.fire({ title: 'Seleccionar Ciudadano', html: '<div class="list-group">' + opts + '</div>', showConfirmButton: false });
        } else {
            Swal.fire('No encontrado', '¿Desea registrar un nuevo ciudadano?', 'question').then(function(r) {
                if (r.isConfirmed) $('#modalCiudadano').modal('show');
            });
        }
    });
}

function seleccionarCiudadano(c) {
    $('#ciudadanoId').val(c.id);
    $('#buscarDoc').val(c.num_documento);
    var nombre = c.nombres || c.razon_social || '';
    $('#datosCiudadano').html('<strong>' + nombre + ' ' + (c.apellidos || '') + '</strong><br><small>' + c.tipo_documento + ': ' + c.num_documento + '</small>');
}

function togglePersonaForm() {
    var val = $('select[name=tipo_persona]').val();
    $('#formNatural').toggle(val === 'NATURAL');
    $('#formJuridica').toggle(val === 'JURIDICA');
}

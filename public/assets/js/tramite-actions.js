(function() {
    'use strict';

    var tramiteShowActualId = null;
    var modalEl = document.getElementById('modalTramiteShow');

    // ─── Abrir modal show ───
    window.abrirModalTramiteShow = function(id) {
        if (!modalEl) modalEl = document.getElementById('modalTramiteShow');
        if (!modalEl) return;
        var modal = new bootstrap.Modal(modalEl);
        document.getElementById('modalTramiteShowTitle').innerHTML = '<i class="fas fa-file-alt me-2"></i>Cargando trámite...';
        var body = document.getElementById('modalTramiteShowBody');
        body.innerHTML = '<div style="display:flex;align-items:center;justify-content:center;min-height:300px"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Cargando...</span></div></div>';
        modal.show();

        fetch('/Muni-IA/tramites/' + id, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        }).then(function(r) {
            if (!r.ok) throw new Error('Error ' + r.status);
            return r.json();
        }).then(function(res) {
            var body = document.getElementById('modalTramiteShowBody');
            if (res.html) {
                document.getElementById('modalTramiteShowTitle').innerHTML = '<i class="fas fa-file-alt me-2"></i>Trámite';
                body.removeAttribute('style');
                body.innerHTML = res.html;
                tramiteShowActualId = id;
            } else {
                body.innerHTML = '<div class="p-4 text-center text-muted">Error al cargar el trámite</div>';
            }
        }).catch(function() {
            var body = document.getElementById('modalTramiteShowBody');
            if (body) body.innerHTML = '<div class="p-4 text-center text-muted">Error al cargar el trámite</div>';
        });
    };

    // ─── Event delegation: captura submits de forms .action-form dentro del modal ───
    document.addEventListener('submit', function(e) {
        var form = e.target;
        if (!form || !form.classList.contains('action-form')) return;
        if (!modalEl || !modalEl.classList.contains('show')) return;
        e.preventDefault();
        procesarAccion(form);
    });

    // ─── Procesar acción vía AJAX ───
    function procesarAccion(form) {
        var action = form.action;
        var btn = form.querySelector('button[type=submit]');
        var origHtml = '';
        if (btn) {
            origHtml = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Procesando...';
        }

        fetch(action, {
            method: 'POST',
            body: new FormData(form),
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        }).then(function(r) {
            return r.json().catch(function() {
                return { success: false, error: 'Error de conexión con el servidor' };
            });
        }).then(function(res) {
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = origHtml;
            }
            mostrarResultado(res);
        });
    }

    // ─── Mostrar resultado con SweetAlert2 ───
    function mostrarResultado(res) {
        if (!window.Swal) {
            alert(res.success ? (res.message || 'Operación exitosa') : (res.error || 'Error'));
            if (res.success) location.reload();
            return;
        }

        if (res.success) {
            if (modalEl) {
                var bsModal = bootstrap.Modal.getInstance(modalEl);
                if (bsModal) bsModal.hide();
            }
            setTimeout(function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Operación exitosa',
                    text: res.message || 'Acción completada correctamente',
                    confirmButtonColor: '#0c2e69',
                    confirmButtonText: 'Aceptar',
                    allowOutsideClick: false,
                    target: document.body,
                    backdrop: true,
                    position: 'center'
                }).then(function() {
                    location.reload();
                });
            }, 350);
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: res.error || 'No se pudo completar la acción',
                confirmButtonColor: '#0c2e69',
                confirmButtonText: 'Aceptar',
                target: document.body,
                backdrop: true,
                position: 'center'
            });
        }
    }

    // ─── Subir documento (event delegation) ───
    document.addEventListener('submit', function(e) {
        var form = e.target;
        if (!form || form.id !== 'formDocumento') return;
        if (!modalEl || !modalEl.classList.contains('show')) return;
        e.preventDefault();
        subirDocumento(form);
    });

    function subirDocumento(form) {
        var formData = new FormData(form);
        var btn = form.querySelector('button[type=submit]');
        var origHtml = '';
        if (btn) {
            origHtml = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Subiendo...';
        }

        fetch('/Muni-IA/tramites/' + tramiteShowActualId + '/documentos/subir', {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        }).then(function(r) {
            return r.json().catch(function() {
                return { success: false, error: 'Error de conexión' };
            });
        }).then(function(res) {
            if (res.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Documento subido',
                    text: 'El documento se subió correctamente',
                    confirmButtonColor: '#0c2e69',
                    confirmButtonText: 'Aceptar',
                    target: document.body,
                    backdrop: true,
                    position: 'center'
                }).then(function() {
                    abrirModalTramiteShow(tramiteShowActualId);
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error al subir',
                    text: res.error || 'No se pudo subir el documento',
                    confirmButtonColor: '#0c2e69',
                    confirmButtonText: 'Aceptar',
                    target: document.body,
                    backdrop: true,
                    position: 'center'
                });
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = origHtml;
                }
            }
        });
    }

})();
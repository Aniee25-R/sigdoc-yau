/* ═══════════════════════════════════════════════
   SIGED-PAT — Módulo Usuarios
   ═══════════════════════════════════════════════ */
'use strict';

(function () {

    /* ──────────────────────────────────────────
       TOAST
    ────────────────────────────────────────── */
    var _toastTimer = null;

    function showToast(opts) {
        var wrap  = document.getElementById('usu-toast-wrap');
        var icon  = document.getElementById('usu-toast-icon');
        var title = document.getElementById('usu-toast-title');
        var text  = document.getElementById('usu-toast-text');
        var bar   = document.getElementById('usu-toast-bar');
        var btn   = document.getElementById('usu-toast-btn');
        if (!wrap) return;

        var icons = { success:'<i class="fas fa-check"></i>', error:'<i class="fas fa-times"></i>',
                      warning:'<i class="fas fa-exclamation"></i>', info:'<i class="fas fa-spinner fa-spin"></i>' };
        icon.className = 'usu-toast-icon ' + (opts.type || 'success');
        icon.innerHTML = icons[opts.type] || icons.success;
        title.textContent = opts.title || 'Listo';
        text.innerHTML    = opts.text  || '';
        btn.style.background = opts.btnColor || '#0c2e69';

        var dur = opts.duration || 3000;
        bar.style.transition = 'none';
        bar.style.width      = '100%';

        wrap.classList.add('visible');

        requestAnimationFrame(function () {
            requestAnimationFrame(function () {
                bar.style.transition = 'width ' + dur + 'ms linear';
                bar.style.width      = '0%';
            });
        });

        if (_toastTimer) clearTimeout(_toastTimer);
        _toastTimer = setTimeout(function () { closeToast(opts.onClose); }, dur);
        btn.onclick = function () {
            clearTimeout(_toastTimer);
            closeToast(opts.onClose);
        };
    }

    function closeToast(cb) {
        var wrap = document.getElementById('usu-toast-wrap');
        if (wrap) wrap.classList.remove('visible');
        if (typeof cb === 'function') setTimeout(cb, 200);
    }

    /* ──────────────────────────────────────────
       CONFIRM PROPIO
    ────────────────────────────────────────── */
    function showConfirm(opts, onOk) {
        var wrap       = document.getElementById('usu-confirm-wrap');
        var title      = document.getElementById('usu-confirm-title');
        var msg        = document.getElementById('usu-confirm-msg');
        var okBtn      = document.getElementById('usu-confirm-ok');
        var cancelBtn  = document.getElementById('usu-confirm-cancel');
        var okIcon     = document.getElementById('usu-confirm-ok-icon');
        var okText     = document.getElementById('usu-confirm-ok-text');
        var iconWrap   = document.getElementById('usu-confirm-icon-wrap');
        if (!wrap) return;

        title.textContent = opts.title     || '¿Confirmar?';
        msg.innerHTML     = opts.html      || '¿Deseas continuar?';
        okText.textContent= opts.okText    || 'Confirmar';
        okIcon.className  = 'fas ' + (opts.okIcon || 'fa-check') + ' me-1';
        okBtn.style.background = opts.okColor || '#ef4444';
        iconWrap.style.background = opts.iconBg || '#fef3c7';
        iconWrap.style.color      = opts.iconColor || '#d97706';
        var ic = iconWrap.querySelector('i');
        if (ic) ic.className = 'fas ' + (opts.icon || 'fa-exclamation-triangle');

        wrap.classList.add('visible');

        okBtn.onclick = null;
        cancelBtn.onclick = null;
        okBtn.onclick = function () {
            wrap.classList.remove('visible');
            onOk();
        };
        cancelBtn.onclick = function () {
            wrap.classList.remove('visible');
        };
    }

    /* ──────────────────────────────────────────
       MODAL CREAR
    ────────────────────────────────────────── */
    window.abrirModalCrear = function () {
        var frm = document.getElementById('formUsuario');
        if (frm) frm.reset();
        document.getElementById('userId').value = '';
        document.getElementById('modalUsuarioTitle').innerHTML = '<i class="fas fa-user-plus me-2"></i>Nuevo Usuario';
        document.getElementById('labelPassword').innerHTML = 'Contraseña <span class="text-danger">*</span>';
        document.getElementById('inputPassword').required    = true;
        document.getElementById('inputPassword').placeholder = 'Mín. 6 caracteres';
        document.getElementById('fieldEstado').style.display = 'none';
        document.getElementById('btnGuardarUsuario').innerHTML = '<i class="fas fa-save me-1"></i><span>Guardar Usuario</span>';
        document.getElementById('modalUsuarioError').style.display = 'none';
    };

    /* ──────────────────────────────────────────
       MODAL EDITAR
    ────────────────────────────────────────── */
    window.abrirModalEditar = function (id) {
        document.getElementById('modalUsuarioTitle').innerHTML = '<i class="fas fa-user-edit me-2"></i>Editar Usuario';
        document.getElementById('labelPassword').innerHTML = 'Nueva Contraseña <small class="text-muted">(vacío = sin cambio)</small>';
        document.getElementById('inputPassword').required    = false;
        document.getElementById('inputPassword').placeholder = 'Dejar vacío para mantener';
        document.getElementById('fieldEstado').style.display = 'block';
        document.getElementById('btnGuardarUsuario').innerHTML = '<i class="fas fa-user-check me-1"></i><span>Actualizar</span>';
        document.getElementById('modalUsuarioError').style.display = 'none';

        fetch('/Muni-IA/usuarios/' + id + '/editar', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(function (r) { return r.json(); })
        .then(function (u) {
            if (!u || !u.id) { showToast({ type:'error', title:'Error', text:'No se cargaron los datos.', btnColor:'#ef4444' }); return; }
            document.getElementById('userId').value         = u.id;
            document.getElementById('inputNombres').value   = u.nombres   || '';
            document.getElementById('inputApellidos').value = u.apellidos || '';
            document.getElementById('inputEmail').value     = u.email     || '';
            document.getElementById('inputDni').value       = u.dni       || '';
            document.getElementById('inputTelefono').value  = u.telefono  || '';
            document.getElementById('inputRol').value       = u.rol_id    || '';
            document.getElementById('inputArea').value      = u.area_id   || '';
            document.getElementById('inputEstado').value    = u.estado != null ? u.estado : 1;
            bootstrap.Modal.getOrCreateInstance(document.getElementById('modalUsuario')).show();
        })
        .catch(function () { showToast({ type:'error', title:'Error de conexión', text:'No se obtuvo la información.', btnColor:'#ef4444' }); });
    };

    /* ──────────────────────────────────────────
       SUBMIT FORMULARIO
    ────────────────────────────────────────── */
    document.addEventListener('DOMContentLoaded', function () {
        var frm = document.getElementById('formUsuario');
        if (!frm) return;
        frm.addEventListener('submit', function (e) {
            e.preventDefault();
            var errDiv = document.getElementById('modalUsuarioError');
            var btn    = document.getElementById('btnGuardarUsuario');
            var orig   = btn.innerHTML;
            errDiv.style.display = 'none';
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Guardando…';

            var uid  = document.getElementById('userId').value.trim();
            var url  = uid ? '/Muni-IA/usuarios/' + uid : '/Muni-IA/usuarios';
            var crear = !uid;

            fetch(url, { method:'POST', body: new FormData(frm), headers:{ 'X-Requested-With':'XMLHttpRequest' } })
            .then(function (r) { return r.json().catch(function () { return { success:false, message:'Respuesta inválida.' }; }); })
            .then(function (res) {
                btn.disabled  = false;
                btn.innerHTML = orig;
                if (res.success) {
                    bootstrap.Modal.getInstance(document.getElementById('modalUsuario')).hide();
                    showToast({
                        type: 'success',
                        title: crear ? '¡Usuario creado!' : '¡Usuario actualizado!',
                        text: res.message || 'Operación realizada correctamente.',
                        duration: 2500,
                        onClose: function () { location.reload(); }
                    });
                } else {
                    errDiv.textContent   = res.message || 'Error al guardar.';
                    errDiv.style.display = 'block';
                    showToast({ type:'error', title:'Error', text: res.message, btnColor:'#ef4444', duration:4000 });
                }
            })
            .catch(function () {
                btn.disabled = false; btn.innerHTML = orig;
                showToast({ type:'error', title:'Error de conexión', text:'No se pudo comunicar con el servidor.', btnColor:'#ef4444', duration:4000 });
            });
        });
    });

    /* ──────────────────────────────────────────
       DESACTIVAR (activos → inactivos)
    ────────────────────────────────────────── */
    window.desactivarUsuario = function (id, nombre) {
        showConfirm({
            title:     '¿Desactivar usuario?',
            html:      'La cuenta de <strong>' + (nombre || 'este usuario') + '</strong> quedará inactiva.<br><small style="color:#64748b">Podrá reactivarla desde la pestaña Inactivos.</small>',
            okText:    'Desactivar',
            okIcon:    'fa-user-slash',
            okColor:   '#f59e0b',
            icon:      'fa-user-slash',
            iconBg:    '#fef3c7',
            iconColor: '#d97706'
        }, function () {
            showToast({ type:'info', title:'Procesando…', text:'', duration:30000 });
            fetch('/Muni-IA/usuarios/' + id + '/eliminar', { method:'POST', headers:{ 'X-Requested-With':'XMLHttpRequest' } })
            .then(function (r) { return r.json(); })
            .then(function (res) {
                if (res.success) {
                    var row = document.getElementById('user-row-' + id);
                    if (row) { row.style.opacity='0'; setTimeout(function(){ row.remove(); }, 300); }
                    showToast({ type:'success', title:'Usuario desactivado', text: res.message || '', duration:2500, onClose: function(){ location.reload(); } });
                } else {
                    showToast({ type:'error', title:'Error', text: res.message, btnColor:'#ef4444', duration:4000 });
                }
            })
            .catch(function () { showToast({ type:'error', title:'Error de conexión', text:'', btnColor:'#ef4444', duration:4000 }); });
        });
    };

    /* ──────────────────────────────────────────
       REACTIVAR (inactivos → activos)
    ────────────────────────────────────────── */
    window.reactivarUsuario = function (id, nombre) {
        showConfirm({
            title:     '¿Reactivar usuario?',
            html:      'La cuenta de <strong>' + (nombre || 'este usuario') + '</strong> volverá a estar activa.',
            okText:    'Reactivar',
            okIcon:    'fa-user-check',
            okColor:   '#10b981',
            icon:      'fa-user-check',
            iconBg:    '#dcfce7',
            iconColor: '#16a34a'
        }, function () {
            showToast({ type:'info', title:'Procesando…', text:'', duration:30000 });
            fetch('/Muni-IA/usuarios/' + id + '/reactivar', { method:'POST', headers:{ 'X-Requested-With':'XMLHttpRequest' } })
            .then(function (r) { return r.json(); })
            .then(function (res) {
                if (res.success) {
                    showToast({ type:'success', title:'¡Usuario reactivado!', text: res.message || '', duration:2500, onClose: function(){ location.reload(); } });
                } else {
                    showToast({ type:'error', title:'Error', text: res.message, btnColor:'#ef4444', duration:4000 });
                }
            })
            .catch(function () { showToast({ type:'error', title:'Error de conexión', text:'', btnColor:'#ef4444', duration:4000 }); });
        });
    };

    /* ──────────────────────────────────────────
       ELIMINAR PERMANENTE (solo inactivos)
    ────────────────────────────────────────── */
    window.eliminarPermanente = function (id, nombre) {
        showConfirm({
            title:     '⚠️ Eliminar permanentemente',
            html:      'Esto borrará para siempre el registro de <strong>' + (nombre || 'este usuario') + '</strong> de la base de datos.<br>' +
                       '<span style="color:#ef4444;font-weight:600;font-size:.85rem">Esta acción NO se puede deshacer.</span>',
            okText:    'Eliminar para siempre',
            okIcon:    'fa-trash-alt',
            okColor:   '#ef4444',
            icon:      'fa-trash-alt',
            iconBg:    '#fee2e2',
            iconColor: '#ef4444'
        }, function () {
            showToast({ type:'info', title:'Eliminando…', text:'', duration:30000 });
            fetch('/Muni-IA/usuarios/' + id + '/destruir', { method:'POST', headers:{ 'X-Requested-With':'XMLHttpRequest' } })
            .then(function (r) { return r.json(); })
            .then(function (res) {
                if (res.success) {
                    var row = document.getElementById('user-row-' + id);
                    if (row) { row.style.opacity='0'; setTimeout(function(){ row.remove(); }, 300); }
                    showToast({ type:'success', title:'¡Eliminado!', text: res.message || 'Usuario eliminado permanentemente.', duration:3000 });
                } else {
                    showToast({ type:'error', title:'Error', text: res.message, btnColor:'#ef4444', duration:4000 });
                }
            })
            .catch(function () { showToast({ type:'error', title:'Error de conexión', text:'', btnColor:'#ef4444', duration:4000 }); });
        });
    };

})();

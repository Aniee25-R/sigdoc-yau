/* ═══════════════════════════════════════════════
   SIGDOC-YAU — App JS
   ═══════════════════════════════════════════════ */

/**
 * mostrarSwal — wrapper global de SweetAlert2
 * Garantiza que el popup siempre aparezca centrado en el viewport,
 * sin importar el sidebar, navbar ni animaciones CSS del layout.
 *
 * Uso: mostrarSwal({ icon, title, text, ... }).then(...)
 */
window.mostrarSwal = function(opts) {
    var defaults = {
        confirmButtonColor: '#4f46e5',
        confirmButtonText: 'Aceptar',
        allowOutsideClick: true,
        target: document.body,
        backdrop: true,
        position: 'center'
    };
    var merged = Object.assign({}, defaults, opts);
    if (opts.didOpen && merged.didOpen !== opts.didOpen) {
        var origDidOpen = opts.didOpen;
        merged.didOpen = origDidOpen;
    }
    return Swal.fire(merged);
};

(function() {
  'use strict';

  // ─── TOOLTIP AUTO ───
  document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
    if (typeof bootstrap !== 'undefined') {
      new bootstrap.Tooltip(el);
    }
  });

  // ─── POPOVER ───
  document.querySelectorAll('[data-bs-toggle="popover"]').forEach(el => {
    if (typeof bootstrap !== 'undefined') {
      new bootstrap.Popover(el);
    }
  });

  // ─── AUTO-DISMISS ALERTS ───
  document.querySelectorAll('.alert-dismissible').forEach(el => {
    setTimeout(() => {
      if (typeof bootstrap !== 'undefined') {
        const alert = bootstrap.Alert.getInstance(el);
        if (alert) alert.close();
      } else {
        el.style.transition = 'opacity 0.5s';
        el.style.opacity = '0';
        setTimeout(() => el.remove(), 500);
      }
    }, 5000);
  });

  // ─── SIDEBAR ACTIVE STATE ───
  const currentPath = window.location.pathname;
  document.querySelectorAll('.sidebar .nav-link').forEach(link => {
    const href = link.getAttribute('href');
    if (href && currentPath.startsWith(href) && href !== '/Muni-IA/dashboard') {
      link.classList.add('active');
    } else if (href === '/Muni-IA/dashboard' && currentPath === '/Muni-IA/dashboard') {
      link.classList.add('active');
    }
  });

  // ─── MOBILE SIDEBAR TOGGLE ───
  const menuToggle = document.querySelector('.navbar-toggler');
  const sidebar = document.querySelector('.sidebar');
  if (menuToggle && sidebar) {
    menuToggle.addEventListener('click', function(e) {
      e.preventDefault();
      sidebar.classList.toggle('show');
    });
    document.addEventListener('click', function(e) {
      if (window.innerWidth <= 768 && sidebar.classList.contains('show') &&
          !sidebar.contains(e.target) && !menuToggle.contains(e.target)) {
        sidebar.classList.remove('show');
      }
    });
  }

  // ─── CONFIRM DIALOGS ───
  document.querySelectorAll('[data-confirm]').forEach(el => {
    el.addEventListener('click', function(e) {
      const msg = this.getAttribute('data-confirm') || '¿Estás seguro?';
      if (!confirm(msg)) {
        e.preventDefault();
      }
    });
  });

  // ─── AUTO-GENERATE EXPEDIENTE CODE ───
  const codigoInput = document.querySelector('[name="codigo_expediente"]');
  if (codigoInput && !codigoInput.value) {
    const now = new Date();
    const pad = (n) => String(n).padStart(4, '0');
    const y = now.getFullYear();
    const m = String(now.getMonth() + 1).padStart(2, '0');
    const d = String(now.getDate()).padStart(2, '0');
    const seq = Math.floor(Math.random() * 9999) + 1;
    codigoInput.value = `EXP-${y}${m}${d}-${pad(seq)}`;
  }

  // ─── FORMAT INPUT NUMBERS ───
  document.querySelectorAll('input[data-type="number"]').forEach(el => {
    el.addEventListener('input', function() {
      this.value = this.value.replace(/\D/g, '');
    });
  });

  // ─── CHAR COUNTER ───
  document.querySelectorAll('[data-maxlength]').forEach(el => {
    const max = parseInt(el.getAttribute('data-maxlength'), 10);
    if (!max) return;
    const counter = document.createElement('small');
    counter.className = 'text-muted float-end';
    counter.textContent = `0/${max}`;
    el.parentNode.appendChild(counter);
    el.addEventListener('input', function() {
      const len = this.value.length;
      counter.textContent = `${len}/${max}`;
      counter.style.color = len > max * 0.9 ? '#ef4444' : '#94a3b8';
    });
  });

  // ─── SELECT ALL CHECKBOX ───
  document.querySelectorAll('[data-toggle="select-all"]').forEach(el => {
    el.addEventListener('change', function() {
      const target = document.querySelectorAll(this.getAttribute('data-target') || '[name="ids[]"]');
      target.forEach(cb => cb.checked = this.checked);
    });
  });

  // ─── ANIMATED COUNTER ───
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const el = entry.target;
        const target = parseInt(el.getAttribute('data-count'), 10);
        if (!target) return;
        const duration = 1500;
        const start = performance.now();
        function update(now) {
          const progress = Math.min((now - start) / duration, 1);
          const eased = 1 - Math.pow(1 - progress, 3);
          el.textContent = Math.floor(eased * target).toLocaleString();
          if (progress < 1) requestAnimationFrame(update);
        }
        requestAnimationFrame(update);
        observer.unobserve(el);
      }
    });
  }, { threshold: 0.5 });
  document.querySelectorAll('[data-count]').forEach(el => observer.observe(el));

})();

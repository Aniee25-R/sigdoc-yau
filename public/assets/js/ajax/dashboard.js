$(document).ready(function() {
    var mesesData = typeof meses !== 'undefined' ? meses : [];
    var estadosData = typeof estados !== 'undefined' ? estados : [];
    var prioridadesData = typeof prioridades !== 'undefined' ? prioridades : [];

    if (mesesData.length > 0) {
        var ctx = document.getElementById('chartMeses').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: mesesData.map(function(m) { return m.mes; }),
                datasets: [{
                    label: 'Trámites',
                    data: mesesData.map(function(m) { return m.total; }),
                    backgroundColor: '#0d6efd',
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
            }
        });
    }

    if (estadosData.length > 0) {
        var colors = { 'PENDIENTE': '#ffc107', 'EN_REVISION': '#0dcaf0', 'DERIVADO': '#6f42c1', 'OBSERVADO': '#dc3545', 'APROBADO': '#198754', 'FINALIZADO': '#198754', 'RECHAZADO': '#dc3545', 'ARCHIVADO': '#6c757d' };
        var ctx2 = document.getElementById('chartEstado').getContext('2d');
        new Chart(ctx2, {
            type: 'doughnut',
            data: {
                labels: estadosData.map(function(e) { return e.estado; }),
                datasets: [{
                    data: estadosData.map(function(e) { return e.total; }),
                    backgroundColor: estadosData.map(function(e) { return colors[e.estado] || '#aaa'; })
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } }
            }
        });
    }

    if (prioridadesData.length > 0) {
        var pColors = { 'ALTA': '#dc3545', 'MEDIA': '#ffc107', 'BAJA': '#198754' };
        var ctx3 = document.getElementById('chartML').getContext('2d');
        new Chart(ctx3, {
            type: 'bar',
            data: {
                labels: prioridadesData.map(function(p) { return p.prioridad_ml; }),
                datasets: [{
                    label: 'Trámites',
                    data: prioridadesData.map(function(p) { return p.total; }),
                    backgroundColor: prioridadesData.map(function(p) { return pColors[p.prioridad_ml] || '#aaa'; }),
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
            }
        });
    }
});

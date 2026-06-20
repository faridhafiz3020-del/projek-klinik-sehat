/* ============================================
   Kliknik - Sehat Walafiat | Animations & Chart.js
   ============================================ */

document.addEventListener('DOMContentLoaded', function () {

    /* --- Login Button Loading State --- */
    var loginForm = document.getElementById('loginForm');
    if (loginForm) {
        var loginBtn = loginForm.querySelector('.btn-primary-glow');
        loginForm.addEventListener('submit', function (e) {
            var username = loginForm.querySelector('#username');
            var password = loginForm.querySelector('#password');
            var alertBox  = document.getElementById('loginAlert');

            if (!username.value.trim() || !password.value.trim()) {
                e.preventDefault();
                if (alertBox) {
                    alertBox.className = 'alert-msg error';
                    alertBox.textContent = 'Username dan password wajib diisi.';
                    alertBox.style.display = 'block';
                }
                return;
            }

            e.preventDefault();
            loginBtn.classList.add('loading');
            loginBtn.disabled = true;

            // Submit after showing the loading animation
            setTimeout(function () {
                loginForm.submit();
            }, 900);
        });
    }

    /* --- Sidebar Toggle (Desktop Collapse & Mobile Drawer) --- */
    var hamburgerBtn = document.getElementById('hamburgerBtn');
    var sidebar      = document.getElementById('sidebar');
    var sidebarOverlay = document.getElementById('sidebarOverlay');

    function isMobile() { return window.innerWidth <= 768; }

    // Load persisted state for desktop sidebar
    if (!isMobile()) {
        var isCollapsed = localStorage.getItem('sidebar-collapsed') === 'true';
        if (isCollapsed) {
            document.body.classList.add('sidebar-collapsed');
        }
        // Clean up any leftover mobile 'show' classes
        if (sidebar) sidebar.classList.remove('show');
        if (sidebarOverlay) sidebarOverlay.classList.remove('show');
    }

    if (hamburgerBtn && sidebar) {
        hamburgerBtn.addEventListener('click', function () {
            if (isMobile()) {
                // Mobile behavior: toggle sliding drawer
                sidebar.classList.toggle('show');
                if (sidebarOverlay) sidebarOverlay.classList.toggle('show');
            } else {
                // Desktop behavior: toggle collapsed state
                // First clean up any mobile show classes
                sidebar.classList.remove('show');
                if (sidebarOverlay) sidebarOverlay.classList.remove('show');
                var collapsed = document.body.classList.toggle('sidebar-collapsed');
                localStorage.setItem('sidebar-collapsed', collapsed);
            }
        });
    }

    if (sidebarOverlay && sidebar) {
        sidebarOverlay.addEventListener('click', function () {
            sidebar.classList.remove('show');
            sidebarOverlay.classList.remove('show');
        });
    }

    // Clean up mobile state when resizing to desktop
    var resizeTimer;
    window.addEventListener('resize', function () {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function () {
            if (!isMobile()) {
                if (sidebar) sidebar.classList.remove('show');
                if (sidebarOverlay) sidebarOverlay.classList.remove('show');
            }
        }, 150);
    });

    /* --- Modal: Bootstrap modal fade-in scaling enhancement --- */
    // Bootstrap handles show/hide; we add a subtle scale via CSS classes on .modal-dialog

    /* --- Chart.js: Patient Visit Trend (Dashboard) --- */
    var trendCanvas = document.getElementById('patientTrendChart');
    if (trendCanvas && typeof Chart !== 'undefined') {
        var ctx = trendCanvas.getContext('2d');
        var gradient = ctx.createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, 'rgba(16, 185, 129, 0.35)');
        gradient.addColorStop(1, 'rgba(16, 185, 129, 0.0)');

        var months   = trendCanvas.dataset.months   ? JSON.parse(trendCanvas.dataset.months)   : ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
        var visits   = trendCanvas.dataset.visits   ? JSON.parse(trendCanvas.dataset.visits)   : [0,0,0,0,0,0,0,0,0,0,0,0];

        // Extend Chart defaults for dark theme
        Chart.defaults.color = '#94a3b8';
        Chart.defaults.borderColor = 'rgba(255,255,255,0.06)';

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: months,
                datasets: [{
                    label: 'Kunjungan Pasien',
                    data: visits,
                    borderColor: '#10b981',
                    backgroundColor: gradient,
                    borderWidth: 3,
                    pointBackgroundColor: '#22d3ee',
                    pointBorderColor: '#10b981',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 8,
                    pointHoverBackgroundColor: '#10b981',
                    pointHoverBorderColor: '#fff',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { intersect: false, mode: 'index' },
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: { color: '#cbd5e1', font: { size: 12 }, boxWidth: 12, padding: 16 }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(15, 23, 42, 0.95)',
                        titleColor: '#10b981',
                        bodyColor: '#e2e8f0',
                        borderColor: 'rgba(16, 185, 129, 0.3)',
                        borderWidth: 1,
                        padding: 12,
                        cornerRadius: 8,
                        displayColors: false
                    }
                },
                scales: {
                    x: {
                        grid: { color: 'rgba(255,255,255,0.04)' },
                        ticks: { color: '#94a3b8', font: { size: 11 } }
                    },
                    y: {
                        grid: { color: 'rgba(255,255,255,0.04)' },
                        ticks: { color: '#94a3b8', font: { size: 11 }, precision: 0 },
                        beginAtZero: true
                    }
                },
                animation: {
                    duration: 1500,
                    easing: 'easeInOutQuart'
                }
            }
        });
    }

    /* --- Chart.js: Mini Doughnut (Dashboard side panel) --- */
    var distCanvas = document.getElementById('distributionChart');
    if (distCanvas && typeof Chart !== 'undefined') {
        var ctx2 = distCanvas.getContext('2d');
        var distLabels = distCanvas.dataset.labels ? JSON.parse(distCanvas.dataset.labels) : ['Dokter','Pasien','Obat','Rekam Medis'];
        var distData   = distCanvas.dataset.values ? JSON.parse(distCanvas.dataset.values) : [0,0,0,0];

        new Chart(ctx2, {
            type: 'doughnut',
            data: {
                labels: distLabels,
                datasets: [{
                    data: distData,
                    backgroundColor: ['#10b981','#22d3ee','#f59e0b','#8b5cf6'],
                    borderColor: 'rgba(15, 23, 42, 0.8)',
                    borderWidth: 3,
                    hoverOffset: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '65%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color: '#94a3b8', font: { size: 11 }, boxWidth: 12, padding: 12 }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(15, 23, 42, 0.95)',
                        bodyColor: '#e2e8f0',
                        borderColor: 'rgba(16, 185, 129, 0.3)',
                        borderWidth: 1,
                        padding: 10,
                        cornerRadius: 8
                    }
                },
                animation: { duration: 1200, easing: 'easeOutQuart' }
            }
        });
    }

    /* --- Modal: reset form on hidden (for "Add" reuse) --- */
    var modals = document.querySelectorAll('.modal');
    modals.forEach(function (modalEl) {
        modalEl.addEventListener('hidden.bs.modal', function () {
            var form = modalEl.querySelector('form');
            if (form && modalEl.dataset.resetOnClose === 'true') {
                form.reset();
                var idField = form.querySelector('input[name*="id"]');
                if (idField) idField.value = '';
                var titleEl = modalEl.querySelector('.modal-title');
                if (titleEl && modalEl.dataset.defaultTitle) titleEl.textContent = modalEl.dataset.defaultTitle;
            }
        });
    });

    /* --- Auto-dismiss alerts after 4s --- */
    var flashAlerts = document.querySelectorAll('.alert-msg[data-auto-dismiss]');
    flashAlerts.forEach(function (alert) {
        setTimeout(function () {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(function () { alert.style.display = 'none'; }, 500);
        }, 4000);
    });

    /* --- Stat card count-up animation --- */
    document.querySelectorAll('.stat-card-value[data-count]').forEach(function (el) {
        var target = parseInt(el.dataset.count, 10) || 0;
        var current = 0;
        var duration = 1200;
        var stepTime = 20;
        var steps = Math.ceil(duration / stepTime);
        var increment = target / steps;
        var counter = setInterval(function () {
            current += increment;
            if (current >= target) {
                el.textContent = target;
                clearInterval(counter);
            } else {
                el.textContent = Math.floor(current);
            }
        }, stepTime);
    });
});

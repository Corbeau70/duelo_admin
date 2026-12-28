/* =========================================================
   Duelo Admin — JavaScript principal
   Thème clair/sombre, menu mobile, filtre de période, graphiques.
   ========================================================= */
(function () {
    'use strict';

    /* ---------- Thème clair / sombre ---------- */
    function getTheme() {
        return document.documentElement.getAttribute('data-theme') || 'light';
    }
    function setTheme(t) {
        document.documentElement.setAttribute('data-theme', t);
        try { localStorage.setItem('duelo-theme', t); } catch (e) {}
    }
    var themeToggle = document.getElementById('themeToggle');
    if (themeToggle) {
        themeToggle.addEventListener('click', function () {
            setTheme(getTheme() === 'dark' ? 'light' : 'dark');
            if (window.DUELO && typeof window.DUELO.__rebuildCharts === 'function') {
                window.DUELO.__rebuildCharts();
            }
        });
    }

    /* ---------- Menu latéral (mobile) ---------- */
    var menuToggle = document.getElementById('menuToggle');
    var sidebar = document.getElementById('sidebar');
    var overlay = document.getElementById('sidebarOverlay');
    function closeSidebar() {
        if (sidebar) { sidebar.classList.remove('open'); }
        if (overlay) { overlay.classList.remove('show'); }
    }
    if (menuToggle && sidebar) {
        menuToggle.addEventListener('click', function () {
            var open = sidebar.classList.toggle('open');
            if (overlay) { overlay.classList.toggle('show', open); }
        });
    }
    if (overlay) { overlay.addEventListener('click', closeSidebar); }

    /* ---------- Filtre de période ---------- */
    var periodSelect = document.getElementById('periodSelect');
    var customDates = document.getElementById('customDates');
    if (periodSelect && customDates) {
        var syncCustom = function () {
            if (periodSelect.value === 'custom') {
                customDates.removeAttribute('hidden');
            } else {
                customDates.setAttribute('hidden', '');
            }
        };
        syncCustom();
        periodSelect.addEventListener('change', function () {
            syncCustom();
            // Soumission automatique sauf pour une période personnalisée
            // (l'utilisateur doit d'abord choisir les dates).
            if (periodSelect.value !== 'custom' && periodSelect.form) {
                periodSelect.form.submit();
            }
        });
    }

    /* ---------- Aperçu de bannière (formulaire) ---------- */
    var bannerPreview = document.getElementById('bannerPreview');
    if (bannerPreview) {
        var bpPre = document.getElementById('bpPre');
        var bpTitle = document.getElementById('bpTitle');
        var bpText = document.getElementById('bpText');
        var bpBtn = document.getElementById('bpBtn');
        var bpImage = document.getElementById('bpImage');
        var fPre = document.getElementById('pre_title');
        var fTitle = document.getElementById('title');
        var fText = document.getElementById('text');
        var fBtn = document.getElementById('btn_msg');
        var fImage = document.getElementById('image');

        var updatePreview = function () {
            if (bpPre) { bpPre.textContent = fPre ? fPre.value : ''; bpPre.style.display = (fPre && fPre.value) ? 'inline-block' : 'none'; }
            if (bpTitle) { bpTitle.textContent = fTitle ? fTitle.value : ''; }
            if (bpText) { bpText.textContent = fText ? fText.value : ''; }
            if (bpBtn) { bpBtn.textContent = fBtn ? fBtn.value : ''; bpBtn.style.display = (fBtn && fBtn.value) ? 'inline-block' : 'none'; }
        };
        [fPre, fTitle, fText, fBtn].forEach(function (el) {
            if (el) { el.addEventListener('input', updatePreview); }
        });
        if (fImage && bpImage) {
            fImage.addEventListener('change', function () {
                var file = fImage.files && fImage.files[0];
                if (!file) { return; }
                var reader = new FileReader();
                reader.onload = function (e) {
                    bpImage.innerHTML = '';
                    var img = document.createElement('img');
                    img.src = e.target.result;
                    img.alt = '';
                    bpImage.appendChild(img);
                };
                reader.readAsDataURL(file);
            });
        }
        updatePreview();
    }

    /* ---------- Graphiques (Chart.js) ---------- */
    if (typeof Chart === 'undefined' || !window.DUELO) { return; }

    function cssVar(name) {
        return getComputedStyle(document.documentElement).getPropertyValue(name).trim();
    }
    function palette() {
        return [
            cssVar('--chart-1'), cssVar('--chart-2'), cssVar('--chart-3'),
            cssVar('--chart-4'), cssVar('--chart-5'), cssVar('--chart-6'), cssVar('--chart-7')
        ];
    }
    function textColor() { return cssVar('--muted-foreground') || '#6b7280'; }
    function gridColor() { return cssVar('--border') || '#e5e7eb'; }

    var charts = [];

    function axisOptions() {
        return {
            x: { ticks: { color: textColor() }, grid: { color: gridColor() } },
            y: { ticks: { color: textColor() }, grid: { color: gridColor() }, beginAtZero: true }
        };
    }

    function makeBar(canvasId, data, label, color) {
        var el = document.getElementById(canvasId);
        if (!el || !data || !data.labels || data.labels.length === 0) { return; }
        var chart = new Chart(el.getContext('2d'), {
            type: 'bar',
            data: {
                labels: data.labels,
                datasets: [{
                    label: label,
                    data: data.data,
                    backgroundColor: color,
                    borderRadius: 6,
                    maxBarThickness: 46
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: { }
                },
                scales: axisOptions()
            }
        });
        charts.push(chart);
    }

    function makeDoughnut(canvasId, data) {
        var el = document.getElementById(canvasId);
        if (!el || !data || !data.labels || data.labels.length === 0) { return; }
        var colors = palette();
        var chart = new Chart(el.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: data.labels,
                datasets: [{
                    data: data.data,
                    backgroundColor: colors.slice(0, data.labels.length),
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '62%',
                plugins: {
                    legend: { position: 'bottom', labels: { color: textColor(), padding: 16 } }
                }
            }
        });
        charts.push(chart);
    }

    function buildCharts() {
        charts.forEach(function (c) { c.destroy(); });
        charts = [];
        var d = window.DUELO;
        if (!d) { return; }
        makeBar('chartDeposits', d.deposits, 'Dépôts (FCFA)', cssVar('--chart-1'));
        makeDoughnut('chartResults', d.results);
        makeBar('chartCoins', d.coins, 'Coins', cssVar('--chart-3'));
    }

    window.DUELO.__rebuildCharts = buildCharts;
    buildCharts();
})();

/* =====================================================================
   AUREVIA — Araç Karşılaştırma
   Seçimler tarayıcıda (localStorage) saklanır, en fazla 3 araç.
   Kullanım: herhangi bir butona
     data-compare-id="1" data-compare-name="BMW 320i" data-compare-img="assets/uploads/car1.jpg"
   eklemek yeterli. Sonradan (AJAX ile) eklenen kartlar da çalışır.
   ===================================================================== */
(function () {
    'use strict';

    var KEY = 'aurevia_compare';
    var MAX = 3;

    function load() {
        try {
            var list = JSON.parse(localStorage.getItem(KEY) || '[]');
            return Array.isArray(list) ? list.slice(0, MAX) : [];
        } catch (e) { return []; }
    }
    function save(list) { localStorage.setItem(KEY, JSON.stringify(list)); }
    function has(list, id) { return list.some(function (c) { return String(c.id) === String(id); }); }

    function esc(s) {
        return String(s).replace(/[&<>"']/g, function (ch) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[ch];
        });
    }

    // ---------- Alt çubuk ----------
    var tray = document.createElement('div');
    tray.id = 'compareTray';
    tray.setAttribute('aria-live', 'polite');
    document.body.appendChild(tray);

    var toast = document.createElement('div');
    toast.id = 'compareToast';
    document.body.appendChild(toast);
    var toastTimer;
    function notify(msg) {
        toast.textContent = msg;
        toast.classList.add('show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(function () { toast.classList.remove('show'); }, 2600);
    }

    function render() {
        var list = load();

        // Butonların durumunu güncelle
        document.querySelectorAll('[data-compare-id]').forEach(function (btn) {
            var on = has(list, btn.getAttribute('data-compare-id'));
            btn.classList.toggle('is-selected', on);
            btn.setAttribute('aria-pressed', on ? 'true' : 'false');
            var label = btn.querySelector('.compare-label');
            if (label) label.textContent = on ? 'Eklendi' : 'Karşılaştır';
        });

        document.body.classList.toggle('has-compare-tray', list.length > 0);
        if (!list.length) { tray.classList.remove('show'); return; }

        var slots = '';
        for (var i = 0; i < MAX; i++) {
            var c = list[i];
            slots += c
                ? '<div class="ct-slot filled"><img src="' + esc(c.img) + '" alt=""><span>' + esc(c.name) +
                  '</span><button type="button" class="ct-remove" data-remove="' + esc(c.id) + '" aria-label="Kaldır">&times;</button></div>'
                : '<div class="ct-slot empty"><i class="fas fa-plus"></i><span>Araç ekleyin</span></div>';
        }
        var ready = list.length >= 2;
        tray.innerHTML =
            '<div class="container d-flex align-items-center gap-3 flex-wrap">' +
                '<div class="ct-title"><i class="fas fa-balance-scale"></i> Karşılaştır <small>' + list.length + '/' + MAX + '</small></div>' +
                '<div class="ct-slots">' + slots + '</div>' +
                '<div class="ms-auto d-flex gap-2">' +
                    '<button type="button" class="btn btn-sm btn-outline-light rounded-pill px-3" data-clear>Temizle</button>' +
                    '<a class="btn btn-success btn-sm px-4' + (ready ? '' : ' disabled') + '" href="' +
                        (ready ? 'karsilastir.php?ids=' + list.map(function (c) { return encodeURIComponent(c.id); }).join(',') : '#') +
                    '">Karşılaştır <i class="fas fa-arrow-right ms-1"></i></a>' +
                '</div>' +
            '</div>';
        tray.classList.add('show');
    }

    // ---------- Olaylar (event delegation) ----------
    document.addEventListener('click', function (ev) {
        var btn = ev.target.closest('[data-compare-id]');
        if (btn) {
            ev.preventDefault();
            var list = load();
            var id = btn.getAttribute('data-compare-id');
            if (has(list, id)) {
                list = list.filter(function (c) { return String(c.id) !== String(id); });
            } else if (list.length >= MAX) {
                notify('En fazla ' + MAX + ' araç karşılaştırabilirsiniz.');
                return;
            } else {
                list.push({
                    id: id,
                    name: btn.getAttribute('data-compare-name') || ('Araç #' + id),
                    img: btn.getAttribute('data-compare-img') || 'assets/uploads/default.jpg'
                });
                if (list.length === 1) notify('Karşılaştırmak için bir araç daha ekleyin.');
            }
            save(list);
            render();
            return;
        }
        var rm = ev.target.closest('[data-remove]');
        if (rm) {
            save(load().filter(function (c) { return String(c.id) !== rm.getAttribute('data-remove'); }));
            render();
            return;
        }
        if (ev.target.closest('[data-clear]')) { save([]); render(); }
    });

    // Diğer sekmelerde yapılan değişiklikleri yakala
    window.addEventListener('storage', function (ev) { if (ev.key === KEY) render(); });

    // Dışarıdan erişim (AJAX ile yeni kart eklenince ve karşılaştırma sayfası için)
    window.AureviaCompare = {
        refresh: render,
        remove: function (id) {
            save(load().filter(function (c) { return String(c.id) !== String(id); }));
            render();
        },
        set: function (list) { save(list.slice(0, MAX)); render(); }
    };

    render();
})();

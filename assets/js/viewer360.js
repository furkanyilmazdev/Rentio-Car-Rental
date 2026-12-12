/* =====================================================================
   AUREVIA — 360° Araç Görüntüleyici
   Aracın etrafında çekilmiş sıralı karelerle (ör. 24–72 fotoğraf) çalışır.
   <div class="v360" data-frames='["a/01.jpg","a/02.jpg",...]'></div>
   Fare/dokunmatik sürükleme, ok tuşları, otomatik dönüş, yakınlaştırma, tam ekran.
   ===================================================================== */
(function () {
    'use strict';

    function Viewer360(root) {
        var frames = [];
        try { frames = JSON.parse(root.getAttribute('data-frames') || '[]'); } catch (e) {}
        if (frames.length < 2) return;

        var n = frames.length;
        var idx = 0;
        var images = new Array(n);
        var loaded = 0;
        var autoplay = null;
        var zoom = 1;

        root.innerHTML =
            '<div class="v360-stage" tabindex="0" role="img" aria-label="360 derece araç görünümü. Döndürmek için sürükleyin veya ok tuşlarını kullanın.">' +
                '<img class="v360-img" alt="" draggable="false">' +
                '<div class="v360-loading"><div class="v360-ring"></div><span>360° görünüm yükleniyor… <b>0%</b></span></div>' +
                '<div class="v360-hint"><i class="fas fa-arrows-alt-h"></i> Döndürmek için sürükleyin</div>' +
            '</div>' +
            '<div class="v360-bar">' +
                '<button type="button" data-act="prev" aria-label="Sola çevir"><i class="fas fa-undo"></i></button>' +
                '<button type="button" data-act="play" aria-label="Otomatik döndür"><i class="fas fa-play"></i></button>' +
                '<button type="button" data-act="next" aria-label="Sağa çevir"><i class="fas fa-redo"></i></button>' +
                '<input type="range" class="v360-range" min="0" max="' + (n - 1) + '" value="0" aria-label="Açı">' +
                '<button type="button" data-act="zoom" aria-label="Yakınlaştır"><i class="fas fa-search-plus"></i></button>' +
                '<button type="button" data-act="full" aria-label="Tam ekran"><i class="fas fa-expand"></i></button>' +
            '</div>';

        var stage = root.querySelector('.v360-stage');
        var img = root.querySelector('.v360-img');
        var loading = root.querySelector('.v360-loading');
        var pct = loading.querySelector('b');
        var hint = root.querySelector('.v360-hint');
        var range = root.querySelector('.v360-range');
        var playBtn = root.querySelector('[data-act="play"]');

        // ---------- Kareleri önceden yükle ----------
        frames.forEach(function (src, i) {
            var im = new Image();
            im.onload = im.onerror = function () {
                loaded++;
                pct.textContent = Math.round(loaded / n * 100) + '%';
                if (i === 0) show(0);
                if (loaded === n) {
                    loading.classList.add('done');
                    root.classList.add('ready');
                }
            };
            im.src = src;
            images[i] = im;
        });

        function show(i) {
            idx = ((i % n) + n) % n;
            img.src = frames[idx];
            range.value = idx;
        }

        // ---------- Sürükleme ----------
        var dragging = false, startX = 0, startIdx = 0, lastX = 0, lastT = 0, velocity = 0, inertia = null;
        var pxPerFrame = function () { return Math.max(4, stage.clientWidth / n / 1.2); };

        function down(x) {
            dragging = true; startX = lastX = x; startIdx = idx; lastT = performance.now(); velocity = 0;
            stopAuto(); cancelAnimationFrame(inertia);
            stage.classList.add('grabbing');
            hint.classList.add('hide');
        }
        function move(x) {
            if (!dragging) return;
            var now = performance.now();
            velocity = (x - lastX) / Math.max(1, now - lastT);
            lastX = x; lastT = now;
            show(startIdx - Math.round((x - startX) / pxPerFrame()));
        }
        function up() {
            if (!dragging) return;
            dragging = false;
            stage.classList.remove('grabbing');
            // Bırakınca hafif ataletle dönmeye devam et
            var v = velocity * 16;
            var acc = 0;
            (function step() {
                v *= 0.92;
                if (Math.abs(v) < 0.3) return;
                acc += v;
                if (Math.abs(acc) >= pxPerFrame()) {
                    var steps = Math.trunc(acc / pxPerFrame());
                    show(idx - steps);
                    acc -= steps * pxPerFrame();
                }
                inertia = requestAnimationFrame(step);
            })();
        }

        stage.addEventListener('mousedown', function (e) { e.preventDefault(); down(e.clientX); });
        window.addEventListener('mousemove', function (e) { move(e.clientX); });
        window.addEventListener('mouseup', up);
        stage.addEventListener('touchstart', function (e) { down(e.touches[0].clientX); }, { passive: true });
        stage.addEventListener('touchmove', function (e) { move(e.touches[0].clientX); }, { passive: true });
        stage.addEventListener('touchend', up);

        // ---------- Klavye ----------
        stage.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowLeft') { stopAuto(); show(idx - 1); e.preventDefault(); }
            if (e.key === 'ArrowRight') { stopAuto(); show(idx + 1); e.preventDefault(); }
        });

        // ---------- Kontroller ----------
        range.addEventListener('input', function () { stopAuto(); show(+range.value); });

        function startAuto() {
            if (autoplay) return;
            playBtn.innerHTML = '<i class="fas fa-pause"></i>';
            autoplay = setInterval(function () { show(idx + 1); }, Math.max(40, 3600 / n));
        }
        function stopAuto() {
            clearInterval(autoplay); autoplay = null;
            playBtn.innerHTML = '<i class="fas fa-play"></i>';
        }

        root.querySelector('.v360-bar').addEventListener('click', function (e) {
            var b = e.target.closest('button');
            if (!b) return;
            var act = b.getAttribute('data-act');
            if (act === 'prev') { stopAuto(); show(idx - 1); }
            if (act === 'next') { stopAuto(); show(idx + 1); }
            if (act === 'play') { autoplay ? stopAuto() : startAuto(); }
            if (act === 'zoom') {
                zoom = zoom === 1 ? 1.6 : 1;
                img.style.transform = 'scale(' + zoom + ')';
                b.innerHTML = zoom === 1 ? '<i class="fas fa-search-plus"></i>' : '<i class="fas fa-search-minus"></i>';
            }
            if (act === 'full') {
                if (document.fullscreenElement) document.exitFullscreen();
                else if (root.requestFullscreen) root.requestFullscreen();
            }
        });

        // Görünür olunca bir tur tanıtım dönüşü yap
        var intro = new IntersectionObserver(function (entries) {
            if (entries[0].isIntersecting && root.offsetParent !== null) {
                intro.disconnect();
                var i = 0;
                var t = setInterval(function () {
                    if (dragging || autoplay) { clearInterval(t); return; }
                    show(idx + 1);
                    if (++i >= n) clearInterval(t);
                }, 40);
            }
        }, { threshold: 0.6 });
        intro.observe(root);

        root._v360 = { show: show, stop: stopAuto };
    }

    window.Aurevia360 = { init: function (el) { if (el && !el._v360) Viewer360(el); } };
    document.querySelectorAll('.v360[data-frames]').forEach(function (el) { window.Aurevia360.init(el); });
})();

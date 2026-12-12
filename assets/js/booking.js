/* =====================================================================
   AUREVIA — Online Rezervasyon (araç detay sayfası)
   - Dolu tarihleri api/availability.php'den alır ve takvimde kapatır
   - Süre, ek hizmet ve toplam tutarı anında hesaplar (sunucu yeniden hesaplar)
   - api/reserve.php'ye gönderir, başarıda onay penceresi açar
   ===================================================================== */
(function () {
    'use strict';

    var form = document.getElementById('bookingForm');
    if (!form) return;

    var carId = form.getAttribute('data-car-id');
    var price = parseFloat(form.getAttribute('data-price')) || 0;
    var maxDays = parseInt(form.getAttribute('data-max-days'), 10) || 30;

    var startEl = document.getElementById('startDate');
    var endEl = document.getElementById('endDate');
    var note = document.getElementById('availabilityNote');
    var errBox = document.getElementById('bookingError');
    var submitBtn = document.getElementById('bookingSubmit');
    var booked = []; // [{from:'Y-m-d', to:'Y-m-d'}] — "to" son dolu gece

    // ---------- Tarih yardımcıları (yerel saat, saat dilimi kayması yok) ----------
    function parse(s) {
        if (!/^\d{4}-\d{2}-\d{2}$/.test(s || '')) return null;
        var p = s.split('-');
        return new Date(+p[0], +p[1] - 1, +p[2]);
    }
    function iso(d) {
        return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
    }
    function addDays(d, n) { var x = new Date(d); x.setDate(x.getDate() + n); return x; }
    function diffDays(a, b) { return Math.round((b - a) / 86400000); }
    var today = new Date(); today.setHours(0, 0, 0, 0);
    var fmtDate = new Intl.DateTimeFormat('tr-TR', { day: 'numeric', month: 'long', year: 'numeric', weekday: 'short' });
    var fmtMoney = function (n) { return new Intl.NumberFormat('tr-TR', { maximumFractionDigits: 0 }).format(n) + ' ₺'; };

    /** [start, end) aralığı dolu bir geceye denk geliyor mu? */
    function overlaps(start, end) {
        return booked.some(function (b) {
            var from = parse(b.from), lastNight = parse(b.to);
            return start <= lastNight && end > from;
        });
    }
    /** Seçilen alış tarihinden sonraki ilk dolu gece (iade en geç o gün olabilir) */
    function nextBookedStart(start) {
        var next = null;
        booked.forEach(function (b) {
            var from = parse(b.from);
            if (from >= start && (!next || from < next)) next = from;
        });
        return next;
    }

    // ---------- Takvim ----------
    var fpStart = null, fpEnd = null;
    var hasFp = typeof window.flatpickr === 'function';

    function setupPickers() {
        if (hasFp) {
            var common = {
                locale: (window.flatpickr.l10ns && window.flatpickr.l10ns.tr) || 'default',
                dateFormat: 'Y-m-d',
                altInput: true,
                altFormat: 'j F Y, D',
                disableMobile: true,
                onChange: function () { onDatesChanged(); }
            };
            fpStart = window.flatpickr(startEl, Object.assign({}, common, {
                minDate: today,
                maxDate: addDays(today, 365),
                disable: booked.map(function (b) { return { from: b.from, to: b.to }; })
            }));
            fpEnd = window.flatpickr(endEl, Object.assign({}, common, {
                minDate: addDays(today, 1)
            }));
        } else {
            startEl.min = iso(today);
            endEl.min = iso(addDays(today, 1));
            startEl.addEventListener('change', onDatesChanged);
            endEl.addEventListener('change', onDatesChanged);
        }
    }

    function onDatesChanged() {
        var s = parse(startEl.value);
        if (s) {
            // İade tarihi: alıştan 1 gün sonra ile (max süre / sonraki dolu tarih) arası
            var min = addDays(s, 1);
            var max = addDays(s, maxDays);
            var nb = nextBookedStart(s);
            if (nb && nb < max) max = nb;
            if (fpEnd) { fpEnd.set('minDate', min); fpEnd.set('maxDate', max); }
            else { endEl.min = iso(min); endEl.max = iso(max); }

            var e = parse(endEl.value);
            if (!e || e < min || e > max) {
                // İade tarihini mantıklı bir değere çek (varsayılan 3 gün)
                var def = addDays(s, 3);
                if (def > max) def = max;
                if (fpEnd) fpEnd.setDate(def, false); else endEl.value = iso(def);
            }
        }
        recalc();
    }

    // ---------- Özet ----------
    function sum(key) { return form.querySelector('[data-sum="' + key + '"]'); }

    function recalc() {
        var s = parse(startEl.value), e = parse(endEl.value);
        var days = s && e ? diffDays(s, e) : 0;
        if (days < 1) days = 0;

        sum('start').textContent = s ? fmtDate.format(s) : '—';
        sum('end').textContent = e ? fmtDate.format(e) : '—';
        sum('days').textContent = days ? days + ' gün' : '—';
        sum('days-n').textContent = days;
        sum('base').textContent = fmtMoney(price * days);

        var extrasHtml = '', extrasTotal = 0;
        form.querySelectorAll('input[name="extras[]"]:checked').forEach(function (cb) {
            var line = (+cb.getAttribute('data-per-day')) * days;
            extrasTotal += line;
            extrasHtml += '<li><span>' + cb.getAttribute('data-label') + '</span><b>' + fmtMoney(line) + '</b></li>';
        });
        sum('extras').innerHTML = extrasHtml;
        sum('total').textContent = fmtMoney(price * days + extrasTotal);

        // Müsaitlik bilgisi
        if (s && e && days > 0) {
            var busy = overlaps(s, e);
            note.hidden = false;
            note.className = 'availability-note mt-3 ' + (busy ? 'busy' : 'free');
            note.innerHTML = busy
                ? '<i class="fas fa-times-circle"></i> Seçtiğiniz tarihlerde araç dolu. Lütfen başka tarih seçin.'
                : '<i class="fas fa-check-circle"></i> Araç bu tarihlerde müsait.';
        } else {
            note.hidden = true;
        }
        return { days: days, busy: s && e ? overlaps(s, e) : false };
    }

    form.addEventListener('change', function (ev) {
        if (ev.target.name === 'extras[]') recalc();
        if (ev.target.classList.contains('is-invalid')) ev.target.classList.remove('is-invalid');
    });
    form.addEventListener('input', function (ev) {
        if (ev.target.classList.contains('is-invalid')) ev.target.classList.remove('is-invalid');
    });

    // ---------- Gönderim ----------
    function showError(msg, field) {
        errBox.innerHTML = '<i class="fas fa-exclamation-circle me-1"></i> ' + msg;
        errBox.hidden = false;
        if (field) {
            var el = form.querySelector('[name="' + field + '"]');
            if (el) {
                var visible = el._flatpickr && el._flatpickr.altInput ? el._flatpickr.altInput : el;
                visible.classList.add('is-invalid');
                visible.focus({ preventScroll: true });
                visible.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }
    }

    function clientValidate() {
        var st = recalc();
        if (!startEl.value) return ['Alış tarihini seçin.', 'start_date'];
        if (!endEl.value || st.days < 1) return ['İade tarihini seçin.', 'end_date'];
        if (st.busy) return ['Seçtiğiniz tarihlerde araç dolu. Lütfen başka tarih seçin.', 'start_date'];
        var name = form.renter_name.value.trim();
        if (name.length < 3) return ['Lütfen adınızı ve soyadınızı yazın.', 'renter_name'];
        if (!/^\+?\d{10,15}$/.test(form.renter_phone.value.replace(/[^\d+]/g, ''))) return ['Geçerli bir telefon numarası girin.', 'renter_phone'];
        if (!form.renter_email.checkValidity() || !form.renter_email.value) return ['Geçerli bir e-posta adresi girin.', 'renter_email'];
        if (!form.terms.checked) return ['Devam etmek için kiralama koşullarını onaylayın.', 'terms'];
        return null;
    }

    form.addEventListener('submit', function (ev) {
        ev.preventDefault();
        errBox.hidden = true;
        form.querySelectorAll('.is-invalid').forEach(function (el) { el.classList.remove('is-invalid'); });

        var problem = clientValidate();
        if (problem) { showError(problem[0], problem[1]); return; }

        submitBtn.disabled = true;
        var oldHtml = submitBtn.innerHTML;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Gönderiliyor…';

        fetch('api/reserve.php', { method: 'POST', body: new FormData(form), credentials: 'same-origin' })
            .then(function (r) { return r.json().catch(function () { return { ok: false, error: 'Sunucudan beklenmeyen yanıt geldi.' }; }); })
            .then(function (res) {
                if (!res.ok) {
                    showError(res.error || 'Rezervasyon oluşturulamadı.', res.field);
                    if (res.field === 'start_date') loadAvailability(); // biri az önce almış olabilir
                    return;
                }
                document.getElementById('bookingCode').textContent = res.code;
                var recap = '';
                Object.keys(res.summary || {}).forEach(function (k) {
                    var li = document.createElement('li');
                    li.innerHTML = '<span></span><b></b>';
                    li.firstChild.textContent = k;
                    li.lastChild.textContent = res.summary[k];
                    recap += li.outerHTML;
                });
                document.getElementById('bookingRecap').innerHTML = recap;
                new bootstrap.Modal(document.getElementById('bookingSuccess')).show();

                // Formu sıfırla ve takvimi güncelle
                form.reset();
                if (fpStart) fpStart.clear();
                if (fpEnd) fpEnd.clear();
                loadAvailability();
            })
            .catch(function () { showError('Bağlantı hatası. İnternetinizi kontrol edip tekrar deneyin.'); })
            .finally(function () { submitBtn.disabled = false; submitBtn.innerHTML = oldHtml; });
    });

    // ---------- Müsaitlik ----------
    function loadAvailability() {
        return fetch('api/availability.php?car_id=' + encodeURIComponent(carId), { credentials: 'same-origin' })
            .then(function (r) { return r.ok ? r.json() : { booked: [] }; })
            .then(function (data) {
                booked = Array.isArray(data.booked) ? data.booked : [];
                if (fpStart) fpStart.set('disable', booked.map(function (b) { return { from: b.from, to: b.to }; }));
                recalc();
            })
            .catch(function () { /* müsaitlik alınamasa da sunucu yine kontrol eder */ });
    }

    setupPickers();
    loadAvailability();
    recalc();
})();

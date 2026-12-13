/* Golden Combat Sport — interaksi halaman publik */
(function () {
    'use strict';

    var $ = function (s, c) { return (c || document).querySelector(s); };
    var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };

    /* ---------- Menu mobile ---------- */
    var toggle = $('[data-nav-toggle]');
    var mobile = $('[data-mobile-menu]');
    if (toggle && mobile) {
        toggle.addEventListener('click', function () {
            var open = mobile.classList.toggle('open');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            toggle.innerHTML = open ? '<i class="bi bi-x-lg"></i>' : '<i class="bi bi-list"></i>';
        });
    }

    /* ---------- Reveal saat scroll ---------- */
    var reveals = $$('.reveal');
    if ('IntersectionObserver' in window && reveals.length) {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) {
                if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); }
            });
        }, { threshold: 0.12 });
        reveals.forEach(function (el) { io.observe(el); });
    } else {
        reveals.forEach(function (el) { el.classList.add('in'); });
    }

    /* ---------- Counter angka (berjalan + realtime polling) ---------- */
    var animateCount = function (el, fromVal, toVal, suffix) {
        var start = null;
        var duration = 1200;
        var step = function (t) {
            if (!start) { start = t; }
            var p = Math.min((t - start) / duration, 1);
            var ease = 1 - Math.pow(1 - p, 4);
            el.textContent = Math.round(fromVal + (toVal - fromVal) * ease) + suffix;
            if (p < 1) { requestAnimationFrame(step); } else { el.textContent = toVal + suffix; }
        };
        requestAnimationFrame(step);
    };

    $$('[data-count]').forEach(function (el) {
        var target = parseInt(el.getAttribute('data-count'), 10) || 0;
        var suffix = el.getAttribute('data-suffix') || '';
        var done = false;
        var run = function () {
            if (done) { return; }
            done = true;
            animateCount(el, 0, target, suffix);
        };
        if ('IntersectionObserver' in window) {
            var o = new IntersectionObserver(function (en) { if (en[0].isIntersecting) { run(); o.disconnect(); } }, { threshold: 0.05 });
            o.observe(el);
        } else { run(); }
    });

    var statsSection = $('[data-stats-url]');
    if (statsSection && window.fetch) {
        var statsUrl = statsSection.getAttribute('data-stats-url');
        setInterval(function () {
            fetch(statsUrl, { headers: { 'Accept': 'application/json' } })
                .then(function (r) { return r.ok ? r.json() : null; })
                .then(function (data) {
                    if (!data) { return; }
                    Object.keys(data).forEach(function (k) {
                        var el = $('[data-stat-key="' + k + '"]', statsSection);
                        if (!el) { return; }
                        var nextVal = parseInt(data[k], 10) || 0;
                        var prevVal = parseInt(el.getAttribute('data-count'), 10) || 0;
                        if (nextVal !== prevVal) {
                            el.setAttribute('data-count', String(nextVal));
                            animateCount(el, prevVal, nextVal, el.getAttribute('data-suffix') || '');
                        }
                    });
                })
                .catch(function () {});
        }, 10000);
    }

    /* ---------- Kalender jadwal ---------- */
    var cal = $('[data-calendar]');
    if (cal) {
        var jadwal = [];
        try { jadwal = JSON.parse(cal.getAttribute('data-jadwal') || '[]'); } catch (e) { jadwal = []; }
        var bulanNama = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        var hariNama = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        var now = new Date();
        var view = new Date(now.getFullYear(), now.getMonth(), 1);
        var grid = $('[data-cal-grid]', cal);
        var title = $('[data-cal-title]', cal);
        var agenda = $('[data-agenda]');
        var selected = null;

        var sesiHari = function (dow) { return jadwal.filter(function (j) { return Number(j.hari_ke) === dow; }); };

        var tampilAgenda = function (tgl) {
            if (!agenda) { return; }
            var sesi = sesiHari(tgl.getDay());
            var judul = hariNama[tgl.getDay()] + ', ' + tgl.getDate() + ' ' + bulanNama[tgl.getMonth()] + ' ' + tgl.getFullYear();
            var html = '<h4>Detail Agenda</h4><div class="muted" style="font-size:.8rem">' + judul + '</div>';
            if (!sesi.length) {
                html += '<p class="empty">Tidak ada sesi latihan pada tanggal ini.</p>';
            } else {
                sesi.forEach(function (s) {
                    html += '<div class="agenda-item"><div class="t">' + s.jam + '</div><div class="d"><strong>' + s.label + '</strong><br>' +
                        (s.usia ? s.usia + '<br>' : '') + (s.lokasi || '') + '</div></div>';
                });
            }
            agenda.innerHTML = html;
        };

        var render = function () {
            title.textContent = bulanNama[view.getMonth()] + ' ' + view.getFullYear();
            var html = '';
            ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'].forEach(function (d) { html += '<div class="cal-dow">' + d + '</div>'; });
            var first = new Date(view.getFullYear(), view.getMonth(), 1).getDay();
            var days = new Date(view.getFullYear(), view.getMonth() + 1, 0).getDate();
            for (var i = 0; i < first; i++) { html += '<div class="cal-day empty"></div>'; }
            for (var d = 1; d <= days; d++) {
                var dt = new Date(view.getFullYear(), view.getMonth(), d);
                var has = sesiHari(dt.getDay()).length > 0;
                var cls = 'cal-day' + (has ? ' has' : '');
                if (dt.toDateString() === now.toDateString()) { cls += ' today'; }
                if (selected && dt.toDateString() === selected.toDateString()) { cls += ' sel'; }
                html += '<div class="' + cls + '" data-d="' + d + '">' + d + '</div>';
            }
            grid.innerHTML = html;
        };

        grid.addEventListener('click', function (e) {
            var cell = e.target.closest('.cal-day');
            if (!cell || cell.classList.contains('empty')) { return; }
            selected = new Date(view.getFullYear(), view.getMonth(), parseInt(cell.getAttribute('data-d'), 10));
            render();
            tampilAgenda(selected);
        });
        $('[data-cal-prev]', cal).addEventListener('click', function () { view = new Date(view.getFullYear(), view.getMonth() - 1, 1); render(); });
        $('[data-cal-next]', cal).addEventListener('click', function () { view = new Date(view.getFullYear(), view.getMonth() + 1, 1); render(); });

        // Pilih otomatis hari latihan terdekat
        var cari = new Date(now.getFullYear(), now.getMonth(), now.getDate());
        for (var k = 0; k < 8; k++) {
            if (sesiHari(cari.getDay()).length) { selected = new Date(cari); break; }
            cari.setDate(cari.getDate() + 1);
        }
        if (selected) { view = new Date(selected.getFullYear(), selected.getMonth(), 1); }
        render();
        if (selected) { tampilAgenda(selected); }
    }

    /* ---------- Form pendaftaran bertahap ---------- */
    var form = $('#regForm');
    if (form) {
        var steps = $$('.form-step', form);
        var tabs = $$('[data-step-tab]');
        var lines = $$('[data-step-line]');
        var current = 0;

        var show = function (n) {
            current = n;
            steps.forEach(function (s, i) { s.classList.toggle('active', i === n); });
            tabs.forEach(function (t, i) {
                t.classList.toggle('active', i === n);
                t.classList.toggle('done', i < n);
            });
            lines.forEach(function (l, i) { l.classList.toggle('fill', i < n); });
            if (n === steps.length - 1) { ringkasan(); }
            var top = form.getBoundingClientRect().top + window.pageYOffset - 110;
            window.scrollTo({ top: top, behavior: 'smooth' });
        };

        /* ---------- Pesan kesalahan form (bahasa Indonesia) ---------- */
        var labelOf = function (el) {
            var box = el.type === 'radio' ? el.closest('.opt-grid') : null;
            var l = box ? box.previousElementSibling : (el.id ? document.querySelector('label[for="' + el.id + '"]') : null);
            var t = l ? l.textContent.replace(/\*/g, '').replace(/\(opsional\)/i, '').trim() : '';
            return t || 'Kolom ini';
        };
        var targetOf = function (el) {
            if (el.type === 'radio') { return el.closest('.opt-grid'); }
            if (el.type === 'checkbox') { return el.closest('.form-check') || el; }
            return el;
        };
        var tandai = function (el, pesan) {
            var target = targetOf(el);
            if (!target) { return; }
            target.classList.add('is-invalid');
            if (el.type !== 'radio' && el.type !== 'checkbox') { el.classList.add('is-invalid'); }
            var next = target.nextElementSibling;
            if (!next || !next.classList.contains('field-error')) {
                next = document.createElement('div');
                next.className = 'field-error';
                next.setAttribute('role', 'alert');
                target.parentNode.insertBefore(next, target.nextSibling);
            }
            next.innerHTML = '<i class="bi bi-exclamation-circle-fill"></i> ';
            next.appendChild(document.createTextNode(pesan));
        };
        var bersih = function (el) {
            var target = targetOf(el);
            el.classList.remove('is-invalid');
            if (!target) { return; }
            target.classList.remove('is-invalid');
            var next = target.nextElementSibling;
            if (next && next.classList.contains('field-error')) { next.parentNode.removeChild(next); }
        };

        var valid = function (stepEl) {
            var ok = true; var firstBad = null;
            $$('input, select, textarea', stepEl).forEach(function (el) {
                if (el.type === 'hidden' || el.disabled) { return; }
                var pesan = '';
                if (el.type === 'radio') {
                    var grp = $$('input[name="' + el.name + '"]', stepEl);
                    if (el.required && !grp.some(function (r) { return r.checked; })) { pesan = 'Silakan pilih salah satu opsi'; }
                } else if (el.type === 'checkbox') {
                    if (el.required && !el.checked) { pesan = 'Centang kotak persetujuan untuk melanjutkan'; }
                } else if (el.required && !String(el.value).trim()) {
                    pesan = el.tagName === 'SELECT' ? 'Silakan pilih ' + labelOf(el).toLowerCase() : labelOf(el) + ' wajib diisi';
                } else if (el.name === 'whatsapp' && el.value && !/^[0-9]{10,15}$/.test(el.value.replace(/\D+/g, ''))) {
                    pesan = 'Nomor WhatsApp tidak valid (10–15 angka)';
                } else if (!el.checkValidity()) {
                    pesan = el.type === 'email' ? 'Format email belum benar' : labelOf(el) + ' belum sesuai';
                }
                if (pesan) {
                    ok = false; tandai(el, pesan);
                    if (!firstBad) { firstBad = el; }
                } else {
                    bersih(el);
                }
            });
            if (firstBad) {
                var fokus = firstBad.type === 'radio' ? firstBad.closest('.opt-grid') : firstBad;
                if (fokus && fokus.scrollIntoView) { fokus.scrollIntoView({ behavior: 'smooth', block: 'center' }); }
                if (firstBad.type !== 'radio' && firstBad.focus) { firstBad.focus({ preventScroll: true }); }
            }
            return ok;
        };

        $$('[data-next]', form).forEach(function (b) {
            b.addEventListener('click', function () { if (valid(steps[current])) { show(current + 1); } });
        });
        $$('[data-prev]', form).forEach(function (b) {
            b.addEventListener('click', function () { show(Math.max(0, current - 1)); });
        });
        $$('input, select, textarea', form).forEach(function (el) {
            var hapus = function () { bersih(el); };
            el.addEventListener('input', hapus);
            el.addEventListener('change', hapus);
        });

        // Cek saat menekan kirim / Enter; jangan loncat ke server sebelum langkah terakhir
        form.addEventListener('submit', function (e) {
            if (!valid(steps[current])) { e.preventDefault(); return; }
            if (current < steps.length - 1) { e.preventDefault(); show(current + 1); }
        });

        var rupiah = function (n) { return 'Rp' + String(n).replace(/\B(?=(\d{3})+(?!\d))/g, '.'); };
        var ringkasan = function () {
            var prog = $('input[name="program_id"]:checked', form);
            var paket = $('input[name="paket"]:checked', form);
            var elProg = $('[data-sum-program]'); var elPaket = $('[data-sum-paket]');
            var elReg = $('[data-sum-reg]'); var elTotal = $('[data-sum-total]');
            if (elProg) { elProg.textContent = prog ? prog.getAttribute('data-nama') : '-'; }
            if (paket && elPaket) {
                var reg = parseInt(form.getAttribute('data-registrasi') || '0', 10);
                var harga = parseInt(paket.getAttribute('data-harga') || '0', 10);
                elPaket.textContent = paket.getAttribute('data-nama') + ' — ' + rupiah(harga);
                if (elReg) { elReg.textContent = rupiah(reg); }
                if (elTotal) { elTotal.textContent = rupiah(reg + harga); }
            }
        };
        $$('input[name="paket"], input[name="program_id"]', form).forEach(function (r) { r.addEventListener('change', ringkasan); });

        // Jika server mengembalikan error, buka langkah yang berisi error pertama
        var bad = $('.is-invalid', form);
        if (bad) {
            var idx = steps.findIndex(function (s) { return s.contains(bad); });
            if (idx >= 0) { show(idx); }
        } else { show(0); window.scrollTo(0, 0); }
    }

    /* ---------- Salin nomor registrasi ---------- */
    $$('[data-copy]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var text = btn.getAttribute('data-copy');
            var done = function () {
                var old = btn.innerHTML;
                btn.innerHTML = '<i class="bi bi-check2"></i>';
                setTimeout(function () { btn.innerHTML = old; }, 1400);
            };
            if (navigator.clipboard) { navigator.clipboard.writeText(text).then(done); } else { done(); }
        });
    });

    /* ---------- Pratinjau upload bukti ---------- */
    $$('[data-upload]').forEach(function (zone) {
        var input = $('input[type=file]', zone);
        var label = $('[data-upload-label]', zone);
        var prev = $('[data-upload-preview]', zone);
        zone.addEventListener('click', function (e) { if (e.target !== input) { input.click(); } });
        input.addEventListener('change', function () {
            var f = input.files && input.files[0];
            if (!f) { return; }
            if (label) { label.textContent = f.name + ' (' + Math.round(f.size / 1024) + ' KB)'; }
            if (prev && f.type.indexOf('image/') === 0) {
                var r = new FileReader();
                r.onload = function (ev) { prev.src = ev.target.result; prev.style.display = 'block'; };
                r.readAsDataURL(f);
            }
        });
    });

    /* ---------- Metode pembayaran ---------- */
    $$('[data-metode]').forEach(function (r) {
        r.addEventListener('change', function () {
            var m = r.value;
            $$('[data-metode-panel]').forEach(function (p) { p.style.display = p.getAttribute('data-metode-panel') === m ? 'block' : 'none'; });
        });
    });
})();

/* ===== Revisi V3 ===== */
(function () {
    'use strict';

    /* Dropdown menu mobile (About Us & Program) */
    Array.prototype.slice.call(document.querySelectorAll('[data-m-dd]')).forEach(function (btn) {
        btn.addEventListener('click', function () {
            btn.parentNode.classList.toggle('open');
        });
    });

    /* Sembunyikan "Sesi latihan" bila paket 2x/minggu atau lebih (jadwal sudah ditentukan admin) */
    var wrap = document.querySelector('[data-sesi-wrap]');
    var radios = Array.prototype.slice.call(document.querySelectorAll('input[name="paket"][data-kali]'));
    if (wrap && radios.length) {
        var select = wrap.querySelector('select');
        var atur = function () {
            var dipilih = radios.filter(function (r) { return r.checked; })[0];
            var sembunyi = !!dipilih && parseInt(dipilih.getAttribute('data-kali'), 10) >= 2;
            wrap.style.display = sembunyi ? 'none' : '';
            if (select) {
                select.disabled = sembunyi;     // tidak ikut terkirim saat disembunyikan
                if (sembunyi) { select.value = ''; }
            }
        };
        radios.forEach(function (r) { r.addEventListener('change', atur); });
        atur();
    }
})();

/* ===== Revisi V4: bayangan navbar saat scroll + bar progres scroll ===== */
(function () {
    'use strict';
    var nav = document.querySelector('.gcs-nav');
    var bar = document.createElement('div');
    bar.className = 'scroll-progress';
    bar.setAttribute('aria-hidden', 'true');
    document.body.appendChild(bar);

    function onScroll() {
        var y = window.pageYOffset || document.documentElement.scrollTop;
        var h = document.documentElement.scrollHeight - window.innerHeight;
        if (nav) { nav.classList.toggle('scrolled', y > 8); }
        bar.style.width = (h > 0 ? Math.min(100, (y / h) * 100) : 0) + '%';
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
})();
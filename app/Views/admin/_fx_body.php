<?php
/**
 * Efek bersama panel admin (JavaScript + elemen akhir). Taruh sebelum </body>,
 * SETELAH library (Tabler, SweetAlert2, AlertifyJS, VanillaTilt, AOS, particles.js) dimuat.
 *
 * Opsi:  view('admin/_fx_body', ['fxFlash' => true])  -> tampilkan flashdata success/error/warning/info sebagai notifikasi.
 */
$fxPesan = [];
if (!empty($fxFlash)) {
    $peta = ['success' => 'success', 'error' => 'error', 'warning' => 'warning', 'info' => 'message'];
    foreach ($peta as $kunci => $tipe) {
        $nilai = session()->getFlashdata($kunci);
        if ($nilai) {
            $fxPesan[] = ['type' => $tipe, 'msg' => is_array($nilai) ? implode(' ', $nilai) : (string) $nilai];
        }
    }
}
?>
<div id="fxGlow" aria-hidden="true"></div>
<button type="button" id="fxTop" aria-label="Kembali ke atas" title="Kembali ke atas">
    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 19V5"/><path d="M5 12l7-7 7 7"/></svg>
</button>

<script>
(function () {
    'use strict';
    var D = document, W = window, B = D.body;
    var RM = !!(W.matchMedia && W.matchMedia('(prefers-reduced-motion: reduce)').matches);
    var FINE = !!(W.matchMedia && W.matchMedia('(hover: hover) and (pointer: fine)').matches);
    function $(s, c) { return (c || D).querySelector(s); }
    function $$(s, c) { return Array.prototype.slice.call((c || D).querySelectorAll(s)); }
    function esc(s) { return String(s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }
    function store(k, v) { try { if (v === undefined) return sessionStorage.getItem(k); sessionStorage.setItem(k, v); } catch (e) { return null; } }

    /* ---------- Siap (dipicu halaman yang punya preloader sendiri, atau saat load) ---------- */
    W.fxReady = false;
    function markReady() { if (W.fxReady) return; W.fxReady = true; D.dispatchEvent(new Event('fx:ready')); }
    function onReady(fn) { if (W.fxReady) fn(); else D.addEventListener('fx:ready', fn, { once: true }); }
    W.fxOnReady = onReady;
    D.addEventListener('fx:ready', function () { W.fxReady = true; });
    if (!D.getElementById('custom-preloader')) {
        if (D.readyState === 'complete') markReady(); else W.addEventListener('load', markReady);
    }

    /* ---------- 3. Progress bar pemuatan ---------- */
    var bar = $('#fxLoad'), barI = bar && bar.firstElementChild, bp = 0, bt = null, ft = null;
    function barSet(p) { bp = p; if (barI) barI.style.transform = 'scaleX(' + p + ')'; }
    var Load = {
        start: function () {
            if (!bar) return;
            clearInterval(bt); clearTimeout(ft);
            bar.classList.add('on'); barSet(0.08);
            bt = setInterval(function () { barSet(bp + (0.9 - bp) * 0.08); }, 220);
            ft = setTimeout(Load.done, 12000);
        },
        done: function () {
            if (!bar) return;
            clearInterval(bt); clearTimeout(ft);
            barSet(1);
            setTimeout(function () { bar.classList.remove('on'); setTimeout(function () { barSet(0); }, 350); }, 300);
        }
    };
    W.fxLoad = Load;
    Load.start();
    if (D.readyState === 'complete') Load.done(); else W.addEventListener('load', Load.done);

    /* ---------- 2. Transisi halaman: tirai melebar dari titik klik ---------- */
    var wipe = $('#fxWipe'), leaving = false;
    function leaveTo(url, x, y, label) {
        if (leaving) return;
        leaving = true;
        store('fxLeave', Date.now());
        if (wipe) {
            wipe.style.setProperty('--cx', x + 'px');
            wipe.style.setProperty('--cy', y + 'px');
            var t = $('.fx-w-txt', wipe);
            if (t) t.textContent = label || 'MEMUAT HALAMAN';
            void wipe.offsetWidth; /* terapkan titik asal dulu, baru jalankan animasi */
            wipe.classList.add('go');
        }
        Load.start();
        setTimeout(function () { W.location.href = url; }, RM ? 0 : 650);
        /* Jika tujuan berupa unduhan (halaman tidak berganti), buka tirai kembali. */
        setTimeout(function () { leaving = false; if (wipe) wipe.className = ''; Load.done(); try { sessionStorage.removeItem('fxLeave'); } catch (e) {} }, 6500);
    }
    W.fxLeave = leaveTo;

    var SKIP = /(export|unduh|download|cetak|print|pdf|excel|csv|backup)(\b|\/|$)|\.(pdf|xlsx?|csv|zip|docx?|png|jpe?g|gif)$/i;
    D.addEventListener('click', function (e) {
        if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
        var a = e.target.closest && e.target.closest('a[href]');
        if (!a) return;
        if (a.id === 'btn-logout' || (a.target && a.target !== '_self') || a.hasAttribute('download') || a.hasAttribute('data-bs-toggle') || a.hasAttribute('data-no-fx')) return;
        var h = a.getAttribute('href');
        if (!h || h.charAt(0) === '#' || /^(javascript|mailto|tel):/i.test(h)) return;
        var u; try { u = new URL(a.href, W.location.href); } catch (x) { return; }
        if (u.origin !== W.location.origin || SKIP.test(u.pathname)) return;
        if (u.pathname === W.location.pathname && u.search === W.location.search && u.hash) return;
        e.preventDefault();
        var kb = e.detail === 0;
        leaveTo(u.href, kb ? W.innerWidth / 2 : e.clientX, kb ? W.innerHeight / 2 : e.clientY, a.getAttribute('data-fx-label') || '');
    });
    D.addEventListener('submit', function (e) {
        var f = e.target;
        setTimeout(function () {
            if (!e.defaultPrevented && f && !f.hasAttribute('data-no-fx') && (!f.target || f.target === '_self')) Load.start();
        }, 0);
    });
    W.addEventListener('pageshow', function (e) {
        if (e.persisted) { leaving = false; if (wipe) wipe.className = ''; Load.done(); }
    });

    /* ---------- Scroll: progres, navbar menyusut/bersembunyi, tombol ke atas ---------- */
    var nav = $('#main-navbar'), prog = $('#fxScroll'), topBtn = $('#fxTop'), tick = false, lastY = W.pageYOffset || 0;
    function onScroll() {
        tick = false;
        var y = W.pageYOffset || D.documentElement.scrollTop || 0;
        var h = D.documentElement.scrollHeight - W.innerHeight;
        var p = h > 0 ? Math.min(1, y / h) : 0;
        if (prog) prog.style.transform = 'scaleX(' + p + ')';
        if (nav) {
            nav.classList.toggle('navbar-scrolled', y > 40);
            var open = nav.querySelector('.dropdown-menu.show, .navbar-collapse.show');
            if (y > lastY + 6 && y > 220 && !open) nav.classList.add('fx-hide');
            else if (y < lastY - 4 || y < 120 || open) nav.classList.remove('fx-hide');
        }
        if (topBtn) { topBtn.classList.toggle('show', y > 400); topBtn.style.setProperty('--p', Math.round(p * 100)); }
        lastY = y;
    }
    W.addEventListener('scroll', function () { if (!tick) { tick = true; requestAnimationFrame(onScroll); } }, { passive: true });
    onScroll();
    if (topBtn) topBtn.addEventListener('click', function () { W.scrollTo({ top: 0, behavior: RM ? 'auto' : 'smooth' }); });

    /* ---------- 4. Latar interaktif: cahaya kursor + paralaks orb ---------- */
    if (FINE && !RM) {
        var g = $('#fxGlow'), orbs = $('.bg-abstract-orbs');
        var gx = W.innerWidth / 2, gy = W.innerHeight / 2, tx = gx, ty = gy, run = false;
        var loop = function () {
            gx += (tx - gx) * 0.12; gy += (ty - gy) * 0.12;
            if (g) g.style.transform = 'translate3d(' + gx.toFixed(1) + 'px,' + gy.toFixed(1) + 'px,0)';
            if (Math.abs(tx - gx) + Math.abs(ty - gy) > 0.5) requestAnimationFrame(loop); else run = false;
        };
        W.addEventListener('pointermove', function (e) {
            tx = e.clientX; ty = e.clientY;
            if (g) g.style.opacity = 1;
            if (orbs) {
                orbs.style.setProperty('--px', (e.clientX / W.innerWidth - 0.5).toFixed(3));
                orbs.style.setProperty('--py', (e.clientY / W.innerHeight - 0.5).toFixed(3));
            }
            if (!run) { run = true; requestAnimationFrame(loop); }
        }, { passive: true });
        D.addEventListener('mouseleave', function () { if (g) g.style.opacity = 0; });
    }

    /* ---------- 7. Efek 3D / kemiringan dinamis ---------- */
    var TILT_OK = !!(W.VanillaTilt && FINE && !RM);
    if (TILT_OK) {
        var tc = $$('.tilt-card');
        if (tc.length) W.VanillaTilt.init(tc, { max: 7, speed: 450, glare: true, 'max-glare': 0.16, scale: 1.02, perspective: 1200 });
    }
    function tiltSmall(el) {
        /* kartu kecil di halaman layout: kemiringan halus; kartu berisi tabel/form dilewati agar tidak mengganggu */
        if (!TILT_OK || el.vanillaTilt || !el.classList.contains('card')) return;
        if (el.querySelector('table, form, input, select, textarea, canvas, .dropdown-menu') || el.offsetHeight > 280 || el.closest('.modal, .offcanvas')) return;
        W.VanillaTilt.init(el, { max: 3, speed: 500, glare: false, scale: 1, perspective: 1400 });
    }

    /* ---------- 1. Animasi muncul saat scroll (halaman layout), sadar arah scroll ---------- */
    if (B.classList.contains('usn-admin')) {
        var sel = '.usn-main-content .page-header, .usn-main-content .card, .usn-main-content .alert, .usn-main-content h1';
        var els = $$(sel).filter(function (el) { return !el.parentElement.closest('.card, .modal, .offcanvas, .dropdown-menu'); });
        if (!('IntersectionObserver' in W) || RM) {
            els.forEach(tiltSmall);
        } else {
            var io = new IntersectionObserver(function (entries) {
                var batch = entries.filter(function (en) { return en.isIntersecting; });
                batch.forEach(function (en, i) {
                    var el = en.target; io.unobserve(el);
                    el.style.setProperty('--dy', (en.boundingClientRect.top < 0 ? -30 : 34) + 'px');
                    el.style.setProperty('--d', (i * 70) + 'ms');
                    var fin = function (ev) {
                        if (ev.target !== el || ev.propertyName !== 'transform') return;
                        el.removeEventListener('transitionend', fin);
                        el.classList.remove('fx-rv', 'in');
                        el.style.removeProperty('--dy'); el.style.removeProperty('--d');
                        tiltSmall(el);
                    };
                    el.addEventListener('transitionend', fin);
                    requestAnimationFrame(function () { el.classList.add('in'); });
                });
            }, { threshold: 0.06, rootMargin: '0px 0px -5% 0px' });
            els.forEach(function (el) { el.classList.add('fx-rv'); io.observe(el); });
        }
    }

    /* ---------- Hitung angka naik ([data-count]) ---------- */
    onReady(function () {
        var fmt = new Intl.NumberFormat('id-ID');
        $$('[data-count]').forEach(function (el) {
            var to = +el.getAttribute('data-count') || 0;
            if (RM || !('IntersectionObserver' in W) || to === 0) { el.textContent = fmt.format(to); return; }
            el.textContent = '0'; el.classList.add('fx-count');
            var o = new IntersectionObserver(function (en) {
                if (!en[0].isIntersecting) return;
                o.disconnect();
                var t0 = null;
                (function step(ts) {
                    if (!t0) t0 = ts;
                    var p = Math.min(1, (ts - t0) / 1500), e = 1 - Math.pow(1 - p, 4);
                    el.textContent = fmt.format(Math.round(to * e));
                    if (p < 1) requestAnimationFrame(step);
                })(performance.now());
            }, { threshold: 0.4 });
            o.observe(el);
        });
    });

    /* ---------- Riak tombol & magnet ---------- */
    D.addEventListener('pointerdown', function (e) {
        var b = e.target.closest && e.target.closest('.btn-gold, .btn-maroon, .fx-ripple');
        if (!b) return;
        var r = b.getBoundingClientRect(), s = Math.max(r.width, r.height) * 2, sp = D.createElement('span');
        sp.className = 'fx-rip';
        sp.style.cssText = 'width:' + s + 'px;height:' + s + 'px;left:' + (e.clientX - r.left - s / 2) + 'px;top:' + (e.clientY - r.top - s / 2) + 'px';
        b.classList.add('fx-ripple-host'); b.appendChild(sp);
        setTimeout(function () { if (sp.parentNode) sp.parentNode.removeChild(sp); }, 700);
    });
    if (FINE && !RM) {
        $$('.fx-magnet').forEach(function (el) {
            el.addEventListener('pointermove', function (e) {
                var r = el.getBoundingClientRect();
                el.style.translate = ((e.clientX - r.left - r.width / 2) * 0.18).toFixed(1) + 'px ' + ((e.clientY - r.top - r.height / 2) * 0.28).toFixed(1) + 'px';
            });
            el.addEventListener('pointerleave', function () { el.style.translate = ''; });
        });
    }

    /* ---------- 5 & 6. SweetAlert2 + AlertifyJS: pusat notifikasi ---------- */
    var SW = {
        customClass: { popup: 'fx-swal' },
        showClass: { popup: 'fx-swal-in', backdrop: 'swal2-backdrop-show' },
        hideClass: { popup: 'fx-swal-out', backdrop: 'swal2-backdrop-hide' },
        backdrop: 'rgba(15,23,42,.78)', confirmButtonColor: '#8B0000', cancelButtonColor: '#0f172a'
    };
    function sw(o) { return W.Swal ? W.Swal.fire(Object.assign({}, SW, o)) : Promise.resolve({ isConfirmed: true }); }
    W.fxSwal = sw;

    var ICON = {
        success: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg>',
        error: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M6 6l12 12M18 6L6 18"/></svg>',
        warning: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 8v5"/><path d="M12 17h.01"/><path d="M10.3 3.9L2.4 18a2 2 0 0 0 1.7 3h15.8a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/></svg>',
        message: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/></svg>'
    };
    var HKEY = 'fxNotif', UKEY = 'fxUnread', hist = [];
    try { hist = JSON.parse(store(HKEY) || '[]') || []; } catch (e) { hist = []; }
    if (W.alertify) { try { W.alertify.set('notifier', 'position', 'bottom-right'); W.alertify.set('notifier', 'delay', 5); } catch (e) {} }

    function badge(ring) {
        var b = $('#bellCnt'), btn = $('#btnBell');
        if (b) { var n = +(store(UKEY) || 0); b.textContent = n > 9 ? '9+' : n; b.classList.toggle('on', n > 0); }
        if (ring && btn) { btn.classList.remove('ring'); void btn.offsetWidth; btn.classList.add('ring'); }
    }
    function notify(type, msg, opts) {
        type = ICON[type] ? type : 'message';
        opts = opts || {};
        if (!opts.silent) {
            hist.unshift({ t: type, m: String(msg), at: Date.now() });
            hist = hist.slice(0, 30);
            store(HKEY, JSON.stringify(hist));
            store(UKEY, (+(store(UKEY) || 0)) + 1);
            badge(true);
        }
        if (W.alertify) {
            var html = '<div class="fx-nm"><span class="fx-ni">' + ICON[type] + '</span><span class="fx-nt">' + esc(msg) + '</span></div>';
            (W.alertify[type] || W.alertify.message)(html, opts.wait || 5);
        }
    }
    W.fxNotify = notify;
    function ago(t) {
        var s = Math.max(1, Math.round((Date.now() - t) / 1000));
        if (s < 60) return s + ' detik lalu';
        if (s < 3600) return Math.round(s / 60) + ' menit lalu';
        return Math.round(s / 3600) + ' jam lalu';
    }
    function openBell() {
        store(UKEY, 0); badge(false);
        var rows = hist.length ? hist.map(function (h) {
            return '<li class="fx-bi ' + h.t + '"><span class="fx-ni">' + ICON[h.t] + '</span><div><b>' + esc(h.m) + '</b><small>' + ago(h.at) + '</small></div></li>';
        }).join('') : '<p class="my-4">Belum ada notifikasi pada sesi ini.</p>';
        sw({
            title: 'Pusat Notifikasi', html: '<ul class="fx-blist">' + rows + '</ul>',
            showCancelButton: hist.length > 0, confirmButtonText: 'Tutup', cancelButtonText: 'Hapus semua',
            reverseButtons: true, focusConfirm: false
        }).then(function (r) {
            if (r && r.dismiss === W.Swal.DismissReason.cancel) { hist = []; store(HKEY, '[]'); }
        });
    }
    var bell = $('#btnBell');
    if (bell) bell.addEventListener('click', openBell);
    badge(false);

    /* Logout dengan konfirmasi */
    var lo = $('#btn-logout');
    if (lo) lo.addEventListener('click', function (e) {
        e.preventDefault();
        var url = lo.href;
        if (!W.Swal) { leaveTo(url, W.innerWidth / 2, W.innerHeight / 2, 'MENUTUP SESI'); return; }
        sw({
            title: 'Konfirmasi Keluar', text: 'Apakah Anda yakin ingin mengakhiri sesi ini?', icon: 'warning', iconColor: '#FFD700',
            showCancelButton: true, confirmButtonText: 'Ya, Keluar', cancelButtonText: 'Batal', reverseButtons: true, focusCancel: true
        }).then(function (r) {
            if (!r.isConfirmed) return;
            try { sessionStorage.removeItem(HKEY); sessionStorage.removeItem(UKEY); sessionStorage.removeItem('fxGreet'); } catch (x) {}
            sw({ title: 'Sampai Jumpa!', text: 'Sesi Anda sedang ditutup…', icon: 'success', iconColor: '#FFD700', showConfirmButton: false, timer: 1400, timerProgressBar: true, allowOutsideClick: false })
                .then(function () { leaveTo(url, W.innerWidth / 2, W.innerHeight / 2, 'MENUTUP SESI'); });
        });
    });

    /* Pintasan papan ketik */
    function help() {
        sw({
            title: 'Pintasan Papan Ketik',
            html: '<div class="fx-keys"><div><kbd>/</kbd><span>Fokus ke kotak pencarian</span></div><div><kbd>N</kbd><span>Buka pusat notifikasi</span></div><div><kbd>?</kbd><span>Tampilkan bantuan ini</span></div></div>',
            confirmButtonText: 'Mengerti'
        });
    }
    D.addEventListener('keydown', function (e) {
        var t = e.target;
        var typing = t && (/^(INPUT|TEXTAREA|SELECT)$/.test(t.tagName) || t.isContentEditable);
        if (typing || e.ctrlKey || e.metaKey || e.altKey || B.classList.contains('swal2-shown')) return;
        if (e.key === '/') { var s = $('.nav-search-box input'); if (s && s.offsetParent) { e.preventDefault(); s.focus(); } }
        else if (e.key === '?') { help(); }
        else if (e.key === 'n' || e.key === 'N') { openBell(); }
    });

    /* Koneksi & judul tab */
    W.addEventListener('offline', function () { notify('error', 'Koneksi terputus. Perubahan belum tersimpan.', { wait: 6 }); });
    W.addEventListener('online', function () { notify('success', 'Koneksi pulih kembali.'); });
    var title0 = D.title;
    D.addEventListener('visibilitychange', function () { D.title = D.hidden ? 'Kami menunggu Anda · USN Papua' : title0; });

    /* Flashdata dari server -> notifikasi */
    var FLASH = <?= json_encode($fxPesan, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE); ?>;
    if (FLASH.length) onReady(function () {
        FLASH.forEach(function (f, i) { setTimeout(function () { notify(f.type, f.msg); }, 500 + i * 450); });
    });
})();
</script>
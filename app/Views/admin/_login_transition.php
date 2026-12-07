<?php // Partial khusus beranda publik. Panggil sekali sebelum </body>. ?>
<style>
#usnPublicLoginWipe {
    position: fixed; inset: 0; z-index: 2147483000;
    display: grid; place-items: center; overflow: hidden;
    background: radial-gradient(circle at 50% 38%, #fffdf4 0%, #fff0b5 48%, #FFD700 100%);
    clip-path: circle(0px at var(--usn-login-x, 50%) var(--usn-login-y, 50%));
    visibility: hidden; pointer-events: none;
    transition: clip-path .8s cubic-bezier(.7,0,.2,1), visibility 0s .8s;
}
#usnPublicLoginWipe[hidden] { display: none !important; }
#usnPublicLoginWipe.usn-login-go { visibility: visible; pointer-events: auto; clip-path: circle(var(--usn-login-radius, 150vmax) at var(--usn-login-x, 50%) var(--usn-login-y, 50%)); transition: clip-path .8s cubic-bezier(.7,0,.2,1); }
#usnPublicLoginWipe .usn-login-content { display: flex; flex-direction: column; align-items: center; gap: 18px; padding: 20px; text-align: center; opacity: 0; transform: translateY(12px); transition: opacity .35s .22s, transform .45s .22s; }
#usnPublicLoginWipe.usn-login-go .usn-login-content { opacity: 1; transform: none; }
#usnPublicLoginWipe .usn-login-logo { display: block; width: 92px !important; height: 92px !important; max-width: 92px !important; max-height: 92px !important; object-fit: cover; border-radius: 50%; border: 3px solid #FFD700; box-shadow: 0 0 0 8px rgba(139,0,0,.08), 0 8px 35px rgba(139,0,0,.22); background: #fff; box-sizing: border-box; }
#usnPublicLoginWipe .usn-login-label { color: #800000; font: 800 .85rem/1.6 'Plus Jakarta Sans', Arial, sans-serif; letter-spacing: .22em; }
@media (prefers-reduced-motion: reduce) { #usnPublicLoginWipe, #usnPublicLoginWipe .usn-login-content { transition: none !important; } }
@media print { #usnPublicLoginWipe { display: none !important; } }
</style>
<div id="usnPublicLoginWipe" hidden aria-hidden="true">
    <div class="usn-login-content" role="status">
        <img class="usn-login-logo" src="<?= esc(base_url('assets/img/logo-usp.jpg'), 'attr'); ?>" width="92" height="92" alt="" onerror="this.hidden=true;this.style.display='none'">
        <strong class="usn-login-label">MENUJU HALAMAN LOGIN</strong>
    </div>
</div>
<script>
(function () {
    'use strict';
    const wipe = document.getElementById('usnPublicLoginWipe');
    if (!wipe || wipe.dataset.bound) return;
    wipe.dataset.bound = '1';
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
    let leaving = false, navigateTimer, recoveryTimer;
    function reset() {
        clearTimeout(navigateTimer); clearTimeout(recoveryTimer);
        leaving = false; wipe.hidden = true;
        wipe.classList.remove('usn-login-go');
        wipe.setAttribute('aria-hidden', 'true');
    }
    document.addEventListener('click', function (e) {
        if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
        const a = e.target.closest && e.target.closest('a[data-usn-login-transition][href]');
        if (!a || a.hasAttribute('download') || (a.target && a.target !== '_self')) return;
        let url;
        try { url = new URL(a.href, location.href); } catch (_) { return; }
        if (url.origin !== location.origin || !/^https?:$/.test(url.protocol)) return;
        if (reduced.matches) return;
        e.preventDefault();
        if (leaving) return;
        leaving = true;
        const x = e.detail === 0 ? innerWidth / 2 : e.clientX;
        const y = e.detail === 0 ? innerHeight / 2 : e.clientY;
        wipe.style.setProperty('--usn-login-x', x + 'px');
        wipe.style.setProperty('--usn-login-y', y + 'px');
        wipe.style.setProperty('--usn-login-radius', (Math.hypot(Math.max(x, innerWidth - x), Math.max(y, innerHeight - y)) + 4) + 'px');
        wipe.hidden = false;
        wipe.setAttribute('aria-hidden', 'false');
        void wipe.offsetWidth;
        wipe.classList.add('usn-login-go');
        navigateTimer = setTimeout(function () { location.assign(url.href); }, 850);
        recoveryTimer = setTimeout(reset, 9000);
    });
    window.addEventListener('pageshow', function (e) { if (e.persisted) reset(); });
})();
</script>

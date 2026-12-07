<?php
/* Menu navbar: [path/URL, judul, deskripsi, ikon] */
$navMenus = [
    'Akademik' => ['head' => 'Layanan Akademik', 'items' => [
        ['kalender-akademik', 'Kalender Akademik', 'Jadwal kegiatan semester', 'calendar'],
        ['tenaga-pengajar',   'Tenaga Pengajar',   'Dosen dan pengajar',       'users'],
    ]],
    'Informasi' => ['head' => 'Pusat Informasi', 'items' => [
        ['berita', 'Berita Terbaru',  'Kabar terkini kampus',      'news'],
        ['agenda', 'Agenda Kampus',   'Kegiatan yang akan datang', 'flag'],
        ['galeri', 'Galeri Kegiatan', 'Dokumentasi momen kampus',  'photo'],
    ]],
];
$buku       = $buku ?? [];
$kategori   = $kategori ?? [];
$totalBuku  = count($buku);
/* Warna sampul pengganti bila buku tidak punya gambar sampul */
$gradients  = [['#800000', '#3b0606'], ['#0b1120', '#334155'], ['#92400e', '#d97706'], ['#5a0000', '#c0392b'], ['#1e293b', '#800000'], ['#7c2d12', '#b45309']];
$aturanJson = json_encode($aturan ?? null, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
/* Kata untuk pita berjalan */
$marquee = [];
foreach ($kategori as $k) { $marquee[] = $k['nama_kategori']; }
if (count($marquee) < 4) { $marquee = array_merge($marquee, ['Literasi', 'Referensi', 'Jurnal', 'Pustaka']); }
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge"/>
    <title><?= esc($title); ?> - <?= esc($universitas); ?></title>
    <script>
        document.documentElement.classList.add('js');
        /* Tirai pembuka hanya bila datang dari halaman situs ini sendiri (mis. dari loading beranda) */
        try { if (document.referrer && new URL(document.referrer).origin === location.origin) document.documentElement.classList.add('wipe-in'); } catch (e) {}
    </script>

    <link href="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta19/dist/css/tabler.min.css" rel="stylesheet"/>
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.3/dist/sweetalert2.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">

    <style>
        :root {
            --usn-maroon: #800000;
            --usn-maroon-dark: #5c0000;
            --usn-gold: #FFD700;
            --usn-dark: #0b1120;
            --bg-color: #f8fafc;
            --ease: cubic-bezier(0.22, 1, 0.36, 1);
        }

        html { scroll-behavior: smooth; }
        html, body { height: 100%; margin: 0; padding: 0; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--bg-color); color: #334155; overflow-x: hidden; display: flex; flex-direction: column; min-height: 100vh; }
        .page { display: flex; flex-direction: column; min-height: 100vh; width: 100%; }
        .page-wrapper { display: flex; flex-direction: column; flex: 1 0 auto; width: 100%; }
        .page-body { flex: 1 0 auto; }
        .font-serif { font-family: 'Playfair Display', serif; }
        .text-maroon { color: var(--usn-maroon) !important; }
        #katalog-section { scroll-margin-top: 100px; }

        /* ============ WALLPAPER (TIDAK DIUBAH) ============ */
        #particles-js { position: fixed; width: 100%; height: 100%; top: 0; left: 0; z-index: -1; background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); }

        /* ============ EFEK LATAR TAMBAHAN (di atas wallpaper, tidak mengubahnya) ============ */
        .fx-layer { position: fixed; inset: 0; z-index: -1; pointer-events: none; overflow: hidden; }
        .fx-orb { position: absolute; border-radius: 50%; filter: blur(80px); will-change: transform; }
        .fx-orb.o1 { left: -12vmax; top: 4vh; width: 46vmax; height: 46vmax; background: radial-gradient(circle, rgba(128,0,0,.5), transparent 70%); opacity: .2; }
        .fx-orb.o2 { right: -14vmax; top: 34vh; width: 42vmax; height: 42vmax; background: radial-gradient(circle, rgba(255,215,0,.55), transparent 70%); opacity: .26; }
        .fx-orb.o3 { left: 28vw; bottom: -22vmax; width: 44vmax; height: 44vmax; background: radial-gradient(circle, rgba(192,57,43,.45), transparent 70%); opacity: .16; }
        .fx-glow { position: absolute; left: 0; top: 0; width: 560px; height: 560px; border-radius: 50%; opacity: 0; transition: opacity .6s ease; background: radial-gradient(circle, rgba(255,215,0,.2), rgba(255,215,0,.06) 45%, transparent 70%); will-change: transform; }
        .fx-glow.on { opacity: 1; }
        #fxCanvas { position: fixed; inset: 0; width: 100%; height: 100%; z-index: 900; pointer-events: none; }

        /* ============ TIRAI TRANSISI HALAMAN ============ */
        #enterWipe { display: none; position: fixed; inset: 0; z-index: 99998; pointer-events: none; background: radial-gradient(circle at 50% 36%, #fffef8, #fff3c4 70%, #FFD700 100%); clip-path: circle(150% at 50% 36%); }
        .wipe-in #enterWipe { display: block; transition: clip-path .95s cubic-bezier(.7, 0, .2, 1) .05s; }
        .wipe-in #enterWipe.open { clip-path: circle(0% at 50% 36%); }
        #leaveWipe { position: fixed; inset: 0; z-index: 99997; pointer-events: none; display: grid; place-items: center; color: #fff; background: radial-gradient(circle at var(--cx, 50%) var(--cy, 50%), #a31616 0%, #800000 32%, #3b0606 100%); clip-path: circle(0% at var(--cx, 50%) var(--cy, 50%)); transition: clip-path .8s cubic-bezier(.7, 0, .2, 1); }
        #leaveWipe.go { clip-path: circle(150% at var(--cx, 50%) var(--cy, 50%)); pointer-events: auto; }
        .lw-in { display: flex; flex-direction: column; align-items: center; gap: 16px; opacity: 0; transition: opacity .4s ease .35s; }
        #leaveWipe.go .lw-in { opacity: 1; }
        .lw-in img { width: 84px; height: 84px; border-radius: 50%; background: #fff; padding: 5px; box-shadow: 0 0 0 4px rgba(255,215,0,.35), 0 18px 40px rgba(0,0,0,.4); }
        .lw-in b { font-weight: 800; letter-spacing: .3em; font-size: .9rem; color: var(--usn-gold); }
        .lw-bar { width: 200px; height: 4px; border-radius: 4px; background: rgba(255,255,255,.15); overflow: hidden; }
        .lw-bar i { display: block; height: 100%; width: 40%; border-radius: 4px; background: linear-gradient(90deg, transparent, var(--usn-gold), transparent); animation: lwSlide 1.1s ease-in-out infinite; }
        @keyframes lwSlide { from { transform: translateX(-100%); } to { transform: translateX(250%); } }

        /* ============ PROGRESS BAR ============ */
        .scroll-progress-container { position: fixed; top: 0; left: 0; width: 100%; height: 4px; z-index: 9999; }
        .scroll-progress-bar { height: 4px; width: 0%; background: linear-gradient(90deg, var(--usn-gold), var(--usn-maroon)); box-shadow: 0 0 12px rgba(128,0,0,.55); border-radius: 0 4px 4px 0; }

        /* ============ REVEAL (arah mengikuti scroll) ============ */
        .js .rv { opacity: 0; filter: blur(8px); transition: opacity .9s var(--ease), transform .9s var(--ease), filter .9s var(--ease); will-change: opacity, transform; }
        .js .rv[data-from="bottom"] { transform: translate3d(0, 44px, 0); }
        .js .rv[data-from="top"]    { transform: translate3d(0, -44px, 0); }
        .js .rv[data-rv="zoom"]     { transform: scale(.92); }
        .js .rv[data-rv="left"]     { transform: translate3d(-60px, 0, 0); }
        .js .rv[data-rv="right"]    { transform: translate3d(60px, 0, 0); }
        .js .rv.in { opacity: 1; filter: none; transform: none !important; transition-delay: var(--rv-d, 0ms); }

        .wm { position: absolute; top: -40px; left: 0; z-index: -1; pointer-events: none; white-space: nowrap; font-family: 'Playfair Display', serif; font-weight: 700; line-height: 1; font-size: clamp(4.5rem, 14vw, 11rem); color: transparent; -webkit-text-stroke: 1.5px rgba(128, 0, 0, .08); transform: translate3d(var(--wx, 0px), 0, 0); will-change: transform; }

        .text-shimmer { background: linear-gradient(90deg, #800000, #c0392b, #FFD700, #800000); background-size: 200% 100%; -webkit-background-clip: text; background-clip: text; color: transparent; -webkit-text-fill-color: transparent; animation: shimmer 7s linear infinite; }
        @keyframes shimmer { from { background-position: 0% 0; } to { background-position: 200% 0; } }

        /* ============ KARTU KACA + HOVER TANPA MELAYANG ============ */
        .glass-card { background: rgba(255,255,255,.85); border-radius: 22px; box-shadow: 0 8px 30px rgba(0,0,0,.05); border: 1px solid rgba(255,255,255,.8); transition: box-shadow .45s var(--ease), background-color .45s var(--ease); }
        .hover-card { position: relative; overflow: hidden; }
        .hover-card::before { content: ''; position: absolute; inset: 0; border-radius: inherit; padding: 2px; pointer-events: none; z-index: 3; background: linear-gradient(135deg, var(--usn-gold), var(--usn-maroon)); -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0); -webkit-mask-composite: xor; mask: linear-gradient(#000 0 0) content-box exclude, linear-gradient(#000 0 0); opacity: 0; transition: opacity .45s ease; }
        .hover-card::after { content: ''; position: absolute; top: 0; left: -120%; width: 55%; height: 100%; pointer-events: none; z-index: 3; background: linear-gradient(100deg, transparent, rgba(255,255,255,.6), transparent); transform: skewX(-20deg); transition: left .9s var(--ease); }
        .hover-card:hover, .hover-card:focus-visible { background-color: rgba(255,255,255,.97); background-image: radial-gradient(360px circle at var(--mx, 50%) var(--my, 50%), rgba(255,215,0,.16), transparent 65%); box-shadow: 0 18px 45px rgba(128,0,0,.13); outline: none; }
        .hover-card:hover::before, .hover-card:focus-visible::before { opacity: 1; }
        .hover-card:hover::after { left: 140%; }

        /* ============ NAVBAR PREMIUM (terpusat, 3 zona) ============ */
        .navbar-custom {
            position: fixed; top: 0; left: 0; right: 0; z-index: 1030;
            width: min(1240px, calc(100% - 28px)); margin: 14px auto 0; padding: 0;
            display: block; background: rgba(255,255,255,.74) !important;
            backdrop-filter: blur(20px) saturate(180%); -webkit-backdrop-filter: blur(20px) saturate(180%);
            border: 0; border-radius: 100px;
            box-shadow: 0 14px 40px rgba(128,0,0,.1), inset 0 1px 0 rgba(255,255,255,.95);
            transition: transform .6s var(--ease), opacity .4s ease, background .4s ease, box-shadow .4s ease, margin .5s var(--ease), width .5s var(--ease);
        }
        .navbar-custom::before { content: ''; position: absolute; inset: 0; border-radius: inherit; padding: 1.5px; pointer-events: none; background: linear-gradient(120deg, rgba(255,215,0,.95), rgba(128,0,0,.4), rgba(255,215,0,.95), rgba(128,0,0,.4)); background-size: 300% 100%; -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0); -webkit-mask-composite: xor; mask: linear-gradient(#000 0 0) content-box exclude, linear-gradient(#000 0 0); animation: borderFlow 9s linear infinite; }
        @keyframes borderFlow { from { background-position: 0% 0; } to { background-position: 300% 0; } }
        .navbar-scrolled { margin-top: 8px; width: min(1180px, calc(100% - 28px)); background: rgba(255,255,255,.93) !important; box-shadow: 0 22px 55px rgba(128,0,0,.16), inset 0 1px 0 rgba(255,255,255,.95); }
        .navbar-custom.nav-hidden { transform: translateY(-170%); opacity: 0; }
        .nav-inner { display: flex; align-items: center; flex-wrap: wrap; width: 100%; padding: 8px 12px 8px 14px; gap: 10px; }
        .nav-progress { position: absolute; left: 44px; right: 44px; bottom: 0; height: 3px; border-radius: 3px; overflow: hidden; pointer-events: none; }
        .nav-progress i { display: block; height: 100%; width: 100%; transform-origin: left; transform: scaleX(0); background: linear-gradient(90deg, var(--usn-gold), var(--usn-maroon)); }

        .navbar-brand { margin: 0 6px 0 0; padding: 0; }
        .brand-logo { position: relative; isolation: isolate; border-radius: 50%; padding: 3px; box-shadow: 0 6px 18px rgba(128,0,0,.2); }
        .brand-logo::before { content: ''; position: absolute; inset: 0; border-radius: 50%; z-index: -1; background: conic-gradient(var(--usn-gold), var(--usn-maroon), var(--usn-gold), var(--usn-maroon), var(--usn-gold)); }
        .navbar-brand:hover .brand-logo::before { animation: spinRing 2.5s linear infinite; }
        @keyframes spinRing { to { transform: rotate(360deg); } }
        .brand-logo .brand-logo-in { background: #fff; border-radius: 50%; padding: 3px; }
        .brand-logo img { display: block; height: 38px; width: 38px; object-fit: cover; border-radius: 50%; }
        .brand-title { color: var(--usn-maroon); font-size: 1.05rem; letter-spacing: 1.2px; line-height: 1.1; white-space: nowrap; }
        .brand-sub { font-size: .62rem; letter-spacing: 1.6px; text-transform: uppercase; font-weight: 700; color: #94a3b8; white-space: nowrap; }
        .brand-sub b { color: #c9a400; }

        .navbar-collapse { flex-grow: 1; align-items: center; gap: 10px; }
        .nav-dock { position: relative; display: flex; flex-direction: row; align-items: center; gap: 2px; margin: 0 auto; padding: 4px; border-radius: 50px; background: rgba(128,0,0,.05); box-shadow: inset 0 0 0 1px rgba(128,0,0,.06); list-style: none; }
        .nav-glider { position: absolute; top: 4px; bottom: 4px; left: 0; width: 0; border-radius: 50px; pointer-events: none; z-index: 0; opacity: 0; background: #fff; box-shadow: 0 6px 16px rgba(128,0,0,.12), inset 0 0 0 1px rgba(255,215,0,.5); transition: transform .5s var(--ease), width .5s var(--ease), opacity .3s ease; }
        .nav-dock .nav-item { position: relative; z-index: 1; }
        .nav-link { color: #475569 !important; font-size: .92rem; font-weight: 700; padding: .55rem 1.05rem !important; border-radius: 50px; background: transparent; white-space: nowrap; transition: color .3s ease; }
        .nav-link:hover, .nav-item.dropdown:hover .nav-link, .nav-link.show { color: var(--usn-maroon) !important; }
        .nav-link.dropdown-toggle::after { transition: transform .35s var(--ease); margin-left: 7px; }
        .nav-item.dropdown:hover .nav-link.dropdown-toggle::after, .nav-link.show::after { transform: rotate(-180deg); color: var(--usn-maroon); }

        .nav-actions { display: flex; align-items: center; gap: 8px; flex-shrink: 0; }
        .btn-login { white-space: nowrap; display: inline-flex; }
        .nav-icon { position: relative; width: 42px; height: 42px; border-radius: 50%; border: 1px solid #e8edf3; background: #fff; color: #475569; display: grid; place-items: center; cursor: pointer; flex: 0 0 42px; transition: background .3s ease, color .3s ease, border-color .3s ease, box-shadow .3s ease; }
        .nav-icon:hover { background: var(--usn-maroon); color: var(--usn-gold); border-color: var(--usn-maroon); box-shadow: 0 0 0 5px rgba(128,0,0,.1); }
        .nav-icon.has-dot::after { content: ''; position: absolute; top: 8px; right: 9px; width: 9px; height: 9px; border-radius: 50%; background: #ef4444; border: 2px solid #fff; animation: dotPulse 2s ease-out infinite; }
        .nav-icon.has-dot.seen::after { display: none; }
        @keyframes dotPulse { 0% { box-shadow: 0 0 0 0 rgba(239,68,68,.55); } 100% { box-shadow: 0 0 0 9px rgba(239,68,68,0); } }
        .nav-pill { display: inline-flex; align-items: center; gap: 8px; height: 42px; padding: 0 16px; border-radius: 50px; border: 1px solid #e8edf3; background: #fff; color: #1e293b; font-weight: 700; font-size: .88rem; text-decoration: none; white-space: nowrap; transition: border-color .3s ease, color .3s ease, box-shadow .3s ease; }
        .nav-pill:hover { border-color: var(--usn-maroon); color: var(--usn-maroon); box-shadow: 0 0 0 5px rgba(128,0,0,.07); }

        @media (min-width: 992px) { .nav-item.dropdown { position: relative !important; } }
        .dropdown-menu { background: rgba(255,255,255,.98) !important; backdrop-filter: blur(30px); border-radius: 24px; box-shadow: 0 30px 70px rgba(15,23,42,.16), 0 0 0 1px rgba(255,215,0,.25); border: 0; padding: 12px; width: 330px; display: block !important; position: absolute !important; top: 100% !important; left: 50% !important; margin-top: 16px !important; visibility: hidden; opacity: 0; transform: translate(-50%, -12px) scale(.96); transform-origin: top center; transition: opacity .35s ease, transform .45s var(--ease), visibility .35s; pointer-events: none; }
        .dropdown-menu::before { content: ''; position: absolute; top: -24px; left: 0; width: 100%; height: 28px; background: transparent; }
        .dropdown-menu::after { content: ''; position: absolute; top: -7px; left: 50%; width: 14px; height: 14px; background: #fff; border-left: 1px solid rgba(255,215,0,.35); border-top: 1px solid rgba(255,215,0,.35); transform: translateX(-50%) rotate(45deg); border-radius: 4px 0 0 0; }
        .dd-head { font-size: .66rem; font-weight: 800; letter-spacing: 2px; text-transform: uppercase; color: #b8860b; padding: 6px 12px 8px; }
        @media (min-width: 992px) { .nav-item.dropdown:hover .dropdown-menu { visibility: visible; opacity: 1; transform: translate(-50%, 0) scale(1); pointer-events: auto; } }
        .dropdown-menu.show { visibility: visible; opacity: 1; transform: translate(-50%, 0) scale(1); pointer-events: auto; }
        .dropdown-item { display: flex; align-items: center; gap: 14px; border-radius: 16px; padding: .65rem .75rem; margin-bottom: 3px; white-space: normal; opacity: 0; transform: translateX(-12px); transition: opacity .35s ease var(--d, 0s), transform .45s var(--ease) var(--d, 0s), background-color .25s ease; }
        .dropdown-menu a:nth-of-type(1) { --d: .03s; } .dropdown-menu a:nth-of-type(2) { --d: .07s; } .dropdown-menu a:nth-of-type(3) { --d: .11s; }
        .dropdown-menu.show .dropdown-item { opacity: 1; transform: none; }
        @media (min-width: 992px) { .nav-item.dropdown:hover .dropdown-item { opacity: 1; transform: none; } }
        .di-icon { width: 44px; height: 44px; flex: 0 0 44px; border-radius: 14px; display: grid; place-items: center; background: linear-gradient(135deg, rgba(128,0,0,.07), rgba(255,215,0,.22)); color: var(--usn-maroon); transition: background .35s ease, color .35s ease, box-shadow .35s ease; }
        .di-text strong { display: block; font-weight: 700; color: #1e293b; font-size: .95rem; line-height: 1.25; transition: color .25s ease; }
        .di-text small { display: block; color: #94a3b8; font-weight: 500; font-size: .78rem; margin-top: 2px; }
        .di-arrow { margin-left: auto; color: var(--usn-maroon); opacity: 0; transform: translateX(-8px); transition: opacity .3s ease, transform .35s var(--ease); }
        .dropdown-item:hover { background: linear-gradient(90deg, rgba(128,0,0,.06), rgba(255,215,0,.1)) !important; color: inherit !important; }
        .dropdown-item:hover .di-icon { background: linear-gradient(135deg, var(--usn-maroon), var(--usn-maroon-dark)); color: var(--usn-gold); box-shadow: 0 8px 18px rgba(128,0,0,.3); }
        .dropdown-item:hover .di-text strong { color: var(--usn-maroon); }
        .dropdown-item:hover .di-arrow { opacity: 1; transform: none; }

        @media (max-width: 1199.98px) { .nav-pill .lbl { display: none; } .nav-pill { padding: 0; width: 42px; justify-content: center; } }
        @media (max-width: 991.98px) {
            .navbar-custom { border-radius: 28px; }
            .navbar-custom::before { border-radius: 28px; }
            .nav-progress { left: 28px; right: 28px; }
            .navbar-toggler { margin-left: auto; }
            .navbar-collapse { flex-basis: 100%; flex-direction: column; align-items: stretch; padding: 10px 4px 8px; }
            .nav-dock { flex-direction: column; align-items: stretch; border-radius: 22px; margin: 0; }
            .nav-glider { display: none; }
            .nav-link { padding: .75rem 1rem !important; }
            .nav-actions { justify-content: center; flex-wrap: wrap; }
            .nav-pill { width: auto; padding: 0 16px; } .nav-pill .lbl { display: inline; }
            .dropdown-menu { position: static !important; display: none !important; visibility: visible; opacity: 1; transform: none; pointer-events: auto; width: 100%; box-shadow: none; background: rgba(128,0,0,.03) !important; margin-top: 6px !important; padding: 8px; }
            .dropdown-menu.show { display: block !important; transform: none; }
            .dropdown-menu::before, .dropdown-menu::after { display: none; }
            .dropdown-item { opacity: 1; transform: none; }
            .nav-item.dropdown:hover .dropdown-menu:not(.show) { display: none !important; }
        }

        /* ============ TOMBOL ============ */
        .btn-maroon { position: relative; overflow: hidden; background: linear-gradient(135deg, var(--usn-maroon) 0%, var(--usn-maroon-dark) 100%); color: #fff; border: none; font-weight: 700; letter-spacing: .5px; transition: box-shadow .35s ease, color .35s ease, filter .35s ease; box-shadow: 0 6px 15px rgba(128,0,0,.25); text-decoration: none; }
        .btn-maroon::after { content: ''; position: absolute; top: 0; left: -80%; width: 50%; height: 100%; background: linear-gradient(100deg, transparent, rgba(255,255,255,.35), transparent); transform: skewX(-20deg); transition: left .7s var(--ease); }
        .btn-maroon:hover { box-shadow: 0 0 0 5px rgba(128,0,0,.12), 0 10px 25px rgba(128,0,0,.4); color: var(--usn-gold) !important; filter: brightness(1.08); }
        .btn-maroon:hover::after { left: 130%; }
        .btn-login { height: 42px; padding: 0 18px 0 5px !important; gap: 10px; font-size: .9rem; }
        .btn-login .bl-icon { width: 32px; height: 32px; border-radius: 50%; display: grid; place-items: center; background: rgba(255,255,255,.18); transition: background .3s ease, color .3s ease; }
        .btn-login:hover .bl-icon { background: var(--usn-gold); color: var(--usn-maroon-dark); }
        .btn-light-custom { background: #fff; color: #1e293b; border: 1px solid #e2e8f0; font-weight: 700; transition: border-color .3s ease, box-shadow .3s ease, color .3s ease; }
        .btn-light-custom:hover { border-color: var(--usn-maroon); color: var(--usn-maroon); box-shadow: 0 0 0 5px rgba(128,0,0,.07); }

        /* ============ HERO ============ */
        .hero-section { padding: 8.5rem 0 2.2rem 0; text-align: center; position: relative; transform-origin: 50% 0; will-change: opacity, transform; }
        .hero-badge { display: inline-flex; align-items: center; gap: 10px; padding: 8px 18px; border-radius: 50px; background: #fff; border: 1px solid rgba(128,0,0,.1); box-shadow: 0 6px 18px rgba(0,0,0,.05); font-weight: 700; font-size: .85rem; color: #1e293b; margin-bottom: 1.6rem; }
        .hero-badge i { width: 9px; height: 9px; border-radius: 50%; background: #10b981; animation: hintPulse 1.9s ease-out infinite; }
        @keyframes hintPulse { 0% { box-shadow: 0 0 0 0 rgba(16,185,129,.5); } 100% { box-shadow: 0 0 0 10px rgba(16,185,129,0); } }
        .hero-title { font-size: clamp(2.3rem, 6vw, 4rem); line-height: 1.12; letter-spacing: -1px; }
        .hero-sub { font-size: 1.15rem; line-height: 1.7; max-width: 700px; }

        /* Pencarian */
        .search-wrap { position: relative; display: flex; align-items: center; gap: 6px; max-width: 780px; margin: 0 auto; padding: 8px 10px 8px 14px; background: rgba(255,255,255,.96); border-radius: 60px; box-shadow: 0 18px 45px rgba(128,0,0,.09); transition: box-shadow .4s ease; }
        .search-wrap::before { content: ''; position: absolute; inset: 0; border-radius: inherit; padding: 2px; pointer-events: none; background: linear-gradient(120deg, #FFD700, #800000, #FFD700, #800000); background-size: 300% 100%; -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0); -webkit-mask-composite: xor; mask: linear-gradient(#000 0 0) content-box exclude, linear-gradient(#000 0 0); opacity: 0; transition: opacity .35s ease; animation: borderFlow 6s linear infinite; }
        .search-wrap:focus-within { box-shadow: 0 24px 60px rgba(128,0,0,.16); }
        .search-wrap:focus-within::before { opacity: 1; }
        .search-input { border: none; background: transparent; box-shadow: none; font-size: 1.1rem; padding: 10px 12px; width: 100%; color: #0b1120; min-width: 0; }
        .search-input:focus { outline: none; }
        .s-clear { display: none; border: 0; width: 34px; height: 34px; flex: 0 0 34px; border-radius: 50%; background: #f1f5f9; color: #64748b; cursor: pointer; place-items: center; transition: background .25s ease, color .25s ease; }
        .s-clear.show { display: grid; }
        .s-clear:hover { background: var(--usn-maroon); color: #fff; }
        .s-kbd { flex: 0 0 auto; font-family: ui-monospace, Menlo, monospace; font-size: .8rem; font-weight: 700; color: #94a3b8; border: 1px solid #e2e8f0; border-bottom-width: 2px; border-radius: 8px; padding: 2px 9px; background: #f8fafc; }
        @media (max-width: 575.98px) { .s-kbd { display: none; } .search-wrap .btn { padding-left: 1.2rem !important; padding-right: 1.2rem !important; } }

        /* Kategori */
        #category-filters { display: flex; flex-wrap: wrap; justify-content: center; gap: 10px; margin-top: 1.7rem; }
        .btn-category { position: relative; display: inline-flex; align-items: center; gap: 8px; padding: .55rem 1.1rem .55rem 1.3rem; border-radius: 50px; border: 1px solid rgba(128,0,0,.18); background: rgba(255,255,255,.9); color: #334155; font-weight: 700; font-size: .95rem; cursor: pointer; transition: background-color .3s ease, color .3s ease, border-color .3s ease, box-shadow .3s ease; }
        .btn-category .cnt { min-width: 26px; padding: 1px 8px; border-radius: 20px; background: rgba(128,0,0,.08); color: var(--usn-maroon); font-size: .75rem; font-weight: 800; text-align: center; transition: background-color .3s ease, color .3s ease; }
        .btn-category:hover { border-color: var(--usn-maroon); color: var(--usn-maroon); background: #fff; box-shadow: 0 0 0 4px rgba(128,0,0,.07); }
        .btn-category.active { background: linear-gradient(135deg, var(--usn-maroon), var(--usn-maroon-dark)); color: var(--usn-gold); border-color: transparent; box-shadow: 0 10px 25px rgba(128,0,0,.3); }
        .btn-category.active .cnt { background: rgba(255,215,0,.2); color: var(--usn-gold); }

        /* ============ PITA BERJALAN (kecepatan & arah mengikuti scroll) ============ */
        .marquee { position: relative; overflow: hidden; margin: 2.6rem 0 3rem; padding: 18px 0; background: linear-gradient(100deg, #3b0606, #800000 45%, #5c0000); border-top: 2px solid var(--usn-gold); border-bottom: 2px solid var(--usn-gold); box-shadow: 0 18px 45px rgba(128,0,0,.25); }
        .marquee::before, .marquee::after { content: ''; position: absolute; top: 0; bottom: 0; width: 120px; z-index: 2; pointer-events: none; }
        .marquee::before { left: 0; background: linear-gradient(90deg, #3b0606, transparent); }
        .marquee::after { right: 0; background: linear-gradient(270deg, #3b0606, transparent); }
        .mq-track { display: flex; width: max-content; will-change: transform; }
        .mq-set { display: flex; align-items: center; flex: 0 0 auto; }
        .mq-set span { font-family: 'Playfair Display', serif; font-weight: 700; font-size: clamp(1.4rem, 3vw, 2.2rem); letter-spacing: .04em; text-transform: uppercase; white-space: nowrap; color: var(--usn-gold); padding: 0 .4em; }
        .mq-set span:nth-child(4n+3) { color: transparent; -webkit-text-stroke: 1.2px rgba(255,215,0,.85); }
        .mq-set i { font-style: normal; color: rgba(255,255,255,.55); font-size: 1.1rem; padding: 0 .6em; }

        /* ============ TOOLBAR ============ */
        #katalog-section { position: relative; isolation: isolate; padding-bottom: 5rem; }
        .k-toolbar { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 14px; padding: 12px 16px 12px 22px; margin-bottom: 1.8rem; background: rgba(255,255,255,.88); border-radius: 22px; border: 1px solid rgba(255,255,255,.9); box-shadow: 0 8px 30px rgba(0,0,0,.05); }
        .k-count { font-weight: 600; color: #64748b; display: flex; align-items: center; gap: 10px; }
        .k-count b { color: var(--usn-maroon); font-weight: 800; }
        .k-count .dot { width: 9px; height: 9px; border-radius: 50%; background: var(--usn-gold); box-shadow: 0 0 0 4px rgba(255,215,0,.25); }
        .k-tools { display: flex; flex-wrap: wrap; align-items: center; gap: 14px; }
        .k-switch { display: inline-flex; align-items: center; gap: 10px; cursor: pointer; font-weight: 700; font-size: .9rem; color: #475569; margin: 0; user-select: none; }
        .k-switch input { position: absolute; opacity: 0; pointer-events: none; }
        .k-switch .trk { position: relative; width: 44px; height: 24px; border-radius: 24px; background: #cbd5e1; transition: background .3s ease; }
        .k-switch .trk::after { content: ''; position: absolute; top: 3px; left: 3px; width: 18px; height: 18px; border-radius: 50%; background: #fff; box-shadow: 0 2px 6px rgba(0,0,0,.25); transition: left .35s var(--ease); }
        .k-switch input:checked + .trk { background: linear-gradient(135deg, var(--usn-maroon), #c0392b); }
        .k-switch input:checked + .trk::after { left: 23px; }
        .k-switch input:focus-visible + .trk { box-shadow: 0 0 0 4px rgba(128,0,0,.2); }
        .k-select { appearance: none; -webkit-appearance: none; border: 1px solid #e2e8f0; background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%23800000' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6l6-6'/%3E%3C/svg%3E") no-repeat right 14px center; padding: .55rem 2.4rem .55rem 1rem; border-radius: 50px; font-weight: 700; font-size: .9rem; color: #334155; cursor: pointer; transition: border-color .3s ease, box-shadow .3s ease; }
        .k-select:hover, .k-select:focus { border-color: var(--usn-maroon); box-shadow: 0 0 0 4px rgba(128,0,0,.07); outline: none; }
        .k-view { display: inline-flex; padding: 4px; border-radius: 50px; background: #f1f5f9; }
        .k-view button { border: 0; width: 38px; height: 34px; border-radius: 50px; background: transparent; color: #64748b; display: grid; place-items: center; cursor: pointer; transition: background .3s ease, color .3s ease, box-shadow .3s ease; }
        .k-view button.active { background: linear-gradient(135deg, var(--usn-maroon), var(--usn-maroon-dark)); color: var(--usn-gold); box-shadow: 0 6px 14px rgba(128,0,0,.28); }
        .k-share { width: 40px; height: 40px; border-radius: 50%; border: 1px solid #e2e8f0; background: #fff; color: #475569; display: grid; place-items: center; cursor: pointer; transition: background .3s ease, color .3s ease, border-color .3s ease; }
        .k-share:hover { background: var(--usn-maroon); color: var(--usn-gold); border-color: var(--usn-maroon); }

        /* ============ KARTU BUKU ============ */
        .book-item.is-off { display: none !important; }
        .book-item.pop { animation: kPop .65s var(--ease) backwards; }
        @keyframes kPop { from { opacity: 0; transform: perspective(800px) rotateX(-14deg) scale(.9); } to { opacity: 1; transform: none; } }

        .book-card { display: flex; flex-direction: column; height: 100%; cursor: pointer; padding: 12px; background: rgba(255,255,255,.9); }
        .bk-cover { position: relative; width: 100%; aspect-ratio: 5 / 7; border-radius: 6px 14px 14px 6px; overflow: hidden; background: #e2e8f0; box-shadow: 0 14px 28px rgba(15,23,42,.18), 0 3px 8px rgba(15,23,42,.1); isolation: isolate; }
        .bk-cover::after { content: ''; position: absolute; inset: 0; z-index: 2; pointer-events: none; background: linear-gradient(90deg, rgba(0,0,0,.34) 0, rgba(255,255,255,.2) 2.2%, rgba(0,0,0,.12) 4.5%, transparent 9%), linear-gradient(115deg, rgba(255,255,255,.18), transparent 38%); }
        .bk-ph { position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 12px; padding: 16% 12% 12% 14%; text-align: center; color: #fff; }
        .bk-ph svg { opacity: .9; color: var(--usn-gold); }
        .bk-ph span { font-family: 'Playfair Display', serif; font-weight: 700; font-size: .95rem; line-height: 1.3; display: -webkit-box; -webkit-line-clamp: 4; -webkit-box-orient: vertical; overflow: hidden; text-shadow: 0 2px 8px rgba(0,0,0,.35); }
        .bk-ph::before { content: ''; position: absolute; inset: 9px 9px 9px 15px; border: 1px solid rgba(255,215,0,.45); border-radius: 3px 8px 8px 3px; }
        .bk-img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; transition: transform .8s var(--ease), opacity .6s ease; }
        .js .bk-img { opacity: 0; }
        .js .bk-img.ld { opacity: 1; }
        .book-card:hover .bk-img { transform: scale(1.07); }
        .bk-badge { position: absolute; top: 10px; right: 10px; z-index: 3; background: rgba(255,255,255,.95); color: var(--usn-maroon); font-weight: 800; padding: 5px 11px; border-radius: 20px; font-size: .7rem; letter-spacing: .3px; box-shadow: 0 4px 15px rgba(0,0,0,.12); max-width: 80%; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .bk-view { position: absolute; left: 0; right: 0; bottom: 0; z-index: 4; display: flex; align-items: center; justify-content: center; gap: 8px; padding: 12px; font-weight: 800; font-size: .85rem; color: var(--usn-gold); background: linear-gradient(180deg, transparent, rgba(92,0,0,.92) 45%); transform: translateY(101%); transition: transform .5s var(--ease); }
        .book-card:hover .bk-view, .book-card:focus-visible .bk-view { transform: none; }
        .bk-info { margin-top: 1.1rem; display: flex; flex-direction: column; flex-grow: 1; padding: 0 6px 4px; min-width: 0; }
        .bk-title { font-weight: 800; color: #0b1120; font-size: 1.05rem; line-height: 1.4; margin: 0 0 6px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; transition: color .3s ease; }
        .book-card:hover .bk-title { color: var(--usn-maroon); }
        .bk-author { color: #64748b; font-weight: 500; font-size: .88rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .bk-syn { display: none; color: #64748b; font-size: .92rem; line-height: 1.6; margin: 8px 0 0; }
        .bk-foot { margin-top: auto; padding-top: 14px; }
        .bk-pill { display: inline-flex; align-items: center; gap: 8px; padding: 6px 14px; border-radius: 50px; font-weight: 800; font-size: .8rem; }
        .bk-pill i { width: 8px; height: 8px; border-radius: 50%; background: currentColor; box-shadow: 0 0 8px currentColor; }
        .bk-pill.ok { background: rgba(16,185,129,.12); color: #059669; }
        .bk-pill.no { background: rgba(239,68,68,.1); color: #dc2626; }
        .bk-meter { height: 4px; border-radius: 4px; background: rgba(15,23,42,.08); overflow: hidden; margin-top: 12px; }
        .bk-meter i { display: block; height: 100%; width: var(--w, 0%); background: linear-gradient(90deg, #10b981, #34d399); border-radius: 4px; }
        .bk-meter.no i { background: #ef4444; }
        mark.hl { background: linear-gradient(transparent 55%, rgba(255,215,0,.55) 55%); color: inherit; padding: 0 1px; }

        .list-view .book-item { flex: 0 0 100%; max-width: 100%; width: 100%; }
        .list-view .book-card { flex-direction: row; gap: 22px; align-items: stretch; }
        .list-view .bk-cover { width: 120px; flex: 0 0 120px; align-self: flex-start; }
        .list-view .bk-info { margin-top: 0; padding: 4px 0; }
        .list-view .bk-syn { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .list-view .bk-view { display: none; }
        .list-view .bk-foot { max-width: 320px; }
        @media (max-width: 575.98px) { .list-view .bk-cover { width: 92px; flex-basis: 92px; } .list-view .bk-syn { display: none; } }

        .empty-state { background: rgba(255,255,255,.95); border: 1px solid #fff; border-radius: 28px; padding: 4.5rem 2rem; box-shadow: 0 20px 50px rgba(0,0,0,.05); max-width: 760px; margin: 0 auto; text-align: center; }
        .empty-state .static-icon { color: var(--usn-maroon); filter: drop-shadow(0 15px 20px rgba(128,0,0,.15)); margin-bottom: 1.6rem; }

        /* ============ SWEETALERT2 KUSTOM ============ */
        .swal2-container { z-index: 3000 !important; }
        .swal2-container.swal2-backdrop-show, .swal2-container.swal2-noanimation { background: rgba(11,17,32,.7) !important; backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px); }
        .swal2-container.swal2-top-end.k-toast-wrap, .swal2-container.k-toast-wrap { padding-top: 92px !important; background: transparent !important; backdrop-filter: none !important; }

        /* Toast notifikasi */
        .k-toast.swal2-popup.swal2-toast { position: relative; overflow: hidden; background: rgba(255,255,255,.97) !important; border-radius: 18px !important; border: 1px solid rgba(255,215,0,.5); box-shadow: 0 18px 45px rgba(128,0,0,.2) !important; padding: 12px 18px 14px 20px !important; }
        .k-toast.swal2-toast::before { content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 5px; background: linear-gradient(180deg, var(--usn-gold), var(--usn-maroon)); }
        .k-toast .swal2-title { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700; color: #1e293b; font-size: .92rem; margin: 0 6px; }
        .k-toast .swal2-timer-progress-bar { background: linear-gradient(90deg, var(--usn-gold), var(--usn-maroon)); height: 3px; }
        .k-toast-in { animation: kToastIn .7s var(--ease); }
        .k-toast-out { animation: kToastOut .4s ease-in forwards; }
        @keyframes kToastIn { 0% { opacity: 0; transform: translateX(120%) skewX(-14deg); } 55% { opacity: 1; transform: translateX(-10px) skewX(4deg); } 100% { opacity: 1; transform: none; } }
        @keyframes kToastOut { to { opacity: 0; transform: translateX(120%) skewX(12deg); } }

        /* Popup umum + detail buku */
        .k-pop-in { animation: kPopIn .65s var(--ease); }
        .k-pop-out { animation: kPopOut .35s ease-in forwards; }
        @keyframes kPopIn { from { opacity: 0; transform: perspective(900px) rotateX(-14deg) translateY(50px) scale(.94); } to { opacity: 1; transform: none; } }
        @keyframes kPopOut { to { opacity: 0; transform: perspective(900px) rotateX(10deg) translateY(30px) scale(.96); } }
        .swal-btn-maroon, .swal-btn-light { border: 0; cursor: pointer; font-family: inherit; font-weight: 700; border-radius: 50px; padding: 12px 28px; font-size: .95rem; transition: box-shadow .3s ease, color .3s ease, border-color .3s ease, filter .3s ease; }
        .swal-btn-maroon { background: linear-gradient(135deg, var(--usn-maroon), var(--usn-maroon-dark)); color: #fff; box-shadow: 0 6px 15px rgba(128,0,0,.25); }
        .swal-btn-maroon:hover { color: var(--usn-gold); box-shadow: 0 0 0 5px rgba(128,0,0,.12), 0 10px 25px rgba(128,0,0,.35); filter: brightness(1.08); }
        .swal-btn-light { background: #fff; color: #334155; border: 1px solid #e2e8f0; }
        .swal-btn-light:hover { border-color: var(--usn-maroon); color: var(--usn-maroon); box-shadow: 0 0 0 5px rgba(128,0,0,.07); }
        .swal2-popup.k-plain { border-radius: 26px !important; padding: 2rem 1.6rem 1.6rem !important; box-shadow: 0 35px 80px rgba(0,0,0,.35) !important; }
        .swal2-popup.k-plain .swal2-title { font-family: 'Playfair Display', serif; color: var(--usn-maroon); font-weight: 700; }
        .swal2-popup .swal2-close:hover { color: var(--usn-maroon); background: transparent; }

        .swal2-popup.kswal { padding: 0 !important; border-radius: 28px !important; overflow: hidden; width: min(940px, 94vw) !important; max-height: 94vh; background: linear-gradient(90deg, #3b0606 0, #3b0606 300px, #fff 300px) !important; box-shadow: 0 40px 90px rgba(0,0,0,.4) !important; }
        .kswal .swal2-html-container { margin: 0 !important; padding: 0 !important; overflow: visible; text-align: left; }
        .kswal .swal2-actions { margin: 0 !important; padding: 18px 30px 26px 338px; width: 100%; box-sizing: border-box; justify-content: flex-start; gap: 12px; border-top: 0; }
        .kswal .swal2-close { top: 14px; right: 14px; z-index: 6; width: 42px; height: 42px; border-radius: 50%; background: #fff; color: #475569; border: 1px solid #e2e8f0; font-size: 1.8rem; line-height: 1; transition: background .3s ease, color .3s ease; }
        .kswal .swal2-close:hover { background: var(--usn-maroon); color: var(--usn-gold); }
        .sw-detail { display: grid; grid-template-columns: 300px 1fr; animation: swSwap .55s var(--ease); }
        @keyframes swSwap { from { opacity: 0; transform: translateX(18px); } to { opacity: 1; transform: none; } }
        .sw-side { position: relative; padding: 38px 30px 30px; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 18px; background: radial-gradient(circle at 30% 20%, #8a1414, #3b0606 72%); overflow: hidden; }
        .sw-side::before { content: ''; position: absolute; inset: 0; background-image: linear-gradient(rgba(255,255,255,.05) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.05) 1px, transparent 1px); background-size: 40px 40px; -webkit-mask-image: radial-gradient(circle, #000, transparent 75%); mask-image: radial-gradient(circle, #000, transparent 75%); }
        .sw-cover { position: relative; width: 100%; max-width: 210px; aspect-ratio: 5 / 7; border-radius: 6px 14px 14px 6px; overflow: hidden; box-shadow: 0 30px 50px rgba(0,0,0,.5), 0 8px 14px rgba(0,0,0,.3); isolation: isolate; }
        .sw-cover::after { content: ''; position: absolute; inset: 0; z-index: 3; pointer-events: none; background: linear-gradient(90deg, rgba(0,0,0,.34) 0, rgba(255,255,255,.2) 2.2%, rgba(0,0,0,.12) 4.5%, transparent 9%); }
        .sw-cover img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; z-index: 2; }
        .sw-ph { position: absolute; inset: 0; display: grid; place-items: center; padding: 18% 12% 12% 16%; text-align: center; color: #fff; z-index: 1; }
        .sw-ph::before { content: ''; position: absolute; inset: 10px 10px 10px 18px; border: 1px solid rgba(255,215,0,.5); border-radius: 3px 9px 9px 3px; }
        .sw-ph span { font-family: 'Playfair Display', serif; font-weight: 700; font-size: 1.05rem; line-height: 1.35; text-shadow: 0 2px 8px rgba(0,0,0,.4); display: -webkit-box; -webkit-line-clamp: 5; -webkit-box-orient: vertical; overflow: hidden; }
        .sw-count { position: relative; z-index: 1; font-weight: 800; font-size: .78rem; letter-spacing: 2px; color: rgba(255,215,0,.9); }
        .sw-body { padding: 38px 38px 6px; display: flex; flex-direction: column; min-width: 0; max-height: 64vh; overflow-y: auto; }
        .sw-cat { align-self: flex-start; padding: 5px 14px; border-radius: 50px; background: linear-gradient(135deg, rgba(128,0,0,.08), rgba(255,215,0,.3)); color: var(--usn-maroon); font-weight: 800; font-size: .72rem; letter-spacing: 1px; text-transform: uppercase; }
        .sw-title { font-family: 'Playfair Display', serif; font-weight: 800; color: #0b1120; font-size: clamp(1.5rem, 3vw, 2.2rem); line-height: 1.2; margin: 14px 0 20px; padding-right: 40px; }
        .sw-meta { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; margin-bottom: 20px; }
        .sw-meta div { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 10px 14px; min-width: 0; }
        .sw-meta small { display: block; font-size: .66rem; font-weight: 800; letter-spacing: 1.2px; text-transform: uppercase; color: #94a3b8; }
        .sw-meta strong { display: block; color: #0b1120; font-weight: 700; font-size: .96rem; overflow-wrap: anywhere; }
        .sw-stock { display: flex; flex-wrap: wrap; align-items: center; gap: 14px; margin-bottom: 20px; }
        .sw-stock .bk-meter { flex: 1 1 140px; margin: 0; height: 8px; }
        .sw-stock .num { font-weight: 800; color: #475569; font-size: .88rem; }
        .sw-body h4 { font-size: 1.02rem; font-weight: 800; color: #0b1120; margin: 0 0 8px; }
        .sw-syn { color: #475569; line-height: 1.8; text-align: justify; font-size: .98rem; margin: 0 0 18px; }
        .sw-tools { display: flex; align-items: center; gap: 8px; margin-top: auto; padding: 12px 0 4px; border-top: 1px solid #eef2f6; position: sticky; bottom: 0; background: #fff; }
        .sw-tools .grow { flex: 1; }
        .sw-tool { border: 1px solid #e2e8f0; background: #fff; color: #475569; height: 40px; min-width: 40px; padding: 0 14px; border-radius: 50px; display: inline-flex; align-items: center; justify-content: center; gap: 8px; font-weight: 700; font-size: .85rem; cursor: pointer; transition: background .3s ease, color .3s ease, border-color .3s ease; }
        .sw-tool:hover { background: var(--usn-maroon); color: var(--usn-gold); border-color: var(--usn-maroon); }
        .sw-tool:disabled { opacity: .35; pointer-events: none; }
        .sw-tool.round { padding: 0; width: 40px; }
        @media (max-width: 767.98px) {
            .swal2-popup.kswal { background: #fff !important; overflow-y: auto; }
            .sw-detail { grid-template-columns: 1fr; }
            .sw-side { padding: 28px 20px 22px; } .sw-cover { max-width: 140px; }
            .sw-body { padding: 22px 20px 6px; max-height: none; overflow: visible; }
            .kswal .swal2-actions { padding: 14px 20px 22px; }
        }

        /* Info (lonceng) */
        .sw-info { display: grid; gap: 10px; text-align: left; margin-top: 6px; }
        .sw-info div { display: flex; gap: 14px; align-items: flex-start; padding: 12px 14px; border-radius: 16px; background: #f8fafc; border: 1px solid #e8edf3; }
        .sw-info .ic { width: 38px; height: 38px; flex: 0 0 38px; border-radius: 12px; display: grid; place-items: center; background: linear-gradient(135deg, rgba(128,0,0,.08), rgba(255,215,0,.28)); color: var(--usn-maroon); }
        .sw-info b { display: block; color: #0b1120; font-size: .92rem; }
        .sw-info span { color: #64748b; font-size: .84rem; line-height: 1.5; }

        /* ============ BACK TO TOP ============ */
        #backTop { position: fixed; right: 24px; bottom: 24px; width: 54px; height: 54px; z-index: 1000; border: none; border-radius: 50%; background: rgba(255,255,255,.95); color: var(--usn-maroon); box-shadow: 0 8px 25px rgba(0,0,0,.12); cursor: pointer; display: flex; align-items: center; justify-content: center; opacity: 0; visibility: hidden; transform: scale(.7); transition: opacity .35s ease, visibility .35s ease, transform .35s var(--ease), background .3s ease, color .3s ease; }
        #backTop.show { opacity: 1; visibility: visible; transform: scale(1); }
        #backTop:hover { background: var(--usn-maroon); color: var(--usn-gold); }
        #backTop svg.ring { position: absolute; inset: 0; transform: rotate(-90deg); }
        #backTop svg.ring circle { fill: none; stroke-width: 3; }
        #backTop svg.ring .track { stroke: rgba(128,0,0,.12); }
        #backTop svg.ring .bar { stroke: var(--usn-maroon); stroke-linecap: round; stroke-dasharray: 144.5; stroke-dashoffset: 144.5; }
        #backTop:hover svg.ring .bar { stroke: var(--usn-gold); }

        /* ============ FOOTER ============ */
        .footer-premium { flex-shrink: 0; background: var(--usn-dark); color: #cbd5e1; border-top: 4px solid var(--usn-maroon); padding: 5rem 0 3rem 0; margin-top: auto; position: relative; width: 100%; z-index: 10; }
        .footer-title { color: #fff; font-weight: 800; font-size: 1.25rem; margin-bottom: 1.5rem; font-family: 'Playfair Display', serif; }
        .footer-link { color: #94a3b8; text-decoration: none; transition: all .3s ease; display: block; margin-bottom: .8rem; }
        .footer-link:hover { color: var(--usn-gold); padding-left: 6px; }
        .social-icon { width: 42px; height: 42px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; color: #fff; border: 1px solid rgba(255,255,255,.2); transition: all .3s ease; text-decoration: none; background: transparent; }
        .social-icon:hover { background: var(--usn-maroon); border-color: var(--usn-maroon); color: var(--usn-gold); box-shadow: 0 0 0 5px rgba(255,215,0,.12); }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            .js .rv { opacity: 1 !important; filter: none !important; transform: none !important; transition: none !important; }
            .text-shimmer, .navbar-custom::before, .search-wrap::before, .hero-badge i, .book-item.pop, .nav-icon.has-dot::after { animation: none !important; }
            .wipe-in #enterWipe { display: none; }
            #leaveWipe { transition-duration: .01s; }
            .fx-glow, #fxCanvas { display: none; }
        }
    </style>
</head>
<body class="antialiased">

    <div id="enterWipe"></div>
    <div id="leaveWipe" aria-hidden="true">
        <div class="lw-in">
            <img src="<?= base_url('assets/img/logo-usp.jpg'); ?>" alt="">
            <b id="lwText">MEMUAT</b>
            <div class="lw-bar"><i></i></div>
        </div>
    </div>
    <div class="scroll-progress-container"><div class="scroll-progress-bar" id="scrollIndicator"></div></div>
    <div id="particles-js"></div>
    <div class="fx-layer" aria-hidden="true">
        <i class="fx-orb o1" data-d="1"></i><i class="fx-orb o2" data-d="-1.4"></i><i class="fx-orb o3" data-d="1.8"></i>
        <i class="fx-glow" id="fxGlow"></i>
    </div>
    <canvas id="fxCanvas" aria-hidden="true"></canvas>

    <button id="backTop" type="button" aria-label="Kembali ke atas">
        <svg class="ring" width="54" height="54" viewBox="0 0 54 54"><circle class="track" cx="27" cy="27" r="23"/><circle class="bar" id="backTopBar" cx="27" cy="27" r="23"/></svg>
        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M12 19V5"/><path d="M5 12l7-7l7 7"/></svg>
    </button>

    <div class="page">
        <!-- ================= NAVBAR ================= -->
        <header id="main-navbar" class="navbar navbar-expand-lg navbar-custom">
            <div class="nav-inner">
                <a href="<?= base_url('/'); ?>" data-transition="MENUJU BERANDA" class="navbar-brand d-flex align-items-center gap-3 text-decoration-none">
                    <div class="brand-logo"><div class="brand-logo-in"><img src="<?= base_url('assets/img/logo-usp.jpg'); ?>" alt="Logo USN"></div></div>
                    <div>
                        <span class="font-serif fw-bolder d-block brand-title">KATALOG PUSTAKA</span>
                        <span class="d-block brand-sub">Akses <b>Tamu</b> (Guest)</span>
                    </div>
                </a>

                <button class="navbar-toggler border-0 shadow-none bg-light p-2 rounded-circle" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-menu" aria-label="Buka menu">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbar-menu">
                    <ul class="navbar-nav nav-dock">
                        <span class="nav-glider" id="navGlider"></span>
                        <li class="nav-item"><a class="nav-link" href="<?= $link_utama; ?>" target="_blank">Profil</a></li>
                        <?php foreach ($navMenus as $label => $menu): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#navbar-base" data-bs-toggle="dropdown" data-bs-display="static"><?= $label; ?></a>
                            <div class="dropdown-menu">
                                <div class="dd-head"><?= $menu['head']; ?></div>
                                <?php foreach ($menu['items'] as $it): ?>
                                <a class="dropdown-item" href="<?= $link_utama . $it[0]; ?>" target="_blank">
                                    <span class="di-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><use href="#icon-<?= $it[3]; ?>"/></svg></span>
                                    <span class="di-text"><strong><?= $it[1]; ?></strong><small><?= $it[2]; ?></small></span>
                                    <svg class="di-arrow" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><use href="#icon-arrow-right"/></svg>
                                </a>
                                <?php endforeach; ?>
                            </div>
                        </li>
                        <?php endforeach; ?>
                    </ul>

                    <div class="nav-actions">
                        <button type="button" class="nav-icon" id="btnNavSearch" aria-label="Cari buku" title="Cari buku ( / )"><svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" stroke-width="2.4" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" /><path d="M21 21l-6 -6" /></svg></button>
                        <button type="button" class="nav-icon has-dot" id="btnBell" aria-label="Informasi perpustakaan" title="Informasi"><svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><use href="#icon-bell"/></svg></button>
                        <a href="<?= base_url('/'); ?>" data-transition="KEMBALI KE BERANDA" class="nav-pill" title="Beranda Utama">
                            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M9 14l-4 -4l4 -4" /><path d="M5 10h11a4 4 0 1 1 0 8h-1" /></svg><span class="lbl">Beranda</span>
                        </a>
                        <a href="<?= base_url('login'); ?>" data-transition="MENUJU LOGIN" class="btn btn-maroon btn-login rounded-pill d-flex align-items-center">
                            <span class="bl-icon"><svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M14 8v-2a2 2 0 0 0 -2 -2h-7a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h7a2 2 0 0 0 2 -2v-2" /><path d="M20 12h-13l3 -3m0 6l-3 -3" /></svg></span>
                            Login Portal
                        </a>
                    </div>
                </div>
            </div>
            <span class="nav-progress" aria-hidden="true"><i id="navProg"></i></span>
        </header>

        <div class="page-wrapper">
            <div class="page-body m-0">

                <!-- ================= HERO + PENCARIAN ================= -->
                <div class="hero-section px-3" id="hero">
                    <div class="container-xl">
                        <span class="rv hero-badge" style="--rv-d:0ms;"><i></i><span>Katalog Digital<?php if ($totalBuku > 0): ?> &middot; <b class="cu" data-n="<?= $totalBuku; ?>"><?= $totalBuku; ?></b> Koleksi<?php endif; ?></span></span>
                        <h1 class="rv font-serif fw-bold text-dark mb-3 hero-title" style="--rv-d:120ms;">Eksplorasi <span class="text-shimmer">Dunia Literasi</span></h1>
                        <p class="rv fs-3 text-secondary mb-5 mx-auto hero-sub" style="--rv-d:240ms;">Telusuri ribuan koleksi buku, referensi akademik, dan jurnal dari <?= esc($universitas); ?>.</p>

                        <div class="rv" style="--rv-d:360ms;">
                            <div class="search-wrap">
                                <svg xmlns="http://www.w3.org/2000/svg" class="text-maroon flex-shrink-0" width="26" height="26" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" /><path d="M21 21l-6 -6" /></svg>
                                <input type="text" id="liveSearchInput" value="<?= esc($keyword ?? ''); ?>" class="search-input" placeholder="Ketik judul, pengarang, kategori, atau ISBN..." autocomplete="off" aria-label="Cari buku">
                                <button type="button" class="s-clear" id="searchClear" aria-label="Hapus pencarian"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6l-12 12"/><path d="M6 6l12 12"/></svg></button>
                                <kbd class="s-kbd" title="Tekan / untuk mencari">/</kbd>
                                <button type="button" class="btn btn-maroon px-5 py-2 rounded-pill fs-4" id="btnCari">Cari</button>
                            </div>
                        </div>

                        <?php if (!empty($kategori)): ?>
                        <div id="category-filters">
                            <span class="rv" style="--rv-d:480ms;"><button type="button" class="btn-category active" data-filter="all">Semua Koleksi <span class="cnt">0</span></button></span>
                            <?php foreach ($kategori as $ki => $kat): ?>
                            <span class="rv" style="--rv-d:<?= 540 + min($ki, 8) * 60; ?>ms;"><button type="button" class="btn-category" data-filter="<?= esc(strtolower($kat['nama_kategori']), 'attr'); ?>"><?= esc($kat['nama_kategori']); ?> <span class="cnt">0</span></button></span>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- ================= PITA BERJALAN ================= -->
                <div class="marquee rv" id="marquee" aria-hidden="true">
                    <div class="mq-track" id="mqTrack">
                        <div class="mq-set"><?php foreach ($marquee as $m): ?><span><?= esc($m); ?></span><i>&#10022;</i><?php endforeach; ?></div>
                    </div>
                </div>

                <!-- ================= DAFTAR BUKU ================= -->
                <div class="container-xl" id="katalog-section">
                    <div class="wm" data-wm="1" aria-hidden="true">KOLEKSI</div>

                    <div class="k-toolbar rv">
                        <div class="k-count"><span class="dot"></span><span>Menampilkan <b id="cntShown"><?= $totalBuku; ?></b> dari <b id="cntTotal"><?= $totalBuku; ?></b> koleksi</span></div>
                        <div class="k-tools">
                            <label class="k-switch"><input type="checkbox" id="onlyAvail"><span class="trk"></span><span>Hanya tersedia</span></label>
                            <select id="sortSel" class="k-select" aria-label="Urutkan">
                                <option value="default">Urutan Bawaan</option>
                                <option value="az">Judul A &ndash; Z</option>
                                <option value="za">Judul Z &ndash; A</option>
                                <option value="stok">Stok Terbanyak</option>
                            </select>
                            <div class="k-view" role="group" aria-label="Mode tampilan">
                                <button type="button" data-view="grid" class="active" aria-label="Tampilan grid"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h6v6h-6z"/><path d="M14 4h6v6h-6z"/><path d="M4 14h6v6h-6z"/><path d="M14 14h6v6h-6z"/></svg></button>
                                <button type="button" data-view="list" aria-label="Tampilan daftar"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M9 6h11"/><path d="M9 12h11"/><path d="M9 18h11"/><path d="M5 6v.01"/><path d="M5 12v.01"/><path d="M5 18v.01"/></svg></button>
                            </div>
                            <button type="button" class="k-share" id="btnShare" aria-label="Salin tautan hasil pencarian" title="Salin tautan hasil pencarian"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M6 12m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0"/><path d="M18 6m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0"/><path d="M18 18m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0"/><path d="M8.7 10.7l6.6 -3.4"/><path d="M8.7 13.3l6.6 3.4"/></svg></button>
                        </div>
                    </div>

                    <div class="row g-4 justify-content-center" id="book-grid">

                        <!-- Empty State: ditampilkan oleh JavaScript jika hasil kosong -->
                        <div class="col-12 text-center py-5" id="empty-state" style="display: none;">
                            <div class="empty-state">
                                <svg xmlns="http://www.w3.org/2000/svg" class="static-icon" width="120" height="120" viewBox="0 0 24 24" stroke-width="1.2" stroke="currentColor" fill="none"><path d="M19 4v16h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h12z" /><path d="M19 16h-12a2 2 0 0 0 -2 2" /><path d="M9 8h6" /></svg>
                                <?php if ($totalBuku === 0): ?>
                                <h2 class="font-serif fw-bold text-dark mb-3" style="font-size: 2.4rem;">Koleksi Belum Tersedia</h2>
                                <p class="text-secondary fs-3 mb-0 mx-auto" style="max-width: 550px; line-height: 1.7;">Belum ada data buku yang dimuat. Silakan kembali lagi nanti atau hubungi petugas perpustakaan.</p>
                                <?php else: ?>
                                <h2 class="font-serif fw-bold text-dark mb-3" style="font-size: 2.4rem;">Pustaka Tidak Ditemukan</h2>
                                <p class="text-secondary fs-3 mb-4 mx-auto" style="max-width: 550px; line-height: 1.7;">Maaf, referensi dengan kata kunci atau filter tersebut tidak tersedia di dalam basis data.</p>
                                <button type="button" class="btn btn-maroon rounded-pill px-5 py-3" id="btnReset">Atur Ulang Pencarian</button>
                                <?php endif; ?>
                            </div>
                        </div>

                        <?php foreach ($buku as $index => $b):
                            $judul    = (string)($b['judul'] ?? '');
                            $penulis  = (string)($b['nama_penulis'] ?? 'Tim Penyusun');
                            $penerbit = (string)($b['nama_penerbit'] ?? 'USN Papua');
                            $tahun    = (string)($b['tahun_terbit'] ?? '-');
                            $katNama  = (string)($b['nama_kategori'] ?? 'Umum');
                            $isbn     = (string)($b['isbn'] ?? '');
                            $sin      = trim(preg_replace('/\s+/', ' ', (string)($b['sinopsis'] ?? '')));
                            if ($sin === '') { $sin = 'Sinopsis tidak tersedia.'; }
                            $sinPendek = mb_strimwidth($sin, 0, 150, '...');
                            $tersedia = (int)($b['stok_tersedia'] ?? 0);
                            $total    = max((int)($b['stok_total'] ?? 0), $tersedia);
                            $pct      = $total > 0 ? round($tersedia / $total * 100) : 0;
                            $cover    = !empty($b['cover_image']) ? base_url('assets/img/buku/' . $b['cover_image']) : '';
                            $grad     = $gradients[abs(crc32($judul)) % count($gradients)];
                            $bg       = 'linear-gradient(145deg,' . $grad[0] . ',' . $grad[1] . ')';
                        ?>
                        <div class="col-6 col-md-4 col-lg-3 book-item rv" data-rv="zoom" style="--rv-d:<?= ($index % 4) * 70; ?>ms;"
                             data-idx="<?= $index; ?>"
                             data-title="<?= esc(strtolower($judul), 'attr'); ?>"
                             data-author="<?= esc(strtolower($penulis), 'attr'); ?>"
                             data-category="<?= esc(strtolower($katNama), 'attr'); ?>"
                             data-isbn="<?= esc(strtolower($isbn), 'attr'); ?>"
                             data-stock="<?= $tersedia; ?>">
                            <article class="glass-card hover-card book-card" tabindex="0" role="button" aria-label="Lihat detail <?= esc($judul, 'attr'); ?>"
                                     data-judul="<?= esc($judul, 'attr'); ?>"
                                     data-penulis="<?= esc($penulis, 'attr'); ?>"
                                     data-penerbit="<?= esc($penerbit, 'attr'); ?>"
                                     data-tahun="<?= esc($tahun, 'attr'); ?>"
                                     data-kategori="<?= esc($katNama, 'attr'); ?>"
                                     data-isbn-show="<?= esc($isbn !== '' ? $isbn : '-', 'attr'); ?>"
                                     data-sinopsis="<?= esc($sin, 'attr'); ?>"
                                     data-tersedia="<?= $tersedia; ?>"
                                     data-total="<?= $total; ?>"
                                     data-cover="<?= esc($cover, 'attr'); ?>"
                                     data-bg="<?= esc($bg, 'attr'); ?>">

                                <div class="bk-cover">
                                    <span class="bk-badge"><?= esc($katNama); ?></span>
                                    <div class="bk-ph" style="background: <?= $bg; ?>;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M3 19a9 9 0 0 1 9 0a9 9 0 0 1 9 0" /><path d="M3 6a9 9 0 0 1 9 0a9 9 0 0 1 9 0" /><path d="M3 6l0 13" /><path d="M12 6l0 13" /><path d="M21 6l0 13" /></svg>
                                        <span><?= esc($judul); ?></span>
                                    </div>
                                    <?php if ($cover !== ''): ?>
                                    <img src="<?= esc($cover, 'attr'); ?>" alt="Sampul <?= esc($judul, 'attr'); ?>" class="bk-img" loading="lazy" onload="this.classList.add('ld')" onerror="this.remove()">
                                    <?php endif; ?>
                                    <div class="bk-view">Lihat Detail <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><use href="#icon-arrow-right"/></svg></div>
                                </div>

                                <div class="bk-info">
                                    <h3 class="bk-title" title="<?= esc($judul, 'attr'); ?>" data-orig="<?= esc($judul, 'attr'); ?>"><?= esc($judul); ?></h3>
                                    <div class="bk-author" data-orig="<?= esc($penulis, 'attr'); ?>">Oleh: <?= esc($penulis); ?></div>
                                    <p class="bk-syn"><?= esc($sinPendek); ?></p>
                                    <div class="bk-foot">
                                        <?php if ($tersedia > 0): ?>
                                            <span class="bk-pill ok"><i></i>Tersedia <?= $tersedia; ?></span>
                                            <div class="bk-meter"><i style="--w: <?= $pct; ?>%"></i></div>
                                        <?php else: ?>
                                            <span class="bk-pill no"><i></i>Dipinjam</span>
                                            <div class="bk-meter no"><i style="--w: 100%"></i></div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </article>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- FOOTER -->
            <footer class="footer-premium">
                <div class="container-xl">
                    <div class="row g-5">
                        <div class="col-lg-5 col-md-12 rv" style="--rv-d:0ms;">
                            <div class="d-flex align-items-center gap-3 mb-4">
                                <div style="background: white; padding: 4px; border-radius: 50%;">
                                    <img src="<?= base_url('assets/img/logo-usp.jpg'); ?>" alt="Logo USN" style="height: 55px; border-radius: 50%;">
                                </div>
                                <span class="fs-2 font-serif fw-bold text-white"><?= esc($universitas); ?></span>
                            </div>

                            <div class="d-flex gap-3 mb-4">
                                <a href="https://www.facebook.com/sepnop.official" target="_blank" class="social-icon" title="Facebook"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path d="M7 10v4h3v7h4v-7h3l1 -4h-4v-2a1 1 0 0 1 1 -1h3v-4h-3a5 5 0 0 0 -5 5v2h-3" /></svg></a>
                                <a href="https://www.instagram.com/usn.papua/" target="_blank" class="social-icon" title="Instagram"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path d="M4 4m0 4a4 4 0 0 1 4 -4h8a4 4 0 0 1 4 4v8a4 4 0 0 1 -4 4h-8a4 4 0 0 1 -4 -4z" /><path d="M12 12m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" /><path d="M16.5 7.5l0 .01" /></svg></a>
                                <a href="https://www.youtube.com/@usnpapua" target="_blank" class="social-icon" title="YouTube"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path d="M2 8a4 4 0 0 1 4 -4h12a4 4 0 0 1 4 4v8a4 4 0 0 1 -4 4h-12a4 4 0 0 1 -4 -4v-8z" /><path d="M10 9l5 3l-5 3z" /></svg></a>
                            </div>

                            <div class="d-flex align-items-start gap-2 mb-2 text-light">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon text-warning flex-shrink-0" width="22" height="22" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path d="M9 11a3 3 0 1 0 6 0a3 3 0 0 0 -6 0" /><path d="M17.657 16.657l-4.243 4.243a2 2 0 0 1 -2.827 0l-4.244 -4.243a8 8 0 1 1 11.314 0z" /></svg>
                                <span><?= esc($alamat ?? 'Jl. Ardipura II, Polimak, Jayapura, Papua'); ?></span>
                            </div>
                            <div class="d-flex align-items-center gap-2 mb-2 text-light">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon text-warning flex-shrink-0" width="22" height="22" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4a2 2 0 0 1 -2 2a16 16 0 0 1 -15 -15a2 2 0 0 1 2 -2" /></svg>
                                <span><?= esc($kontak ?? '+628218894453'); ?></span>
                            </div>
                            <div class="d-flex align-items-center gap-2 mb-4 text-light">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon text-white flex-shrink-0" width="22" height="22" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v9a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2z" /><path d="M3 7l9 6l9 -6" /></svg>
                                <span><?= esc($email ?? 'center@usn-papua.ac.id'); ?></span>
                            </div>
                        </div>

                        <div class="col-lg-3 col-6 mb-5 rv" style="--rv-d:150ms;">
                            <h4 class="footer-title">Akses Sistem</h4>
                            <ul class="list-unstyled">
                                <li><a href="<?= base_url('/'); ?>" data-transition="MENUJU BERANDA" class="footer-link">Beranda Utama</a></li>
                                <li><a href="<?= base_url('login'); ?>" data-transition="MENUJU LOGIN" class="footer-link">Login Mahasiswa</a></li>
                                <li><a href="<?= base_url('login'); ?>" data-transition="MENUJU LOGIN" class="footer-link">Login Dosen & Staff</a></li>
                            </ul>
                        </div>

                        <div class="col-lg-4 col-6 mb-5 text-lg-end rv" style="--rv-d:300ms;">
                            <h4 class="footer-title">Tautan Legal</h4>
                            <ul class="list-unstyled">
                                <li><a href="https://pddikti.kemdiktisaintek.go.id/" target="_blank" class="footer-link" style="display:inline-block">PDDIKTI Pusat</a></li><br>
                                <li><a href="https://sinta.kemdikbud.go.id/" target="_blank" class="footer-link" style="display:inline-block">Jurnal SINTA</a></li><br>
                                <li><a href="https://www.banpt.or.id/" target="_blank" class="footer-link" style="display:inline-block">Akreditasi BAN-PT</a></li>
                            </ul>

                            <div class="mt-4 pt-3 border-top border-secondary border-opacity-25">
                                <p class="small mb-1 text-light">&copy; <?= date('Y'); ?> <?= esc($universitas); ?>. Hak Cipta Dilindungi.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <svg style="display: none;">
        <symbol id="icon-arrow-right" viewBox="0 0 24 24"><path d="M5 12l14 0" /><path d="M13 18l6 -6" /><path d="M13 6l6 6" /></symbol>
        <symbol id="icon-calendar" viewBox="0 0 24 24"><path d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12z" /><path d="M16 3v4" /><path d="M8 3v4" /><path d="M4 11h16" /></symbol>
        <symbol id="icon-users" viewBox="0 0 24 24"><path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" /><path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" /><path d="M16 3.13a4 4 0 0 1 0 7.75" /><path d="M21 21v-2a4 4 0 0 0 -3 -3.85" /></symbol>
        <symbol id="icon-news" viewBox="0 0 24 24"><path d="M16 6h3a1 1 0 0 1 1 1v11a2 2 0 0 1 -4 0v-13a1 1 0 0 0 -1 -1h-10a1 1 0 0 0 -1 1v12a3 3 0 0 0 3 3h11" /><path d="M8 8l4 0" /><path d="M8 12l4 0" /><path d="M8 16l4 0" /></symbol>
        <symbol id="icon-flag" viewBox="0 0 24 24"><path d="M5 5a5 5 0 0 1 7 0a5 5 0 0 0 7 0v9a5 5 0 0 1 -7 0a5 5 0 0 0 -7 0v-9z" /><path d="M5 21v-7" /></symbol>
        <symbol id="icon-photo" viewBox="0 0 24 24"><path d="M15 8h.01" /><path d="M3 6a3 3 0 0 1 3 -3h12a3 3 0 0 1 3 3v12a3 3 0 0 1 -3 3h-12a3 3 0 0 1 -3 -3v-12z" /><path d="M3 16l5 -5c.928 -.893 2.072 -.893 3 0l5 5" /><path d="M14 14l1 -1c.928 -.893 2.072 -.893 3 0l3 3" /></symbol>
        <symbol id="icon-bell" viewBox="0 0 24 24"><path d="M10 5a2 2 0 1 1 4 0a7 7 0 0 1 4 6v3a4 4 0 0 0 2 3h-16a4 4 0 0 0 2 -3v-3a7 7 0 0 1 4 -6" /><path d="M9 17v1a3 3 0 0 0 6 0v-1" /></symbol>
    </svg>

    <script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta19/dist/js/tabler.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.3/dist/sweetalert2.all.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>

    <script>
        /* ===================== WALLPAPER PARTIKEL (TIDAK DIUBAH) ===================== */
        particlesJS("particles-js", {
            "particles": { "number": { "value": 35, "density": { "enable": true, "value_area": 1000 } }, "color": { "value": "#800000" }, "shape": { "type": "circle" }, "opacity": { "value": 0.08, "random": false }, "size": { "value": 5, "random": true }, "line_linked": { "enable": true, "distance": 250, "color": "#FFD700", "opacity": 0.15, "width": 1.5 }, "move": { "enable": true, "speed": 1.2, "direction": "none" } },
            "interactivity": { "detect_on": "window", "events": { "onhover": { "enable": false } } }
        });

        (function () {
            const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const fine = window.matchMedia('(pointer: fine)').matches;
            const $ = (s, r) => (r || document).querySelector(s);
            const $$ = (s, r) => Array.from((r || document).querySelectorAll(s));
            const hasSwal = typeof Swal !== 'undefined';
            const ATURAN = <?= $aturanJson; ?>;
            const LOGIN_URL = <?= json_encode(base_url('login')); ?>;
            const store = {
                get(k, s) { try { return (s ? sessionStorage : localStorage).getItem(k); } catch (e) { return null; } },
                set(k, v, s) { try { (s ? sessionStorage : localStorage).setItem(k, v); } catch (e) {} }
            };
            const escH = s => String(s == null ? '' : s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

            /* ===================== NOTIFIKASI (SweetAlert2) ===================== */
            const Toast = hasSwal ? Swal.mixin({
                toast: true, position: 'top-end', showConfirmButton: false, timer: 3400, timerProgressBar: true,
                customClass: { popup: 'k-toast', container: 'k-toast-wrap' },
                showClass: { popup: 'k-toast-in' }, hideClass: { popup: 'k-toast-out' },
                didOpen: t => { t.addEventListener('mouseenter', Swal.stopTimer); t.addEventListener('mouseleave', Swal.resumeTimer); }
            }) : null;
            function toast(icon, title) { if (Toast) Toast.fire({ icon: icon, title: title }); }

            /* ===================== TRANSISI HALAMAN ===================== */
            const wipe = $('#enterWipe'), leave = $('#leaveWipe');
            if (wipe && document.documentElement.classList.contains('wipe-in')) {
                requestAnimationFrame(() => requestAnimationFrame(() => wipe.classList.add('open')));
                setTimeout(() => { wipe.style.display = 'none'; }, 2500);
            }
            function leaveTo(url, label, x, y) {
                if (reduce || !leave) { window.location.href = url; return; }
                leave.style.setProperty('--cx', (x == null ? window.innerWidth / 2 : x) + 'px');
                leave.style.setProperty('--cy', (y == null ? window.innerHeight / 2 : y) + 'px');
                $('#lwText').textContent = label || 'MEMUAT';
                leave.classList.add('go');
                setTimeout(() => { window.location.href = url; }, 880);
            }
            window.addEventListener('pageshow', e => { if (e.persisted && leave) leave.classList.remove('go'); });
            document.addEventListener('click', e => {
                const a = e.target.closest && e.target.closest('a[data-transition]');
                if (!a || e.defaultPrevented || e.metaKey || e.ctrlKey || e.shiftKey || e.button !== 0 || a.target === '_blank') return;
                e.preventDefault();
                leaveTo(a.href, a.dataset.transition, e.clientX, e.clientY);
            });

            /* ===================== ANIMASI SCROLL: REVEAL SADAR-ARAH ===================== */
            $$('.rv').forEach(el => { el.dataset.from = 'bottom'; });
            const revealIO = new IntersectionObserver(entries => {
                entries.forEach(en => {
                    const el = en.target;
                    if (en.isIntersecting) el.classList.add('in');
                    else { el.dataset.from = en.boundingClientRect.top < 0 ? 'top' : 'bottom'; el.classList.remove('in'); }
                });
            }, { threshold: 0.1, rootMargin: '0px 0px -5% 0px' });
            $$('.rv').forEach(el => revealIO.observe(el));
            $$('.bk-img').forEach(img => { if (img.complete && img.naturalWidth > 0) img.classList.add('ld'); });

            /* ---------- Hitung naik angka ---------- */
            function countUp(el, to, dur) {
                if (reduce) { el.textContent = to; return; }
                const t0 = performance.now(); dur = dur || 1300;
                (function tick(t) {
                    const p = Math.min((t - t0) / dur, 1), e = 1 - Math.pow(1 - p, 4);
                    el.textContent = Math.round(to * e);
                    if (p < 1) requestAnimationFrame(tick);
                })(t0);
            }
            $$('.cu').forEach(el => { const n = +el.dataset.n || 0; el.textContent = '0'; setTimeout(() => countUp(el, n, 1500), 500); });

            /* ---------- Scroll terpadu ---------- */
            const bar = $('#scrollIndicator'), navProg = $('#navProg'), nav = $('#main-navbar'), menuEl = $('#navbar-menu');
            const backTop = $('#backTop'), backBar = $('#backTopBar'), wms = $$('.wm'), hero = $('#hero');
            const CIRC = 144.5;
            let lastY = window.scrollY, ticking = false, scrollVel = 0;
            function update() {
                const y = window.scrollY, vh = window.innerHeight;
                const max = Math.max(document.documentElement.scrollHeight - vh, 1);
                const prog = Math.min(y / max, 1);
                bar.style.width = (prog * 100) + '%';
                navProg.style.transform = 'scaleX(' + prog + ')';
                backBar.style.strokeDashoffset = CIRC * (1 - prog);
                backTop.classList.toggle('show', y > 500);
                nav.classList.toggle('navbar-scrolled', y > 50);
                const menuOpen = menuEl && menuEl.classList.contains('show');
                const ddOpen = !!$('.dropdown-menu.show');
                if (y > lastY + 6 && y > 220 && !menuOpen && !ddOpen) nav.classList.add('nav-hidden');
                else if (y < lastY - 6 || y < 120 || menuOpen) nav.classList.remove('nav-hidden');
                if (!reduce) {
                    if (hero) { const p = Math.min(y / (vh * 0.8), 1); hero.style.opacity = String(1 - p * 0.8); hero.style.transform = 'scale(' + (1 - p * 0.05) + ')'; }
                    wms.forEach(w => {
                        const r = w.parentElement.getBoundingClientRect();
                        const p = Math.min(Math.max((vh - r.top) / (vh + r.height), 0), 1);
                        w.style.setProperty('--wx', ((p - 0.5) * -260 * (parseInt(w.dataset.wm, 10) || 1)) + 'px');
                    });
                }
                scrollVel += (y - lastY);
                lastY = y; ticking = false;
            }
            window.addEventListener('scroll', () => { if (!ticking) { ticking = true; requestAnimationFrame(update); } }, { passive: true });
            window.addEventListener('resize', update);
            window.addEventListener('load', update);
            update();
            backTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' }));

            /* ---------- Glider menu navbar ---------- */
            const dock = $('#navbar-menu .nav-dock'), glider = $('#navGlider');
            if (dock && glider) {
                const moveTo = li => {
                    if (window.innerWidth < 992) return;
                    const first = glider.style.opacity !== '1';
                    if (first) glider.style.transition = 'opacity .3s ease';
                    glider.style.width = li.offsetWidth + 'px';
                    glider.style.transform = 'translateX(' + li.offsetLeft + 'px)';
                    glider.style.opacity = '1';
                    if (first) { void glider.offsetWidth; glider.style.transition = ''; }
                };
                $$('.nav-item', dock).forEach(li => li.addEventListener('mouseenter', () => moveTo(li)));
                dock.addEventListener('mouseleave', () => { glider.style.opacity = '0'; });
            }

            /* ---------- Sorot cahaya kursor pada kartu ---------- */
            document.addEventListener('pointermove', e => {
                const c = e.target.closest && e.target.closest('.hover-card');
                if (!c) return;
                const r = c.getBoundingClientRect();
                c.style.setProperty('--mx', (e.clientX - r.left) + 'px');
                c.style.setProperty('--my', (e.clientY - r.top) + 'px');
            }, { passive: true });

            /* ===================== PITA BERJALAN: kecepatan & arah ikut scroll ===================== */
            (function marquee() {
                const track = $('#mqTrack'); if (!track) return;
                const first = track.firstElementChild; if (!first) return;
                const base = first.cloneNode(true);
                let unit = 0, x = 0, dir = 1, vel = 0, running = false, visible = true;
                function build() {
                    track.innerHTML = ''; track.appendChild(base.cloneNode(true));
                    unit = track.firstElementChild.getBoundingClientRect().width || 1;
                    const need = Math.ceil((window.innerWidth * 2) / unit) + 1;
                    for (let i = 0; i < need; i++) track.appendChild(base.cloneNode(true));
                }
                function frame() {
                    const v = scrollVel; scrollVel = 0;
                    vel += (v - vel) * 0.12;
                    if (Math.abs(vel) > 0.4) dir = vel > 0 ? 1 : -1;
                    x += dir * (0.7 + Math.min(Math.abs(vel) * 0.6, 22));
                    x = ((x % unit) + unit) % unit;
                    const skew = Math.max(-10, Math.min(10, -vel * 0.35));
                    track.style.transform = 'translate3d(' + (-x) + 'px,0,0) skewX(' + skew + 'deg)';
                    if (visible && !reduce) requestAnimationFrame(frame); else running = false;
                }
                function start() { if (!running && !reduce) { running = true; requestAnimationFrame(frame); } }
                window.addEventListener('load', () => { build(); start(); });
                window.addEventListener('resize', () => { build(); });
                new IntersectionObserver(es => { visible = es[0].isIntersecting; if (visible) start(); }).observe($('#marquee'));
                build();
            })();

            /* ===================== EFEK LATAR: orb parallax + sorot kursor ===================== */
            (function bg() {
                const glow = $('#fxGlow'), orbs = $$('.fx-orb');
                let tx = window.innerWidth / 2, ty = window.innerHeight / 2, gx = tx, gy = ty, px = .5, py = .5, cx = .5, cy = .5, running = false;
                function frame() {
                    gx += (tx - gx) * .14; gy += (ty - gy) * .14; cx += (px - cx) * .05; cy += (py - cy) * .05;
                    if (glow) glow.style.transform = 'translate3d(' + (gx - 280) + 'px,' + (gy - 280) + 'px,0)';
                    const sy = window.scrollY;
                    orbs.forEach(o => { const d = +o.dataset.d || 1; o.style.transform = 'translate3d(' + ((cx - .5) * d * 90) + 'px,' + (((cy - .5) * d * 90) - sy * d * .06) + 'px,0)'; });
                    const moving = Math.abs(tx - gx) > .5 || Math.abs(ty - gy) > .5 || Math.abs(px - cx) > .002 || Math.abs(py - cy) > .002;
                    if (moving) requestAnimationFrame(frame); else running = false;
                }
                function kick() { if (!running && !reduce) { running = true; requestAnimationFrame(frame); } }
                if (fine) window.addEventListener('pointermove', e => { tx = e.clientX; ty = e.clientY; px = e.clientX / window.innerWidth; py = e.clientY / window.innerHeight; if (glow) glow.classList.add('on'); kick(); }, { passive: true });
                window.addEventListener('scroll', kick, { passive: true });
                kick();
            })();

            /* ===================== EFEK LATAR: percikan kursor & ledakan klik ===================== */
            (function sparks() {
                const canvas = $('#fxCanvas'); if (!canvas || reduce) return;
                const ctx = canvas.getContext('2d'), dpr = Math.min(window.devicePixelRatio || 1, 2);
                let w = 0, h = 0, running = false; const ps = [];
                function size() { w = window.innerWidth; h = window.innerHeight; canvas.width = w * dpr; canvas.height = h * dpr; ctx.setTransform(dpr, 0, 0, dpr, 0, 0); }
                size(); window.addEventListener('resize', size);
                function spawn(x, y, n, spread, speed) {
                    for (let i = 0; i < n; i++) {
                        const a = Math.random() * 6.283, s = (Math.random() * .6 + .4) * speed;
                        ps.push({ x: x, y: y, vx: Math.cos(a) * s * spread, vy: Math.sin(a) * s * spread - .2, life: 1, decay: .012 + Math.random() * .018, r: 1.5 + Math.random() * 2.5, c: Math.random() < .65 ? '255,215,0' : '128,0,0' });
                    }
                    if (!running) { running = true; requestAnimationFrame(loop); }
                }
                function loop() {
                    ctx.clearRect(0, 0, w, h);
                    for (let i = ps.length - 1; i >= 0; i--) {
                        const p = ps[i]; p.x += p.vx; p.y += p.vy; p.vx *= .97; p.vy *= .97; p.life -= p.decay;
                        if (p.life <= 0) { ps.splice(i, 1); continue; }
                        ctx.beginPath(); ctx.arc(p.x, p.y, p.r * p.life, 0, 6.283);
                        ctx.fillStyle = 'rgba(' + p.c + ',' + (p.life * .9) + ')'; ctx.shadowColor = 'rgba(' + p.c + ',.8)'; ctx.shadowBlur = 8; ctx.fill();
                    }
                    if (ps.length) requestAnimationFrame(loop); else { running = false; ctx.clearRect(0, 0, w, h); }
                }
                let lx = 0, ly = 0;
                if (fine) window.addEventListener('pointermove', e => { if (Math.hypot(e.clientX - lx, e.clientY - ly) > 28) { lx = e.clientX; ly = e.clientY; spawn(lx, ly, 1, .5, 1.1); } }, { passive: true });
                window.addEventListener('pointerdown', e => spawn(e.clientX, e.clientY, 16, 1, 4));
            })();

            /* ===================== LIVE SEARCH, FILTER, URUTAN, TAMPILAN ===================== */
            const grid = $('#book-grid'), emptyState = $('#empty-state');
            const searchInput = $('#liveSearchInput'), clearBtn = $('#searchClear');
            const catBtns = $$('.btn-category');
            const onlyAvail = $('#onlyAvail'), sortSel = $('#sortSel');
            const cntShown = $('#cntShown'), cntTotal = $('#cntTotal');
            const catalog = $('#katalog-section');
            const scrollToCatalog = () => catalog.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'start' });

            const items = $$('.book-item').map(el => ({
                el: el, idx: +el.dataset.idx,
                title: el.dataset.title || '', author: el.dataset.author || '', cat: el.dataset.category || '', isbn: el.dataset.isbn || '',
                stock: +el.dataset.stock || 0,
                titleEl: $('.bk-title', el), authorEl: $('.bk-author', el), on: true
            }));
            cntTotal.textContent = items.length;
            catBtns.forEach(b => {
                const f = b.dataset.filter, n = f === 'all' ? items.length : items.filter(i => i.cat === f).length;
                const c = $('.cnt', b); if (c) { c.textContent = '0'; setTimeout(() => countUp(c, n, 1100), 700); }
            });

            function highlight(el, orig, q, prefix) {
                el.textContent = '';
                if (prefix) el.appendChild(document.createTextNode(prefix));
                const at = q ? orig.toLowerCase().indexOf(q) : -1;
                if (at < 0) { el.appendChild(document.createTextNode(orig)); return; }
                el.appendChild(document.createTextNode(orig.slice(0, at)));
                const m = document.createElement('mark'); m.className = 'hl'; m.textContent = orig.slice(at, at + q.length);
                el.appendChild(m);
                el.appendChild(document.createTextNode(orig.slice(at + q.length)));
            }

            let curCat = 'all', zeroTimer;
            function pop(el, i) {
                if (reduce) return;
                el.classList.remove('pop'); void el.offsetWidth;
                el.style.animationDelay = Math.min(i * 35, 420) + 'ms';
                el.classList.add('pop');
            }
            function catLabel() { const b = catBtns.find(x => x.dataset.filter === curCat); return curCat === 'all' || !b ? '' : b.firstChild.textContent.trim(); }

            function applyFilter(reanimate, announce) {
                const q = searchInput.value.trim().toLowerCase();
                clearBtn.classList.toggle('show', q !== '');
                let shown = 0;
                items.forEach(it => {
                    const okQ = q === '' || it.title.includes(q) || it.author.includes(q) || it.isbn.includes(q) || it.cat.includes(q);
                    const okC = curCat === 'all' || it.cat === curCat;
                    const okS = !onlyAvail.checked || it.stock > 0;
                    const ok = okQ && okC && okS, wasOn = it.on;
                    it.on = ok;
                    it.el.classList.toggle('is-off', !ok);
                    if (ok) {
                        if (!wasOn || reanimate) pop(it.el, shown);
                        highlight(it.titleEl, it.titleEl.dataset.orig, q);
                        highlight(it.authorEl, it.authorEl.dataset.orig, q, 'Oleh: ');
                        shown++;
                    }
                });
                cntShown.textContent = shown;
                emptyState.style.display = shown === 0 ? 'block' : 'none';
                try {
                    const u = new URL(location.href);
                    if (q) u.searchParams.set('q', searchInput.value.trim()); else u.searchParams.delete('q');
                    if (curCat !== 'all') u.searchParams.set('kat', curCat); else u.searchParams.delete('kat');
                    history.replaceState(null, '', u);
                } catch (e) {}
                clearTimeout(zeroTimer);
                if (announce && items.length) {
                    const lbl = catLabel();
                    if (shown > 0) toast('success', shown + ' buku ditemukan' + (lbl ? ' di ' + lbl : ''));
                    else toast('warning', 'Tidak ada buku yang cocok');
                } else if (shown === 0 && items.length && q) {
                    zeroTimer = setTimeout(() => toast('warning', 'Tidak ada hasil untuk "' + searchInput.value.trim() + '"'), 900);
                }
            }
            function applySort() {
                const mode = sortSel.value, arr = items.slice();
                if (mode === 'az') arr.sort((a, b) => a.title.localeCompare(b.title, 'id'));
                else if (mode === 'za') arr.sort((a, b) => b.title.localeCompare(a.title, 'id'));
                else if (mode === 'stok') arr.sort((a, b) => b.stock - a.stock || a.idx - b.idx);
                else arr.sort((a, b) => a.idx - b.idx);
                const frag = document.createDocumentFragment();
                arr.forEach(it => frag.appendChild(it.el));
                grid.appendChild(frag);
            }
            function setView(v) {
                grid.classList.toggle('list-view', v === 'list');
                $$('.k-view button').forEach(b => b.classList.toggle('active', b.dataset.view === v));
                store.set('katalogView', v);
            }
            function selectCat(f) {
                const btn = catBtns.find(b => b.dataset.filter === f) || catBtns[0]; if (!btn) return;
                catBtns.forEach(b => b.classList.remove('active')); btn.classList.add('active'); curCat = btn.dataset.filter;
            }

            let timer;
            searchInput.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(() => applyFilter(false, false), 120); });
            clearBtn.addEventListener('click', () => { searchInput.value = ''; applyFilter(false, false); searchInput.focus(); });
            $('#btnCari').addEventListener('click', () => { applyFilter(false, true); scrollToCatalog(); });
            searchInput.addEventListener('keydown', e => {
                if (e.key === 'Enter') { applyFilter(false, true); scrollToCatalog(); }
                if (e.key === 'Escape') { searchInput.value = ''; applyFilter(false, false); searchInput.blur(); }
            });
            catBtns.forEach(btn => btn.addEventListener('click', e => { e.preventDefault(); selectCat(btn.dataset.filter); applyFilter(true, true); scrollToCatalog(); }));
            onlyAvail.addEventListener('change', () => { applyFilter(true, true); });
            sortSel.addEventListener('change', () => { applySort(); applyFilter(true, false); toast('info', 'Diurutkan: ' + sortSel.options[sortSel.selectedIndex].text); });
            $$('.k-view button').forEach(b => b.addEventListener('click', () => setView(b.dataset.view)));
            const resetBtn = $('#btnReset');
            if (resetBtn) resetBtn.addEventListener('click', () => {
                searchInput.value = ''; onlyAvail.checked = false; sortSel.value = 'default'; applySort(); selectCat('all'); applyFilter(true, true);
            });

            /* tombol pencarian di navbar + pintasan / */
            function focusSearch() {
                window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' });
                setTimeout(() => { searchInput.focus(); searchInput.select(); }, reduce ? 0 : 450);
            }
            $('#btnNavSearch').addEventListener('click', focusSearch);
            document.addEventListener('keydown', e => {
                const t = e.target, typing = t && (t.tagName === 'INPUT' || t.tagName === 'TEXTAREA' || t.tagName === 'SELECT' || t.isContentEditable);
                if (e.key === '/' && !typing && !(hasSwal && Swal.isVisible())) { e.preventDefault(); focusSearch(); }
            });

            /* bagikan tautan hasil pencarian */
            function shareUrl(extraQ) {
                const u = new URL(location.href); u.hash = '';
                if (extraQ != null) { u.searchParams.set('q', extraQ); u.searchParams.delete('kat'); }
                return u.toString();
            }
            function copyText(txt) {
                if (navigator.clipboard && window.isSecureContext) return navigator.clipboard.writeText(txt);
                return new Promise((res, rej) => {
                    const ta = document.createElement('textarea'); ta.value = txt; ta.style.position = 'fixed'; ta.style.opacity = '0';
                    document.body.appendChild(ta); ta.select();
                    try { document.execCommand('copy') ? res() : rej(); } catch (e) { rej(e); } ta.remove();
                });
            }
            function doShare(extraQ) { copyText(shareUrl(extraQ)).then(() => toast('success', 'Tautan berhasil disalin'), () => toast('error', 'Gagal menyalin tautan')); }
            $('#btnShare').addEventListener('click', () => doShare());

            /* kondisi awal dari URL (?q=..&kat=..) */
            (function initFromUrl() {
                try { const kp = new URLSearchParams(location.search).get('kat'); if (kp) selectCat(kp.toLowerCase()); } catch (e) {}
                setView(store.get('katalogView') === 'list' ? 'list' : 'grid');
                applyFilter(false, false);
            })();

            /* ===================== DETAIL BUKU (SweetAlert2) ===================== */
            let current = null;
            const visibleCards = () => $$('.book-item:not(.is-off) .book-card', grid);
            function detailHtml(card) {
                const d = card.dataset, t = +d.tersedia, total = +d.total, ok = t > 0;
                const list = visibleCards(), i = list.indexOf(card);
                const pct = ok ? (total ? Math.round(t / total * 100) : 0) : 100;
                const img = d.cover ? '<img src="' + escH(d.cover) + '" alt="" onerror="this.remove()">' : '';
                return '<div class="sw-detail">' +
                    '<div class="sw-side"><div class="sw-cover" style="background:' + escH(d.bg) + '"><div class="sw-ph"><span>' + escH(d.judul) + '</span></div>' + img + '</div>' +
                    '<div class="sw-count">' + (i + 1) + ' / ' + list.length + '</div></div>' +
                    '<div class="sw-body">' +
                    '<span class="sw-cat">' + escH(d.kategori) + '</span>' +
                    '<h2 class="sw-title">' + escH(d.judul) + '</h2>' +
                    '<div class="sw-meta"><div><small>Penulis</small><strong>' + escH(d.penulis) + '</strong></div><div><small>Penerbit</small><strong>' + escH(d.penerbit) + '</strong></div><div><small>Tahun Terbit</small><strong>' + escH(d.tahun) + '</strong></div><div><small>ISBN</small><strong>' + escH(d.isbnShow) + '</strong></div></div>' +
                    '<div class="sw-stock"><span class="bk-pill ' + (ok ? 'ok' : 'no') + '"><i></i>' + (ok ? 'Tersedia ' + t + ' Buku' : 'Sedang Dipinjam') + '</span>' +
                    '<div class="bk-meter' + (ok ? '' : ' no') + '"><i style="--w:' + pct + '%"></i></div><span class="num">' + (total ? t + ' dari ' + total + ' eksemplar' : '') + '</span></div>' +
                    '<h4>Sinopsis</h4><p class="sw-syn">' + escH(d.sinopsis) + '</p>' +
                    '<div class="sw-tools"><button type="button" class="sw-tool" data-share><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M6 12m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0"/><path d="M18 6m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0"/><path d="M18 18m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0"/><path d="M8.7 10.7l6.6 -3.4"/><path d="M8.7 13.3l6.6 3.4"/></svg>Bagikan</button><span class="grow"></span>' +
                    '<button type="button" class="sw-tool round" data-nav="-1" aria-label="Buku sebelumnya"' + (i <= 0 ? ' disabled' : '') + '><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M15 6l-6 6l6 6"/></svg></button>' +
                    '<button type="button" class="sw-tool round" data-nav="1" aria-label="Buku berikutnya"' + (i >= list.length - 1 ? ' disabled' : '') + '><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M9 6l6 6l-6 6"/></svg></button>' +
                    '</div></div></div>';
            }
            function step(dir) {
                const list = visibleCards(), n = list[list.indexOf(current) + dir];
                if (n && hasSwal) { current = n; Swal.update({ html: detailHtml(n) }); }
            }
            function openDetail(card) {
                if (!hasSwal) return;
                current = card;
                Swal.fire({
                    html: detailHtml(card), showCloseButton: true, showCancelButton: true, buttonsStyling: false, focusConfirm: false, scrollbarPadding: false,
                    confirmButtonText: 'Ke Halaman Login', cancelButtonText: 'Tutup Jendela',
                    customClass: { popup: 'kswal', confirmButton: 'swal-btn-maroon', cancelButton: 'swal-btn-light' },
                    showClass: { popup: 'k-pop-in' }, hideClass: { popup: 'k-pop-out' },
                    didOpen: popup => {
                        popup.addEventListener('click', e => {
                            const nv = e.target.closest('[data-nav]'); if (nv) { step(+nv.dataset.nav); return; }
                            if (e.target.closest('[data-share]') && current) doShare(current.dataset.judul);
                        });
                    }
                }).then(r => {
                    current = null;
                    if (r.isConfirmed) leaveTo(LOGIN_URL, 'MENUJU LOGIN');
                });
            }
            grid.addEventListener('click', e => { const c = e.target.closest('.book-card'); if (c) openDetail(c); });
            grid.addEventListener('keydown', e => { if ((e.key === 'Enter' || e.key === ' ') && e.target.classList.contains('book-card')) { e.preventDefault(); openDetail(e.target); } });
            document.addEventListener('keydown', e => {
                if (!hasSwal || !current || !Swal.isVisible()) return;
                if (e.key === 'ArrowLeft') step(-1); else if (e.key === 'ArrowRight') step(1);
            });

            /* ===================== INFO PERPUSTAKAAN (lonceng) ===================== */
            const bell = $('#btnBell');
            if (store.get('kBellSeen', true)) bell.classList.add('seen');
            bell.addEventListener('click', () => {
                bell.classList.add('seen'); store.set('kBellSeen', '1', true);
                if (!hasSwal) return;
                const ic = p => '<span class="ic"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">' + p + '</svg></span>';
                const rows = [];
                if (ATURAN && (ATURAN.maks_pinjam || ATURAN.maks_hari)) {
                    rows.push(ic('<path d="M3 19a9 9 0 0 1 9 0a9 9 0 0 1 9 0"/><path d="M3 6a9 9 0 0 1 9 0a9 9 0 0 1 9 0"/><path d="M3 6l0 13"/><path d="M12 6l0 13"/><path d="M21 6l0 13"/>') + '<p style="margin:0"><b>Aturan Peminjaman</b><span>Maksimal ' + escH(ATURAN.maks_pinjam) + ' buku selama ' + escH(ATURAN.maks_hari) + ' hari.' + (ATURAN.denda ? ' Denda Rp' + Number(ATURAN.denda).toLocaleString('id-ID') + '/hari.' : '') + '</span></p>');
                }
                rows.push(ic('<path d="M14 8v-2a2 2 0 0 0 -2 -2h-7a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h7a2 2 0 0 0 2 -2v-2"/><path d="M20 12h-13l3 -3m0 6l-3 -3"/>') + '<p style="margin:0"><b>Peminjaman butuh login</b><span>Akses tamu hanya untuk menelusuri katalog. Masuk dengan NIM/NIP untuk meminjam.</span></p>');
                rows.push(ic('<path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"/><path d="M21 21l-6 -6"/>') + '<p style="margin:0"><b>Pencarian cepat</b><span>Tekan tombol <b style="display:inline">/</b> untuk langsung mencari. Cari judul, penulis, kategori, atau ISBN.</span></p>');
                rows.push(ic('<path d="M6 12m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0"/><path d="M18 6m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0"/><path d="M18 18m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0"/><path d="M8.7 10.7l6.6 -3.4"/><path d="M8.7 13.3l6.6 3.4"/>') + '<p style="margin:0"><b>Bagikan hasil</b><span>Tombol bagikan menyalin tautan pencarian dan filter yang sedang aktif.</span></p>');
                Swal.fire({
                    title: 'Info Perpustakaan', html: '<div class="sw-info">' + rows.map(r => '<div>' + r + '</div>').join('') + '</div>',
                    width: 520, showCloseButton: true, buttonsStyling: false, confirmButtonText: 'Mengerti', scrollbarPadding: false,
                    customClass: { popup: 'k-plain', confirmButton: 'swal-btn-maroon' },
                    showClass: { popup: 'k-pop-in' }, hideClass: { popup: 'k-pop-out' }
                });
            });

            /* ===================== NOTIFIKASI OTOMATIS ===================== */
            window.addEventListener('online', () => toast('success', 'Koneksi internet pulih'));
            window.addEventListener('offline', () => toast('error', 'Koneksi internet terputus'));
            if (!store.get('kWelcome', true)) {
                setTimeout(() => {
                    store.set('kWelcome', '1', true);
                    if (items.length) toast('info', 'Selamat datang! Tekan / untuk pencarian cepat');
                    else toast('warning', 'Data koleksi buku belum tersedia');
                }, 1600);
            }
        })();
    </script>
</body>
</html>

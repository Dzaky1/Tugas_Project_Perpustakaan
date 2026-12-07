<?php
/* Data menu navbar: [path/URL, judul, deskripsi singkat, ikon] */
$navMenus = [
    'Profil' => ['head' => 'Profil Kampus', 'items' => [
        ['sejarah',            'Sejarah Kampus',      'Perjalanan USN Papua',        'history'],
        ['sambutan-rektor',    'Sambutan Rektor',     'Pesan pimpinan universitas',  'microphone'],
        ['struktur-organisasi','Struktur Organisasi', 'Susunan kepemimpinan',        'sitemap'],
        ['visi-misi',          'Visi & Misi',         'Arah dan tujuan kampus',      'target'],
        ['hymne-usn',          'Mars / Hymne USN',    'Lagu kebanggaan kampus',      'music'],
    ]],
    'Akademik' => ['head' => 'Layanan Akademik', 'items' => [
        ['kalender-akademik',  'Kalender Akademik',   'Jadwal kegiatan semester',    'calendar'],
        ['tenaga-pengajar',    'Tenaga Pengajar',     'Dosen dan pengajar',          'users'],
        ['https://docs.google.com/forms/d/e/1FAIpQLScv1dLlEr9HWD_DkJlf12jH26jpVdd7RJ6nZicZOCnFTRBh9A/viewform', 'Tracer Study', 'Jejak karier alumni', 'chart'],
    ]],
    'Informasi' => ['head' => 'Pusat Informasi', 'items' => [
        ['berita',                  'Berita Terbaru',  'Kabar terkini kampus',        'news'],
        ['agenda',                  'Agenda Kampus',   'Kegiatan yang akan datang',   'flag'],
        ['informasi/Pengumuman',    'Pengumuman',      'Informasi resmi kampus',      'bell'],
        ['galeri',                  'Galeri Kegiatan', 'Dokumentasi momen kampus',    'photo'],
    ]],
];
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"/>
    <title><?= $title; ?></title>
    <script>document.documentElement.classList.add('js');</script>

    <!-- Tabler Core CSS -->
    <link href="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta19/dist/css/tabler.min.css" rel="stylesheet"/>
    <!-- SweetAlert2 & AlertifyJS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.3/dist/sweetalert2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/alertify.min.css"/>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">

    <style>
        :root {
            --usn-maroon: #800000;
            --usn-maroon-dark: #5a0000;
            --usn-gold: #FFD700;
            --usn-dark: #0b1120;
            --ease: cubic-bezier(0.22, 1, 0.36, 1);
        }

        html { scroll-behavior: smooth; }
        html, body { height: 100%; margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .page { display: flex; flex-direction: column; min-height: 100vh; width: 100%; }
        .page-wrapper { display: flex; flex-direction: column; flex: 1 0 auto; width: 100%; }
        .page-body { flex: 1 0 auto; padding-top: 7rem; }

        section[id] { scroll-margin-top: 110px; position: relative; isolation: isolate; }
        .font-serif { font-family: 'Playfair Display', serif; }
        .text-maroon { color: var(--usn-maroon) !important; }

        /* ============ PROGRESS BAR ============ */
        .scroll-progress-container { position: fixed; top: 0; left: 0; width: 100%; height: 4px; background: transparent; z-index: 9999; }
        .scroll-progress-bar { height: 4px; background: linear-gradient(90deg, var(--usn-gold), var(--usn-maroon)); width: 0%; box-shadow: 0 0 12px rgba(128,0,0,0.55); border-radius: 0 4px 4px 0; }

        /* ============ WALLPAPER (TIDAK DIUBAH) ============ */
        #particles-js { position: fixed; width: 100%; height: 100%; top: 0; left: 0; z-index: -1; background: radial-gradient(circle at top center, #ffffff 0%, #f1f5f9 100%); }

        /* ============ SCROLL REVEAL (arah mengikuti scroll) ============ */
        .js .rv {
            opacity: 0;
            filter: blur(8px);
            transition: opacity .9s var(--ease), transform .9s var(--ease), filter .9s var(--ease), clip-path 1s var(--ease);
            will-change: opacity, transform;
        }
        .js .rv[data-from="bottom"] { transform: translate3d(0, 48px, 0); }
        .js .rv[data-from="top"]    { transform: translate3d(0, -48px, 0); }
        .js .rv[data-rv="left"]     { transform: translate3d(-64px, 0, 0); }
        .js .rv[data-rv="right"]    { transform: translate3d(64px, 0, 0); }
        .js .rv[data-rv="zoom"]     { transform: scale(.9); }
        .js .rv[data-rv="wipe"]                    { clip-path: inset(0 0 100% 0 round 24px); }
        .js .rv[data-rv="wipe"][data-from="top"]   { clip-path: inset(100% 0 0 0 round 24px); }
        .js .rv.in {
            opacity: 1;
            filter: none;
            transform: none !important;
            transition-delay: var(--rv-d, 0ms);
        }
        .js .rv[data-rv="wipe"].in { clip-path: inset(-60px -60px -60px -60px round 24px); }

        /* Judul: kata-kata muncul bertahap dari balik garis (arah ikut scroll) */
        .js .split .w { display: inline-block; overflow: hidden; vertical-align: top; padding-bottom: .14em; margin-bottom: -.14em; }
        .js .split .w > span { display: inline-block; transform: translateY(105%); transition: transform .9s var(--ease); }
        .js .rv[data-from="top"] .split .w > span { transform: translateY(-105%); }
        .js .rv.in .split .w > span { transform: none; }

        /* Garis dekoratif judul yang "tergambar" saat masuk layar */
        .title-line {
            display: block; height: 4px; width: 0; margin: 14px auto 0;
            background: linear-gradient(90deg, var(--usn-maroon), var(--usn-gold));
            border-radius: 4px; transition: width 1s var(--ease) .3s;
        }
        .title-line.left { margin-left: 0; }
        .rv.in .title-line { width: 90px; }

        /* Wipe pada kartu di dalam kolom (kolom tetap terpantau scroll) */
        .js .rv .wipe-in {
            clip-path: inset(0 0 100% 0 round 24px);
            transition: clip-path 1.1s var(--ease), box-shadow .45s var(--ease), background-color .45s var(--ease), border-color .45s var(--ease);
        }
        .js .rv[data-from="top"] .wipe-in { clip-path: inset(100% 0 0 0 round 24px); }
        .js .rv.in .wipe-in {
            clip-path: inset(-60px -60px -60px -60px round 24px);
            transition-delay: calc(var(--rv-d, 0ms) + 150ms), 0s, 0s, 0s;
        }
        @media (prefers-reduced-motion: reduce) { .js .rv .wipe-in { clip-path: none !important; transition: none !important; } }

        /* Kartu berita */
        .news-card .card-body { position: relative; }
        .nc-bar {
            position: absolute; left: 0; top: 0; width: 100%; height: 4px; z-index: 2;
            background: linear-gradient(90deg, var(--usn-maroon), var(--usn-gold));
            transform: scaleX(0); transform-origin: left; transition: transform .7s var(--ease);
        }
        .news-card:hover .nc-bar { transform: scaleX(1); }
        .nc-num {
            position: absolute; right: 20px; top: 34px; z-index: -1; pointer-events: none;
            font-family: 'Playfair Display', serif; font-weight: 700; font-size: 5.2rem; line-height: 1;
            color: transparent; -webkit-text-stroke: 1.5px rgba(128, 0, 0, .14);
            transition: -webkit-text-stroke-color .4s ease;
        }
        .news-card:hover .nc-num { -webkit-text-stroke-color: rgba(255, 215, 0, .9); }
        .nc-new {
            position: absolute; top: 0; right: 0; z-index: 2; padding: 5px 16px 5px 18px;
            font-size: .68rem; font-weight: 800; letter-spacing: 1.5px; text-transform: uppercase;
            color: var(--usn-maroon-dark); background: linear-gradient(135deg, #ffe45c, var(--usn-gold));
            border-radius: 0 0 0 16px; box-shadow: 0 4px 12px rgba(255, 215, 0, .35);
        }
        .news-card h3 a {
            background-image: linear-gradient(currentColor, currentColor); background-repeat: no-repeat;
            background-position: 0 100%; background-size: 0 2px; padding-bottom: 2px;
            transition: background-size .55s var(--ease), color .3s ease;
        }
        .news-card:hover h3 a { background-size: 100% 2px; color: var(--usn-maroon) !important; }
        .news-card .excerpt { display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
        .news-empty { text-align: center; padding: 3rem 1.5rem; color: #64748b; font-weight: 600; }

        /* Teks outline raksasa yang bergeser horizontal mengikuti scroll */
        .wm {
            position: absolute; top: -78px; left: 0; z-index: -1; pointer-events: none; white-space: nowrap;
            font-family: 'Playfair Display', serif; font-weight: 700; line-height: 1;
            font-size: clamp(4.5rem, 14vw, 11rem);
            color: transparent; -webkit-text-stroke: 1.5px rgba(128, 0, 0, 0.1);
            transform: translate3d(var(--wx, 0px), 0, 0); will-change: transform;
        }

        /* Teks gradien berkilau */
        .text-shimmer {
            background: linear-gradient(90deg, #800000, #c0392b, #FFD700, #800000);
            background-size: 200% 100%;
            -webkit-background-clip: text; background-clip: text;
            color: transparent; -webkit-text-fill-color: transparent;
            animation: shimmer 7s linear infinite;
        }
        @keyframes shimmer { from { background-position: 0% 0; } to { background-position: 200% 0; } }

        /* ============ GLASS CARD ============ */
        .glass-card {
            background: rgba(255, 255, 255, 0.65);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 24px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.8);
            transition: box-shadow .45s var(--ease), background-color .45s var(--ease), border-color .45s var(--ease);
        }

        /* Hover tanpa melayang: bingkai emas-maroon + sorot kursor + kilau */
        .hover-card { position: relative; overflow: hidden; }
        .hover-card::before {
            content: ''; position: absolute; inset: 0; border-radius: inherit; padding: 2px; pointer-events: none;
            background: linear-gradient(135deg, var(--usn-gold), var(--usn-maroon));
            -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
            -webkit-mask-composite: xor;
            mask: linear-gradient(#000 0 0) content-box exclude, linear-gradient(#000 0 0);
            opacity: 0; transition: opacity .45s ease;
        }
        .hover-card::after {
            content: ''; position: absolute; top: 0; left: -120%; width: 55%; height: 100%; pointer-events: none;
            background: linear-gradient(100deg, transparent, rgba(255,255,255,.65), transparent);
            transform: skewX(-20deg); transition: left .9s var(--ease);
        }
        .hover-card:hover {
            background-color: rgba(255, 255, 255, 0.92);
            background-image: radial-gradient(380px circle at var(--mx, 50%) var(--my, 50%), rgba(255, 215, 0, 0.16), transparent 65%);
            box-shadow: 0 18px 45px rgba(128, 0, 0, 0.12);
        }
        .hover-card:hover::before { opacity: 1; }
        .hover-card:hover::after { left: 140%; }

        .prodi-icon-wrapper {
            width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;
            border-radius: 50%; margin: 0 auto 20px;
            background: linear-gradient(135deg, rgba(128,0,0,0.05), rgba(255,215,0,0.15));
            transition: background .45s ease, box-shadow .45s ease, color .45s ease;
        }
        .hover-card:hover .prodi-icon-wrapper {
            background: linear-gradient(135deg, var(--usn-maroon), var(--usn-maroon-dark));
            box-shadow: 0 0 0 8px rgba(128,0,0,0.08), 0 10px 25px rgba(128,0,0,0.3);
            color: var(--usn-gold) !important;
        }
        .card-link-arrow svg { transition: transform .35s var(--ease); }
        .hover-card:hover .card-link-arrow svg { transform: translateX(6px); }

        /* ============ NAVBAR PREMIUM ============ */
        .navbar-custom {
            position: fixed;
            transition: transform .6s var(--ease), opacity .4s ease, padding .5s var(--ease), background .4s ease, box-shadow .4s ease;
            background: rgba(255, 255, 255, 0.72) !important;
            backdrop-filter: blur(18px) saturate(170%);
            -webkit-backdrop-filter: blur(18px) saturate(170%);
            padding: .95rem 0;
            border: 0;
            border-radius: 100px;
            box-shadow: 0 12px 40px rgba(128, 0, 0, 0.08), inset 0 1px 0 rgba(255,255,255,.95);
            margin: 18px auto;
            max-width: min(1260px, 95%);
        }
        /* Bingkai gradien emas-maroon yang mengalir */
        .navbar-custom::before {
            content: ''; position: absolute; inset: 0; border-radius: inherit; padding: 1.5px; pointer-events: none;
            background: linear-gradient(120deg, rgba(255,215,0,.9), rgba(128,0,0,.35), rgba(255,215,0,.9), rgba(128,0,0,.35));
            background-size: 300% 100%;
            -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
            -webkit-mask-composite: xor;
            mask: linear-gradient(#000 0 0) content-box exclude, linear-gradient(#000 0 0);
            animation: borderFlow 9s linear infinite;
        }
        @keyframes borderFlow { from { background-position: 0% 0; } to { background-position: 300% 0; } }

        .navbar-scrolled {
            padding: .5rem 0;
            background: rgba(255, 255, 255, 0.92) !important;
            box-shadow: 0 20px 55px rgba(128, 0, 0, 0.14), inset 0 1px 0 rgba(255,255,255,.95);
        }
        .navbar-custom.nav-hidden { transform: translateY(-170%); opacity: 0; }

        /* Logo dengan cincin gradien */
        .brand-logo { position: relative; isolation: isolate; border-radius: 50%; padding: 3px; box-shadow: 0 6px 18px rgba(128,0,0,.18); }
        .brand-logo::before { content: ''; position: absolute; inset: 0; border-radius: 50%; z-index: -1; background: conic-gradient(var(--usn-gold), var(--usn-maroon), var(--usn-gold), var(--usn-maroon), var(--usn-gold)); }
        .navbar-brand:hover .brand-logo::before { animation: spinRing 2.5s linear infinite; }
        .brand-logo .brand-logo-in { background: #fff; border-radius: 50%; padding: 3px; }
        .brand-logo img { display: block; height: 46px; border-radius: 50%; transition: height .5s var(--ease); }
        .navbar-scrolled .brand-logo img { height: 38px; }
        .brand-title { color: var(--usn-maroon); font-size: 1.25rem; letter-spacing: 1px; line-height: 1.1; }
        .brand-sub { font-size: .72rem; letter-spacing: 1.5px; text-transform: uppercase; font-weight: 700; color: #94a3b8; }
        .brand-sub b { color: #c9a400; }

        /* Menu + glider yang meluncur mengikuti kursor */
        .navbar-nav { position: relative; }
        .nav-glider {
            position: absolute; top: 50%; left: 0; height: 44px; width: 0; border-radius: 50px; pointer-events: none; z-index: 0; opacity: 0;
            background: linear-gradient(135deg, rgba(128,0,0,.09), rgba(255,215,0,.24));
            box-shadow: inset 0 0 0 1px rgba(128,0,0,.1), 0 6px 16px rgba(128,0,0,.07);
            transform: translate(0, -50%);
            transition: transform .5s var(--ease), width .5s var(--ease), opacity .3s ease;
        }
        .navbar-nav .nav-item { position: relative; z-index: 1; }
        .nav-link {
            color: #475569 !important;
            font-size: 1.02rem;
            font-weight: 700;
            padding: 0.6rem 1.1rem !important;
            border-radius: 50px;
            background: transparent;
            transition: color .3s ease;
        }
        .nav-link:hover, .nav-item.dropdown:hover .nav-link, .nav-link.show { color: var(--usn-maroon) !important; }
        .nav-link.dropdown-toggle::after { transition: transform .35s var(--ease); margin-left: 8px; }
        .nav-item.dropdown:hover .nav-link.dropdown-toggle::after, .nav-link.show::after { transform: rotate(-180deg); color: var(--usn-maroon); }

        /* Dropdown ala mega-menu */
        @media (min-width: 992px) { .nav-item.dropdown { position: relative !important; } }
        .dropdown-menu {
            background: rgba(255, 255, 255, 0.98) !important;
            backdrop-filter: blur(30px);
            border-radius: 24px;
            box-shadow: 0 30px 70px rgba(15, 23, 42, 0.16), 0 0 0 1px rgba(255, 215, 0, 0.25);
            border: 0;
            padding: 12px;
            width: 340px;
            display: block !important;
            position: absolute !important;
            top: 100% !important;
            left: 50% !important;
            margin-top: 16px !important;
            visibility: hidden;
            opacity: 0;
            transform: translate(-50%, -12px) scale(0.96);
            transform-origin: top center;
            transition: opacity .35s ease, transform .45s var(--ease), visibility .35s;
            pointer-events: none;
        }
        .dropdown-menu::before { content: ''; position: absolute; top: -24px; left: 0; width: 100%; height: 28px; background: transparent; }
        .dropdown-menu::after {
            content: ''; position: absolute; top: -7px; left: 50%; width: 14px; height: 14px; background: #fff;
            border-left: 1px solid rgba(255,215,0,.35); border-top: 1px solid rgba(255,215,0,.35);
            transform: translateX(-50%) rotate(45deg); border-radius: 4px 0 0 0;
        }
        .dd-head { font-size: .68rem; font-weight: 800; letter-spacing: 2px; text-transform: uppercase; color: #b8860b; padding: 6px 12px 8px; }
        @media (min-width: 992px) {
            .nav-item.dropdown:hover .dropdown-menu { visibility: visible; opacity: 1; transform: translate(-50%, 0) scale(1); pointer-events: auto; }
        }
        .dropdown-menu.show { visibility: visible; opacity: 1; transform: translate(-50%, 0) scale(1); pointer-events: auto; }

        .dropdown-item {
            display: flex; align-items: center; gap: 14px;
            border-radius: 16px; padding: .65rem .75rem; margin-bottom: 3px; white-space: normal;
            opacity: 0; transform: translateX(-12px);
            transition: opacity .35s ease var(--d, 0s), transform .45s var(--ease) var(--d, 0s), background-color .25s ease;
        }
        .dropdown-menu a:nth-of-type(1) { --d: .03s; }
        .dropdown-menu a:nth-of-type(2) { --d: .07s; }
        .dropdown-menu a:nth-of-type(3) { --d: .11s; }
        .dropdown-menu a:nth-of-type(4) { --d: .15s; }
        .dropdown-menu a:nth-of-type(5) { --d: .19s; }
        .dropdown-menu.show .dropdown-item { opacity: 1; transform: none; }
        @media (min-width: 992px) { .nav-item.dropdown:hover .dropdown-item { opacity: 1; transform: none; } }

        .di-icon {
            width: 44px; height: 44px; flex: 0 0 44px; border-radius: 14px; display: grid; place-items: center;
            background: linear-gradient(135deg, rgba(128,0,0,.07), rgba(255,215,0,.22)); color: var(--usn-maroon);
            transition: background .35s ease, color .35s ease, box-shadow .35s ease;
        }
        .di-text strong { display: block; font-weight: 700; color: #1e293b; font-size: .95rem; line-height: 1.25; transition: color .25s ease; }
        .di-text small { display: block; color: #94a3b8; font-weight: 500; font-size: .78rem; margin-top: 2px; }
        .di-arrow { margin-left: auto; color: var(--usn-maroon); opacity: 0; transform: translateX(-8px); transition: opacity .3s ease, transform .35s var(--ease); }
        .dropdown-item:hover { background: linear-gradient(90deg, rgba(128,0,0,.06), rgba(255,215,0,.1)) !important; color: inherit !important; }
        .dropdown-item:hover .di-icon { background: linear-gradient(135deg, var(--usn-maroon), var(--usn-maroon-dark)); color: var(--usn-gold); box-shadow: 0 8px 18px rgba(128,0,0,.3); }
        .dropdown-item:hover .di-text strong { color: var(--usn-maroon); }
        .dropdown-item:hover .di-arrow { opacity: 1; transform: none; }

        /* Tombol login */
        .btn-login { padding: .45rem 1.3rem .45rem .45rem !important; gap: .65rem; }
        .btn-login .bl-icon { width: 36px; height: 36px; border-radius: 50%; display: grid; place-items: center; background: rgba(255,255,255,.18); transition: background .3s ease, color .3s ease; }
        .btn-login:hover .bl-icon { background: var(--usn-gold); color: var(--usn-maroon-dark); }

        /* Mobile */
        @media (max-width: 991.98px) {
            .navbar-custom { border-radius: 28px; padding: .7rem 0; }
            .navbar-custom::before { border-radius: 28px; }
            .nav-glider { display: none; }
            .navbar-collapse { padding-top: .5rem; }
            .dropdown-menu {
                position: static !important; display: none !important; visibility: visible; opacity: 1; transform: none; pointer-events: auto;
                width: 100%; box-shadow: none; background: rgba(128,0,0,.03) !important; margin-top: 6px !important; padding: 8px;
            }
            .dropdown-menu.show { display: block !important; transform: none; }
            .dropdown-menu::before, .dropdown-menu::after { display: none; }
            .dropdown-item { opacity: 1; transform: none; }
            .nav-item.dropdown:hover .dropdown-menu:not(.show) { display: none !important; }
        }

        /* ============ TOMBOL ============ */
        .btn-maroon {
            position: relative; overflow: hidden;
            background: linear-gradient(135deg, var(--usn-maroon) 0%, var(--usn-maroon-dark) 100%);
            color: #ffffff;
            border: none;
            transition: box-shadow .35s ease, color .35s ease, filter .35s ease;
            box-shadow: 0 6px 15px rgba(128, 0, 0, 0.25);
            letter-spacing: 0.5px;
        }
        .btn-maroon::after {
            content: ''; position: absolute; top: 0; left: -80%; width: 50%; height: 100%;
            background: linear-gradient(100deg, transparent, rgba(255,255,255,.35), transparent);
            transform: skewX(-20deg); transition: left .7s var(--ease);
        }
        .btn-maroon:hover { box-shadow: 0 0 0 5px rgba(128,0,0,0.12), 0 10px 25px rgba(128, 0, 0, 0.4); color: var(--usn-gold); filter: brightness(1.08); }
        .btn-maroon:hover::after { left: 130%; }
        .btn-light-custom { background: #fff; color: #1e293b; border: 1px solid #e2e8f0; transition: border-color .3s ease, box-shadow .3s ease, color .3s ease; }
        .btn-light-custom:hover { border-color: var(--usn-maroon); color: var(--usn-maroon); box-shadow: 0 0 0 5px rgba(128,0,0,0.07); }

        /* ============ HERO ============ */
        #sec-hero { transform-origin: 50% 0; will-change: opacity, transform; }
        .hero-glow { position: relative; }
        .hero-glow::before {
            content: ''; position: absolute; inset: 6% 6%; z-index: -1; border-radius: 50%;
            background: radial-gradient(circle, rgba(255,215,0,.3) 0%, rgba(128,0,0,.1) 45%, transparent 70%);
            filter: blur(22px);
        }

        /* ============ GAMBAR BUKU INTERAKTIF ============ */
        .book-stage { position: relative; display: inline-block; perspective: 1100px; cursor: grab; user-select: none; -webkit-user-select: none; touch-action: pan-y; -webkit-tap-highlight-color: transparent; }
        .book-stage.pressed { cursor: grabbing; }
        .book-tilt {
            position: relative; display: inline-block; transform-style: preserve-3d;
            transform: rotateX(var(--rx, 0deg)) rotateY(var(--ry, 0deg)) scale(var(--sc, 1));
            transition: transform .7s var(--ease); will-change: transform;
        }
        .book-tilt.active { transition: transform .14s ease-out; }
        .book-tilt img {
            display: block; max-height: 520px; pointer-events: none; -webkit-user-drag: none;
            filter: drop-shadow(calc(var(--sx, 0) * 1px) calc(30px + var(--sy, 0) * 1px) 40px rgba(0,0,0,.22));
        }
        .book-glare {
            position: absolute; inset: 0; pointer-events: none; opacity: 0; transition: opacity .4s ease;
            background: radial-gradient(circle at var(--gx, 50%) var(--gy, 50%), rgba(255,255,255,.85), rgba(255,215,0,.25) 35%, transparent 60%);
            -webkit-mask-size: 100% 100%; mask-size: 100% 100%; -webkit-mask-repeat: no-repeat; mask-repeat: no-repeat;
        }
        .book-tilt.active .book-glare { opacity: 1; }
        .book-hint {
            display: inline-flex; align-items: center; gap: 8px; margin-top: 18px; padding: 7px 16px; border-radius: 50px;
            font-size: .8rem; font-weight: 700; color: #64748b; background: rgba(255,255,255,.85);
            box-shadow: 0 6px 18px rgba(0,0,0,.06); border: 1px solid rgba(128,0,0,.08);
        }
        .book-hint i { width: 8px; height: 8px; border-radius: 50%; background: var(--usn-maroon); animation: hintPulse 1.8s ease-out infinite; }
        @keyframes hintPulse { 0% { box-shadow: 0 0 0 0 rgba(128,0,0,.45); } 100% { box-shadow: 0 0 0 10px rgba(128,0,0,0); } }
        .spark {
            position: absolute; left: var(--x); top: var(--y); width: var(--s, 8px); height: var(--s, 8px); border-radius: 50%;
            background: var(--c, var(--usn-gold)); box-shadow: 0 0 12px var(--c, var(--usn-gold)); pointer-events: none; z-index: 5;
            transform: translate(-50%, -50%); animation: spark .95s cubic-bezier(.2,.8,.3,1) forwards;
        }
        @keyframes spark { to { transform: translate(calc(-50% + var(--dx)), calc(-50% + var(--dy))) scale(.2); opacity: 0; } }
        .ripple {
            position: absolute; left: var(--x); top: var(--y); width: 20px; height: 20px; border-radius: 50%; pointer-events: none; z-index: 4;
            border: 2px solid var(--usn-gold); transform: translate(-50%, -50%) scale(1); animation: ripple .9s ease-out forwards;
        }
        @keyframes ripple { to { transform: translate(-50%, -50%) scale(9); opacity: 0; } }

        /* ============ HINT SCROLL ============ */
        .scroll-hint {
            position: fixed; left: 50%; bottom: 22px; transform: translateX(-50%); z-index: 900;
            display: flex; flex-direction: column; align-items: center; gap: 6px;
            font-size: .68rem; font-weight: 800; letter-spacing: 3px; text-transform: uppercase; color: #94a3b8;
            transition: opacity .4s ease, visibility .4s ease;
        }
        .scroll-hint.hide { opacity: 0; visibility: hidden; }
        .scroll-hint .mouse { width: 24px; height: 38px; border: 2px solid rgba(128,0,0,.4); border-radius: 14px; position: relative; }
        .scroll-hint .mouse i { position: absolute; left: 50%; top: 7px; width: 4px; height: 8px; margin-left: -2px; border-radius: 4px; background: var(--usn-maroon); animation: wheel 1.6s ease-in-out infinite; }
        @keyframes wheel { 0% { transform: translateY(0); opacity: 1; } 100% { transform: translateY(13px); opacity: 0; } }

        /* ============ DOT NAVIGASI SECTION ============ */
        .section-dots { position: fixed; right: 22px; top: 50%; transform: translateY(-50%); z-index: 1000; display: none; flex-direction: column; gap: 14px; }
        @media (min-width: 1200px) { .section-dots { display: flex; } }
        .section-dots a { position: relative; display: block; width: 10px; height: 10px; }
        .section-dots a span {
            display: block; width: 10px; height: 10px; border-radius: 10px;
            background: rgba(128,0,0,.25); transition: height .4s var(--ease), background .3s ease, box-shadow .3s ease;
        }
        .section-dots a.active span { height: 28px; background: linear-gradient(180deg, var(--usn-gold), var(--usn-maroon)); box-shadow: 0 0 10px rgba(128,0,0,.35); }
        .section-dots a::before {
            content: attr(data-label); position: absolute; right: 24px; top: 50%; transform: translateY(-50%);
            background: var(--usn-maroon); color: #fff; font-size: .75rem; font-weight: 700; white-space: nowrap;
            padding: 4px 10px; border-radius: 8px; opacity: 0; pointer-events: none; transition: opacity .25s ease;
        }
        .section-dots a:hover::before { opacity: 1; }
        .section-dots a:hover span { background: var(--usn-maroon); }

        /* ============ BACK TO TOP ============ */
        #backTop {
            position: fixed; right: 24px; bottom: 24px; width: 54px; height: 54px; z-index: 1000;
            border: none; border-radius: 50%; background: rgba(255,255,255,.95); color: var(--usn-maroon);
            box-shadow: 0 8px 25px rgba(0,0,0,.12); cursor: pointer; display: flex; align-items: center; justify-content: center;
            opacity: 0; visibility: hidden; transform: scale(.7);
            transition: opacity .35s ease, visibility .35s ease, transform .35s var(--ease), background .3s ease, color .3s ease;
        }
        #backTop.show { opacity: 1; visibility: visible; transform: scale(1); }
        #backTop:hover { background: var(--usn-maroon); color: var(--usn-gold); }
        #backTop svg.ring { position: absolute; inset: 0; transform: rotate(-90deg); }
        #backTop svg.ring circle { fill: none; stroke-width: 3; }
        #backTop svg.ring .track { stroke: rgba(128,0,0,.12); }
        #backTop svg.ring .bar { stroke: var(--usn-maroon); stroke-linecap: round; stroke-dasharray: 144.5; stroke-dashoffset: 144.5; }
        #backTop:hover svg.ring .bar { stroke: var(--usn-gold); }

        /* ============ FOOTER ============ */
        .footer-premium {
            flex-shrink: 0;
            background: var(--usn-dark);
            color: #cbd5e1;
            border-top: 4px solid var(--usn-maroon);
            padding: 5rem 0 3rem 0;
            margin-top: auto;
            position: relative;
            width: 100%;
            z-index: 10;
        }
        .footer-title { color: #ffffff; font-weight: 800; font-size: 1.25rem; margin-bottom: 1.5rem; font-family: 'Playfair Display', serif; }
        .footer-link { color: #94a3b8; text-decoration: none; transition: all 0.3s ease; display: block; margin-bottom: 0.8rem; }
        .footer-link:hover { color: var(--usn-gold); padding-left: 6px; }
        .footer-link-right { color: #94a3b8; text-decoration: none; transition: all 0.3s ease; display: block; margin-bottom: 0.8rem; }
        .footer-link-right:hover { color: var(--usn-gold); padding-right: 6px; }

        .social-icon {
            width: 42px; height: 42px; border-radius: 50%;
            display: inline-flex; align-items: center; justify-content: center;
            color: #ffffff; border: 1px solid rgba(255,255,255,0.2);
            transition: all 0.3s ease; text-decoration: none; background: transparent;
        }
        .social-icon:hover { background: var(--usn-maroon); border-color: var(--usn-maroon); color: var(--usn-gold); box-shadow: 0 0 0 5px rgba(255,215,0,.12); }

        /* ============ LOADING SCREEN PREMIUM ============ */
        #game-loader {
            position: fixed; inset: 0; z-index: 99999; display: grid; place-items: center; overflow: hidden; color: #fff;
            opacity: 0; visibility: hidden; transition: opacity .55s ease, visibility .55s ease;
        }
        #game-loader.active { opacity: 1; visibility: visible; }
        .ld-bg { position: absolute; inset: 0; background: radial-gradient(circle at 50% 36%, #7d1010 0%, #3b0606 40%, #0b1120 85%); }
        .ld-bg::before {
            content: ''; position: absolute; left: 50%; top: 36%; width: 150vmax; height: 150vmax; margin: -75vmax 0 0 -75vmax;
            background: conic-gradient(from 0deg, transparent 0deg, rgba(255,215,0,.09) 25deg, transparent 60deg, transparent 180deg, rgba(255,215,0,.06) 205deg, transparent 240deg);
            animation: ldSpin 16s linear infinite;
        }
        .ld-grid {
            position: absolute; inset: 0; background-size: 56px 56px;
            background-image: linear-gradient(rgba(255,255,255,.05) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.05) 1px, transparent 1px);
            -webkit-mask-image: radial-gradient(circle at 50% 40%, #000, transparent 70%); mask-image: radial-gradient(circle at 50% 40%, #000, transparent 70%);
        }
        #ldCanvas { position: absolute; inset: 0; width: 100%; height: 100%; }
        .ld-center { position: relative; z-index: 2; width: min(440px, 90vw); text-align: center; padding: 24px; transition: transform .6s var(--ease), opacity .5s ease; }
        #game-loader.leaving .ld-center { transform: scale(1.1); opacity: 0; }
        .ld-center > * { opacity: 0; transform: translateY(18px); }
        #game-loader.active .ld-center > * { animation: ldUp .8s var(--ease) forwards; }
        #game-loader.active .ld-center > *:nth-child(1) { animation-delay: .10s; }
        #game-loader.active .ld-center > *:nth-child(2) { animation-delay: .22s; }
        #game-loader.active .ld-center > *:nth-child(3) { animation-delay: .32s; }
        #game-loader.active .ld-center > *:nth-child(4) { animation-delay: .42s; }
        #game-loader.active .ld-center > *:nth-child(5) { animation-delay: .52s; }
        #game-loader.active .ld-center > *:nth-child(6) { animation-delay: .62s; }
        #game-loader.active .ld-center > *:nth-child(7) { animation-delay: .72s; }

        .ld-ring-wrap { position: relative; width: 190px; height: 190px; margin: 0 auto 26px; }
        .ld-ring { position: absolute; inset: 0; width: 100%; height: 100%; transform: rotate(-90deg); overflow: visible; }
        .ld-ring circle { fill: none; stroke-width: 5; }
        .ld-track { stroke: rgba(255,255,255,.12); }
        .ld-prog { stroke: url(#ldGrad); stroke-linecap: round; stroke-dasharray: 578; stroke-dashoffset: 578; filter: drop-shadow(0 0 8px rgba(255,215,0,.6)); }
        #game-loader.done .ld-prog { stroke: #FFD700; }
        .ld-orbit { position: absolute; inset: 7.6px; }
        .ld-orbit i { position: absolute; top: -5px; left: 50%; width: 10px; height: 10px; margin-left: -5px; border-radius: 50%; background: #fff7c2; box-shadow: 0 0 0 3px rgba(255,215,0,.35), 0 0 18px 4px rgba(255,215,0,.85); }
        .ld-pulse { position: absolute; inset: 0; }
        .ld-pulse i { position: absolute; inset: 34px; border-radius: 50%; border: 2px solid rgba(255,215,0,.55); opacity: 0; animation: ldPulse 2.6s ease-out infinite; }
        .ld-pulse i:nth-child(2) { animation-delay: 1.3s; }
        .ld-logo {
            position: absolute; inset: 34px; border-radius: 50%; background: #fff; padding: 6px; display: grid; place-items: center;
            box-shadow: 0 0 0 4px rgba(255,215,0,.25), 0 14px 40px rgba(0,0,0,.45); animation: ldBreathe 3s ease-in-out infinite;
        }
        .ld-logo img { width: 100%; height: 100%; object-fit: cover; border-radius: 50%; display: block; }

        .ld-title { font-weight: 800; font-size: 1.2rem; letter-spacing: .42em; padding-left: .42em; }
        .ld-title span {
            background: linear-gradient(90deg, #fff 0%, #FFD700 50%, #fff 100%); background-size: 200% 100%;
            -webkit-background-clip: text; background-clip: text; color: transparent; -webkit-text-fill-color: transparent;
            animation: ldTitle 3s linear infinite;
        }
        .ld-pct { font-family: 'Playfair Display', serif; font-weight: 700; font-size: 3.4rem; line-height: 1; margin: 14px 0 4px; color: #FFD700; text-shadow: 0 0 30px rgba(255,215,0,.35); font-variant-numeric: tabular-nums; }
        .ld-pct small { font-size: 1.4rem; margin-left: 2px; opacity: .8; }
        .ld-bar { height: 6px; max-width: 300px; margin: 18px auto 0; border-radius: 10px; background: rgba(255,255,255,.12); overflow: hidden; }
        #loaderFill { position: relative; overflow: hidden; height: 100%; width: 0%; border-radius: 10px; background: linear-gradient(90deg, #800000, #FFD700); box-shadow: 0 0 16px rgba(255,215,0,.7); }
        #loaderFill::after { content: ''; position: absolute; top: 0; left: -60%; width: 50%; height: 100%; background: linear-gradient(100deg, transparent, rgba(255,255,255,.7), transparent); animation: ldShine 1.4s ease-in-out infinite; }
        #loaderStatus { margin-top: 14px; min-height: 1.3em; font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: .85rem; color: rgba(255,255,255,.78); transition: color .3s ease; }
        #game-loader.done #loaderStatus { color: #FFD700; }
        .ld-books { display: flex; justify-content: center; align-items: flex-end; gap: 5px; height: 46px; margin-top: 26px; }
        .ld-books i {
            display: block; width: 12px; height: var(--h); border-radius: 3px 3px 1px 1px; transform-origin: bottom; opacity: .5; transform: scaleY(.55);
            background: linear-gradient(180deg, #FFD700, #b3402a 60%, #800000); box-shadow: 0 0 10px rgba(255,215,0,.25);
            animation: ldBook 1.4s ease-in-out infinite; animation-delay: calc(var(--n) * .12s);
        }
        .ld-tip { margin-top: 22px; min-height: 2.6em; font-size: .82rem; font-style: italic; color: rgba(255,255,255,.58); }
        .ld-tip span { display: inline-block; transition: opacity .35s ease; }
        .ld-tip span.swap { opacity: 0; }
        .ld-wipe {
            position: absolute; inset: 0; z-index: 5; pointer-events: none;
            background: radial-gradient(circle at 50% 36%, #fffef8, #fff3c4 70%, #FFD700 100%);
            clip-path: circle(0% at 50% 36%); transition: clip-path .85s cubic-bezier(.7, 0, .2, 1);
        }
        #game-loader.leaving .ld-wipe { clip-path: circle(150% at 50% 36%); }

        @keyframes ldSpin { to { transform: rotate(360deg); } }
        @keyframes ldUp { to { opacity: 1; transform: none; } }
        @keyframes ldPulse { 0% { transform: scale(1); opacity: .7; } 100% { transform: scale(1.75); opacity: 0; } }
        @keyframes ldBreathe { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.045); } }
        @keyframes ldTitle { to { background-position: -200% 0; } }
        @keyframes ldShine { to { left: 130%; } }
        @keyframes ldBook { 0%, 100% { transform: scaleY(.55); opacity: .5; } 40% { transform: scaleY(1); opacity: 1; } }
        @media (prefers-reduced-motion: reduce) {
            .ld-bg::before, .ld-pulse i, .ld-logo, .ld-title span, #loaderFill::after, .ld-books i { animation: none !important; }
            .ld-wipe { transition-duration: .01s; }
        }

        /* Aksesibilitas: matikan animasi bila diminta sistem */
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            .js .rv, .js .split .w > span { opacity: 1 !important; filter: none !important; transform: none !important; clip-path: none !important; transition: none !important; }
            .text-shimmer, .navbar-custom::before { animation: none; }
        }
    </style>
</head>
<body class="antialiased">

    <div id="game-loader" role="status" aria-live="polite" aria-hidden="true">
        <div class="ld-bg"></div>
        <div class="ld-grid"></div>
        <canvas id="ldCanvas"></canvas>
        <div class="ld-center">
            <div class="ld-ring-wrap">
                <div class="ld-pulse"><i></i><i></i></div>
                <svg class="ld-ring" viewBox="0 0 200 200" aria-hidden="true">
                    <defs><linearGradient id="ldGrad" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#FFD700"/><stop offset="1" stop-color="#ff8a5c"/></linearGradient></defs>
                    <circle class="ld-track" cx="100" cy="100" r="92"/>
                    <circle class="ld-prog" id="ldProg" cx="100" cy="100" r="92"/>
                </svg>
                <div class="ld-orbit" id="ldOrbit"><i></i></div>
                <div class="ld-logo"><img src="<?= base_url('assets/img/logo-usp.jpg'); ?>" alt=""></div>
            </div>
            <div class="ld-title"><span>MEMUAT PUSTAKA</span></div>
            <div class="ld-pct"><span id="ldPct">0</span><small>%</small></div>
            <div class="ld-bar"><div id="loaderFill"></div></div>
            <div id="loaderStatus">Menghubungkan ke database...</div>
            <div class="ld-books" aria-hidden="true">
                <i style="--h:26px;--n:0"></i><i style="--h:38px;--n:1"></i><i style="--h:32px;--n:2"></i><i style="--h:46px;--n:3"></i><i style="--h:30px;--n:4"></i><i style="--h:40px;--n:5"></i><i style="--h:28px;--n:6"></i>
            </div>
            <div class="ld-tip"><span id="ldTip"></span></div>
        </div>
        <div class="ld-wipe"></div>
    </div>

    <div class="scroll-progress-container"><div class="scroll-progress-bar" id="scrollIndicator"></div></div>
    <div id="particles-js"></div>

    <!-- Dot navigasi section -->
    <nav class="section-dots" id="sectionDots" aria-label="Navigasi bagian halaman">
        <a href="#sec-hero" data-label="Beranda"><span></span></a>
        <a href="#sec-layanan" data-label="Layanan"><span></span></a>
        <a href="#sec-prodi" data-label="Referensi Prodi"><span></span></a>
        <a href="#sec-berita" data-label="Kabar USN"><span></span></a>
    </nav>

    <!-- Petunjuk scroll -->
    <div class="scroll-hint" id="scrollHint" aria-hidden="true"><span class="mouse"><i></i></span><span>Gulir</span></div>

    <!-- Tombol kembali ke atas dengan cincin progres -->
    <button id="backTop" type="button" aria-label="Kembali ke atas">
        <svg class="ring" width="54" height="54" viewBox="0 0 54 54"><circle class="track" cx="27" cy="27" r="23"/><circle class="bar" id="backTopBar" cx="27" cy="27" r="23"/></svg>
        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M12 19V5"/><path d="M5 12l7-7l7 7"/></svg>
    </button>

    <div class="page">
        <!-- ================= NAVBAR ================= -->
        <header id="main-navbar" class="navbar navbar-expand-lg sticky-top navbar-custom fixed-top">
            <div class="container-xl px-3 px-lg-4">

                <!-- Logo & Brand -->
                <a href="<?= $link_utama; ?>" target="_blank" class="navbar-brand d-flex align-items-center gap-3 text-decoration-none">
                    <div class="brand-logo"><div class="brand-logo-in"><img src="<?= base_url('assets/img/logo-usp.jpg'); ?>" alt="Logo USN"></div></div>
                    <div>
                        <span class="font-serif fw-bolder d-block brand-title">PERPUSTAKAAN</span>
                        <span class="d-block brand-sub">Sistem <b>USN</b> Papua</span>
                    </div>
                </a>

                <!-- Tombol Menu Mobile -->
                <button class="navbar-toggler border-0 shadow-none bg-light p-2 rounded-circle" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-menu" aria-label="Buka menu">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <!-- Daftar Menu Tengah -->
                <div class="collapse navbar-collapse" id="navbar-menu">
                    <ul class="navbar-nav mx-auto mt-3 mt-lg-0 gap-1">
                        <span class="nav-glider" id="navGlider"></span>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= $link_utama; ?>" target="_blank">Beranda</a>
                        </li>
                        <?php foreach ($navMenus as $label => $menu): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#navbar-base" data-bs-toggle="dropdown" data-bs-display="static"><?= $label; ?></a>
                            <div class="dropdown-menu">
                                <div class="dd-head"><?= $menu['head']; ?></div>
                                <?php foreach ($menu['items'] as $it):
                                    $href = preg_match('#^https?://#', $it[0]) ? $it[0] : $link_utama . $it[0]; ?>
                                <a class="dropdown-item" href="<?= $href; ?>" target="_blank">
                                    <span class="di-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><use href="#icon-<?= $it[3]; ?>"/></svg></span>
                                    <span class="di-text"><strong><?= $it[1]; ?></strong><small><?= $it[2]; ?></small></span>
                                    <svg class="di-arrow" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><use href="#icon-arrow-right"/></svg>
                                </a>
                                <?php endforeach; ?>
                            </div>
                        </li>
                        <?php endforeach; ?>
                    </ul>

                    <!-- Tombol Aksi Kanan (CTA) -->
                    <div class="navbar-nav flex-row gap-3 mt-4 mt-lg-0 align-items-center justify-content-center">
                        <button class="btn btn-maroon btn-login rounded-pill fw-bold d-flex align-items-center" onclick="loginAlert()">
                            <span class="bl-icon"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M14 8v-2a2 2 0 0 0 -2 -2h-7a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h7a2 2 0 0 0 2 -2v-2" /><path d="M20 12h-13l3 -3m0 6l-3 -3" /></svg></span>
                            Masuk Login
                        </button>
                    </div>
                </div>
            </div>
        </header>

        <div class="page-wrapper">
            <div class="page-body">
                <div class="container-xl py-4">

                    <!-- 1. HERO SECTION -->
                    <section id="sec-hero" class="row align-items-center mb-7 mt-3">
                        <div class="col-lg-6 mb-5 mb-lg-0">
                            <span class="rv badge bg-white text-dark fw-bold mb-4 px-3 py-2 rounded-pill shadow-sm" style="--rv-d:0ms; border: 1px solid rgba(128,0,0,0.1);">
                                <span class="status-dot status-green me-2"></span>Aktif | Kode PT: <?= $kode_pt; ?> (PDDIKTI)
                            </span>
                            <h1 class="rv font-serif fw-bold text-dark mb-4" style="--rv-d:120ms; font-size: 3.8rem; line-height: 1.15; letter-spacing: -1px;">
                                Literasi Cerdas <br><span class="text-shimmer">Masa Depan Papua.</span>
                            </h1>
                            <p class="rv fs-3 text-secondary mb-5 leading-relaxed" style="--rv-d:240ms;">
                                <?= $slogan; ?> Berfokus pada nilai: <span class="fw-bold text-dark">"<?= $visi; ?>"</span>.
                            </p>

                            <div class="rv d-flex flex-wrap gap-3" style="--rv-d:360ms;">
                                <a href="<?= base_url('katalog'); ?>" class="btn btn-maroon btn-lg px-5 py-3 rounded-pill fs-3 text-decoration-none" onclick="goToKatalog(event)">Eksplorasi Katalog</a>
                                <button class="btn btn-light-custom btn-lg px-5 py-3 rounded-pill shadow-sm fs-3" onclick="aturanAlert()">Aturan Peminjaman</button>
                            </div>
                        </div>

                        <div class="col-lg-6 text-center">
                            <div class="rv hero-glow" data-rv="zoom" style="--rv-d:200ms;">
                                <!-- Gambar buku interaktif: miring 3D mengikuti kursor, kilau cahaya, klik untuk percikan -->
                                <div class="book-stage" id="bookStage">
                                    <div class="book-tilt" id="bookTilt">
                                        <img src="<?= base_url('assets/img/tumpukan-buku.png'); ?>" alt="Koleksi Buku" class="img-fluid" draggable="false">
                                        <span class="book-glare" style="-webkit-mask-image:url('<?= base_url('assets/img/tumpukan-buku.png'); ?>'); mask-image:url('<?= base_url('assets/img/tumpukan-buku.png'); ?>');"></span>
                                    </div>
                                </div>
                                <div><span class="book-hint"><i></i>Gerakkan kursor &amp; klik tumpukan buku</span></div>
                            </div>
                        </div>
                    </section>

                    <!-- 2. FITUR LAYANAN PERPUSTAKAAN -->
                    <section id="sec-layanan" class="mb-7">
                        <div class="wm" data-wm="1" aria-hidden="true">LAYANAN</div>
                        <div class="rv text-center mb-5">
                            <h2 class="split font-serif fw-bold text-dark mb-2" style="font-size: 2.8rem;">Layanan Pustaka</h2>
                            <p class="text-muted fs-3 mb-0">Fasilitas sirkulasi dan digitalisasi terintegrasi untuk sivitas akademika.</p>
                            <span class="title-line"></span>
                        </div>
                        <div class="row g-4">
                            <div class="col-md-4 rv" data-rv="left" style="--rv-d:0ms;">
                                <div class="card glass-card hover-card h-100 p-4 border-0 text-center text-md-start">
                                    <div class="bg-blue-lt text-blue rounded-circle d-inline-flex align-items-center justify-content-center mb-4 shadow-sm" style="width:65px; height:65px;">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="30" height="30" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path d="M4 20h4l10.5 -10.5a2.828 2.828 0 1 0 -4 -4l-10.5 10.5v4" /><path d="M13.5 6.5l4 4" /></svg>
                                    </div>
                                    <h3 class="fw-bold fs-2 text-dark">Sirkulasi & Peminjaman</h3>
                                    <p class="text-muted fs-4">Sistem peminjaman, perpanjangan, dan pengembalian koleksi buku secara otomatis sesuai prodi.</p>
                                </div>
                            </div>
                            <div class="col-md-4 rv" style="--rv-d:150ms;">
                                <div class="card glass-card hover-card h-100 p-4 border-0 text-center text-md-start">
                                    <div class="bg-green-lt text-green rounded-circle d-inline-flex align-items-center justify-content-center mb-4 shadow-sm" style="width:65px; height:65px;">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="30" height="30" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path d="M4 19l16 0" /><path d="M4 15l4 -6l4 2l4 -5l4 4" /></svg>
                                    </div>
                                    <h3 class="fw-bold fs-2 text-dark">Reservasi Koleksi</h3>
                                    <p class="text-muted fs-4">Pesan koleksi buku yang sedang dipinjam terlebih dahulu agar segera disiapkan oleh petugas kami.</p>
                                </div>
                            </div>
                            <div class="col-md-4 rv" data-rv="right" style="--rv-d:300ms;">
                                <div class="card glass-card hover-card h-100 p-4 border-0 text-center text-md-start">
                                    <div class="bg-red-lt text-red rounded-circle d-inline-flex align-items-center justify-content-center mb-4 shadow-sm" style="width:65px; height:65px;">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="30" height="30" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" /><path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" /></svg>
                                    </div>
                                    <h3 class="fw-bold fs-2 text-dark">Ruang Baca Modern</h3>
                                    <p class="text-muted fs-4">Fasilitas ruang baca nyaman, pencarian literatur, dan akses internet terpadu di perpustakaan.</p>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- 3. REFERENSI PRODI -->
                    <section id="sec-prodi" class="mb-7">
                        <div class="wm" data-wm="-1" aria-hidden="true">REFERENSI</div>
                        <div class="rv text-center mb-5">
                            <h2 class="split font-serif fw-bold text-dark mb-2" style="font-size: 2.8rem;">Referensi Pustaka Fakultas</h2>
                            <p class="text-muted fs-3 mb-0">Koleksi terintegrasi dengan Program Studi unggulan terakreditasi kami.</p>
                            <span class="title-line"></span>
                        </div>
                        <div class="row row-deck row-cards justify-content-center g-4">
                            <?php foreach($prodi as $i => $p): ?>
                            <div class="col-sm-6 col-lg-4 rv" data-rv="zoom" style="--rv-d:<?= ($i % 3) * 120; ?>ms;">
                                <a href="<?= $p['link']; ?>" target="_blank" class="card glass-card hover-card border-0 p-4 h-100 text-decoration-none">
                                    <div class="card-body text-center d-flex flex-column align-items-center justify-content-center">
                                        <div class="prodi-icon-wrapper text-maroon">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="36" height="36" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><use href="#icon-<?= $p['icon']; ?>" /></svg>
                                        </div>
                                        <h3 class="fw-bold mb-2 text-dark fs-2"><?= $p['nama']; ?></h3>
                                        <div class="text-secondary fw-medium mb-3 fs-4">Jenjang <?= $p['jenjang']; ?></div>
                                        <span class="badge bg-green-lt px-4 py-2 fs-5 rounded-pill shadow-sm">Akreditasi <?= $p['akreditasi']; ?></span>
                                    </div>
                                </a>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </section>

                    <!-- 4. BERITA & PENGUMUMAN -->
                    <section id="sec-berita" class="mb-7">
                        <div class="wm" data-wm="1" aria-hidden="true">KABAR</div>
                        <div class="rv d-flex align-items-center justify-content-between mb-4">
                            <div>
                                <h2 class="split font-serif fw-bold text-dark mb-0" style="font-size: 2.8rem;">Kabar USN Papua</h2>
                                <span class="title-line left"></span>
                            </div>
                            <a href="<?= $link_utama; ?>berita" target="_blank" class="btn btn-light-custom rounded-pill shadow-sm fw-bold px-4 d-none d-sm-block">Semua Berita</a>
                        </div>
                        <div class="row g-4">
                            <?php if (empty($berita)): ?>
                            <div class="col-12"><div class="card glass-card border-0"><div class="news-empty">Belum ada kabar terbaru. Kunjungi situs utama USN Papua untuk informasi terkini.</div></div></div>
                            <?php endif; ?>
                            <?php foreach((array)$berita as $i => $b): ?>
                            <div class="col-md-4 rv" style="--rv-d:<?= ($i % 3) * 140; ?>ms;">
                                <div class="card glass-card hover-card news-card wipe-in border-0 h-100">
                                    <div class="card-body d-flex flex-column p-4">
                                        <span class="nc-bar"></span>
                                        <span class="nc-num" aria-hidden="true"><?= str_pad($i + 1, 2, '0', STR_PAD_LEFT); ?></span>
                                        <?php if ($i === 0): ?><span class="nc-new">Terbaru</span><?php endif; ?>
                                        <div class="text-maroon small fw-bold mb-3 d-flex align-items-center gap-2 bg-red-lt d-inline-flex px-2 py-1 rounded">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12z" /><path d="M16 3v4" /><path d="M8 3v4" /><path d="M4 11h16" /><path d="M11 15h1" /><path d="M12 15v3" /></svg>
                                            <?= $b['tanggal']; ?>
                                        </div>
                                        <h3 class="fw-bold text-dark fs-2 mb-3"><a href="<?= $b['link']; ?>" target="_blank" class="text-dark text-decoration-none"><?= $b['judul']; ?></a></h3>
                                        <p class="excerpt text-secondary flex-grow-1 lh-base fs-4"><?= $b['kutipan']; ?></p>
                                        <div class="mt-4 pt-3 border-top">
                                            <a href="<?= $b['link']; ?>" target="_blank" class="card-link-arrow text-maroon fw-bolder text-decoration-none d-flex align-items-center gap-1">Baca Selengkapnya <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="18" height="18" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path d="M5 12l14 0" /><path d="M13 18l6 -6" /><path d="M13 6l6 6" /></svg></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </section>

                </div>
            </div>

            <!-- FOOTER PREMIUM -->
            <footer class="footer-premium">
                <div class="container-xl">
                    <div class="row g-5">
                        <!-- Kolom Kiri: Logo & Kontak & Sosial Media -->
                        <div class="col-lg-5 col-md-12 rv" style="--rv-d:0ms;">
                            <div class="d-flex align-items-center gap-3 mb-4">
                                <div style="background: white; padding: 4px; border-radius: 50%;">
                                    <img src="<?= base_url('assets/img/logo-usp.jpg'); ?>" alt="Logo USN" style="height: 50px; border-radius: 50%;">
                                </div>
                                <h3 class="font-serif fw-bolder text-white mb-0" style="font-size: 1.6rem;">Universitas Sepuluh Nopember Papua</h3>
                            </div>

                            <div class="d-flex align-items-start gap-3 mb-3 text-light">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon text-warning flex-shrink-0" width="22" height="22" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path d="M9 11a3 3 0 1 0 6 0a3 3 0 0 0 -6 0" /><path d="M17.657 16.657l-4.243 4.243a2 2 0 0 1 -2.827 0l-4.244 -4.243a8 8 0 1 1 11.314 0z" /></svg>
                                <span><?= $alamat; ?></span>
                            </div>
                            <div class="d-flex align-items-center gap-3 mb-3 text-light">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon text-warning flex-shrink-0" width="22" height="22" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4a2 2 0 0 1 -2 2a16 16 0 0 1 -15 -15a2 2 0 0 1 2 -2" /></svg>
                                <span><?= $kontak; ?></span>
                            </div>
                            <div class="d-flex align-items-center gap-3 mb-4 text-light">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon text-white flex-shrink-0" width="22" height="22" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v9a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2z" /><path d="M3 7l9 6l9 -6" /></svg>
                                <span><?= $email; ?></span>
                            </div>

                            <div class="d-flex gap-3 mt-4">
                                <a href="https://www.facebook.com/sepnop.official" target="_blank" class="social-icon" title="Facebook">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path d="M7 10v4h3v7h4v-7h3l1 -4h-4v-2a1 1 0 0 1 1 -1h3v-4h-3a5 5 0 0 0 -5 5v2h-3" /></svg>
                                </a>
                                <a href="https://www.instagram.com/usn.papua/" target="_blank" class="social-icon" title="Instagram">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path d="M4 4m0 4a4 4 0 0 1 4 -4h8a4 4 0 0 1 4 4v8a4 4 0 0 1 -4 4h-8a4 4 0 0 1 -4 -4z" /><path d="M12 12m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" /><path d="M16.5 7.5l0 .01" /></svg>
                                </a>
                                <a href="https://www.youtube.com/@usnpapua" target="_blank" class="social-icon" title="YouTube">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path d="M2 8a4 4 0 0 1 4 -4h12a4 4 0 0 1 4 4v8a4 4 0 0 1 -4 4h-12a4 4 0 0 1 -4 -4v-8z" /><path d="M10 9l5 3l-5 3z" /></svg>
                                </a>
                                <a href="https://www.tiktok.com/@usnpapua" target="_blank" class="social-icon" title="TikTok">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path d="M9 12a4 4 0 1 0 4 4v-12a5 5 0 0 0 5 5" /></svg>
                                </a>
                            </div>
                        </div>

                        <!-- Kolom Tengah: Profil & Akademik -->
                        <div class="col-lg-3 col-6 mb-5 rv" style="--rv-d:150ms;">
                            <h4 class="footer-title">Profil & Akademik</h4>
                            <ul class="list-unstyled">
                                <li><a href="<?= $link_utama; ?>sejarah" target="_blank" class="footer-link">Sejarah Kampus</a></li>
                                <li><a href="<?= $link_utama; ?>sambutan-rektor" target="_blank" class="footer-link">Sambutan Rektor</a></li>
                                <li><a href="<?= $link_utama; ?>struktur-organisasi" target="_blank" class="footer-link">Struktur Organisasi</a></li>
                                <li><a href="<?= $link_utama; ?>visi-misi" target="_blank" class="footer-link">Visi & Misi</a></li>
                                <li><a href="<?= $link_utama; ?>kalender-akademik" target="_blank" class="footer-link">Kalender Akademik</a></li>
                                <li><a href="<?= $link_utama; ?>informasi/Pengumuman" target="_blank" class="footer-link">Papan Pengumuman</a></li>
                            </ul>
                        </div>

                        <!-- Kolom Kanan: Tautan Terkait -->
                        <div class="col-lg-4 col-6 mb-5 text-lg-end rv" style="--rv-d:300ms;">
                            <h4 class="footer-title">Tautan Terkait & Legal</h4>
                            <ul class="list-unstyled">
                                <li><a href="https://docs.google.com/forms/d/e/1FAIpQLScPLFvQa4Sns2N1Rj2Ou5sFfAYJcPDq85YG_KnpUMlaRadfVA/viewform" target="_blank" class="footer-link-right text-warning fw-bold">Pendaftaran Mahasiswa</a></li>
                                <li><a href="https://docs.google.com/forms/d/e/1FAIpQLScv1dLlEr9HWD_DkJlf12jH26jpVdd7RJ6nZicZOCnFTRBh9A/viewform" target="_blank" class="footer-link-right">Tracer Study</a></li>
                                <li><a href="https://pddikti.kemdiktisaintek.go.id/" target="_blank" class="footer-link-right">PDDIKTI Pusat</a></li>
                                <li><a href="https://sinta.kemdikbud.go.id/" target="_blank" class="footer-link-right">Jurnal SINTA</a></li>
                                <li><a href="https://www.banpt.or.id/" target="_blank" class="footer-link-right">Akreditasi BAN-PT</a></li>
                            </ul>

                            <div class="mt-5 pt-3" style="border-top: 1px solid rgba(255,255,255,0.1);">
                                <p class="small mb-1 text-light">&copy; <?= date('Y'); ?> USN Papua. Hak Cipta Dilindungi.</p>
                                <p class="small text-secondary mb-0">SK Pendirian: <?= $sk_pendirian; ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <!-- Ikon SVG Definitions -->
    <svg style="display: none;">
        <symbol id="icon-device-laptop" viewBox="0 0 24 24"><path d="M3 19l18 0" /><path d="M5 6m0 1a1 1 0 0 1 1 -1h12a1 1 0 0 1 1 1v8a1 1 0 0 1 -1 1h-12a1 1 0 0 1 -1 -1z" /></symbol>
        <symbol id="icon-database" viewBox="0 0 24 24"><path d="M12 6m-8 0a8 3 0 1 0 16 0a8 3 0 1 0 -16 0" /><path d="M4 6v6a8 3 0 0 0 16 0v-6" /><path d="M4 12v6a8 3 0 0 0 16 0v-6" /></symbol>
        <symbol id="icon-scale" viewBox="0 0 24 24"><path d="M7 20l10 0" /><path d="M6 6l6 -1l6 1" /><path d="M12 3l0 17" /><path d="M9 12l-3 -6l-3 6a3 3 0 0 0 6 0" /><path d="M21 12l-3 -6l-3 6a3 3 0 0 0 6 0" /></symbol>
        <symbol id="icon-briefcase" viewBox="0 0 24 24"><path d="M3 7m0 2a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v9a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2z" /><path d="M8 7v-2a2 2 0 0 1 2 -2h4a2 2 0 0 1 2 2v2" /><path d="M12 12l0 .01" /><path d="M3 13a20 20 0 0 0 18 0" /></symbol>
        <symbol id="icon-leaf" viewBox="0 0 24 24"><path d="M5 21c.5 -4.5 2.5 -8 7 -10" /><path d="M9 18c6.218 0 10.5 -3.288 11 -12v-2h-4.014c-9 0 -11.986 4 -12 9c0 1 0 3 2 5h3z" /></symbol>
        <!-- Ikon menu navbar -->
        <symbol id="icon-arrow-right" viewBox="0 0 24 24"><path d="M5 12l14 0" /><path d="M13 18l6 -6" /><path d="M13 6l6 6" /></symbol>
        <symbol id="icon-history" viewBox="0 0 24 24"><path d="M12 8l0 4l2 2" /><path d="M3.05 11a9 9 0 1 1 .5 4m-.5 5v-5h5" /></symbol>
        <symbol id="icon-microphone" viewBox="0 0 24 24"><path d="M9 2m0 3a3 3 0 0 1 3 -3h0a3 3 0 0 1 3 3v5a3 3 0 0 1 -3 3h0a3 3 0 0 1 -3 -3z" /><path d="M5 10a7 7 0 0 0 14 0" /><path d="M8 21l8 0" /><path d="M12 17l0 4" /></symbol>
        <symbol id="icon-sitemap" viewBox="0 0 24 24"><path d="M3 15m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v2a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" /><path d="M15 15m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v2a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" /><path d="M9 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v2a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" /><path d="M6 15v-1a2 2 0 0 1 2 -2h8a2 2 0 0 1 2 2v1" /><path d="M12 9l0 3" /></symbol>
        <symbol id="icon-target" viewBox="0 0 24 24"><path d="M12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" /><path d="M12 12m-5 0a5 5 0 1 0 10 0a5 5 0 1 0 -10 0" /><path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" /></symbol>
        <symbol id="icon-music" viewBox="0 0 24 24"><path d="M3 17a3 3 0 1 0 6 0a3 3 0 0 0 -6 0" /><path d="M13 17a3 3 0 1 0 6 0a3 3 0 0 0 -6 0" /><path d="M9 17v-13h10v13" /><path d="M9 8h10" /></symbol>
        <symbol id="icon-calendar" viewBox="0 0 24 24"><path d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12z" /><path d="M16 3v4" /><path d="M8 3v4" /><path d="M4 11h16" /></symbol>
        <symbol id="icon-users" viewBox="0 0 24 24"><path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" /><path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" /><path d="M16 3.13a4 4 0 0 1 0 7.75" /><path d="M21 21v-2a4 4 0 0 0 -3 -3.85" /></symbol>
        <symbol id="icon-chart" viewBox="0 0 24 24"><path d="M3 3v18h18" /><path d="M7 14l4 -4l4 4l5 -6" /></symbol>
        <symbol id="icon-news" viewBox="0 0 24 24"><path d="M16 6h3a1 1 0 0 1 1 1v11a2 2 0 0 1 -4 0v-13a1 1 0 0 0 -1 -1h-10a1 1 0 0 0 -1 1v12a3 3 0 0 0 3 3h11" /><path d="M8 8l4 0" /><path d="M8 12l4 0" /><path d="M8 16l4 0" /></symbol>
        <symbol id="icon-flag" viewBox="0 0 24 24"><path d="M5 5a5 5 0 0 1 7 0a5 5 0 0 0 7 0v9a5 5 0 0 1 -7 0a5 5 0 0 0 -7 0v-9z" /><path d="M5 21v-7" /></symbol>
        <symbol id="icon-bell" viewBox="0 0 24 24"><path d="M10 5a2 2 0 1 1 4 0a7 7 0 0 1 4 6v3a4 4 0 0 0 2 3h-16a4 4 0 0 0 2 -3v-3a7 7 0 0 1 4 -6" /><path d="M9 17v1a3 3 0 0 0 6 0v-1" /></symbol>
        <symbol id="icon-photo" viewBox="0 0 24 24"><path d="M15 8h.01" /><path d="M3 6a3 3 0 0 1 3 -3h12a3 3 0 0 1 3 3v12a3 3 0 0 1 -3 3h-12a3 3 0 0 1 -3 -3v-12z" /><path d="M3 16l5 -5c.928 -.893 2.072 -.893 3 0l5 5" /><path d="M14 14l1 -1c.928 -.893 2.072 -.893 3 0l3 3" /></symbol>
    </svg>

    <script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta19/dist/js/tabler.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.3/dist/sweetalert2.all.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/alertify.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>

    <script>
        /* ===================== WALLPAPER PARTIKEL (TIDAK DIUBAH) ===================== */
        particlesJS("particles-js", {
            "particles": { "number": { "value": 35, "density": { "enable": true, "value_area": 1000 } }, "color": { "value": "#800000" }, "shape": { "type": "circle" }, "opacity": { "value": 0.1, "random": false }, "size": { "value": 4, "random": true }, "line_linked": { "enable": true, "distance": 200, "color": "#FFD700", "opacity": 0.2, "width": 1.2 }, "move": { "enable": true, "speed": 1.2, "direction": "none" } },
            "interactivity": { "detect_on": "window", "events": { "onhover": { "enable": true, "mode": "grab" } }, "modes": { "grab": { "distance": 250, "line_linked": { "opacity": 0.4 } } } }
        });

        (function () {
            const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const $ = (s, r) => (r || document).querySelector(s);
            const $$ = (s, r) => Array.from((r || document).querySelectorAll(s));

            /* ===================== 1. JUDUL: PECAH PER KATA ===================== */
            $$('.split').forEach(h => {
                const words = h.textContent.trim().split(/\s+/);
                h.setAttribute('aria-label', words.join(' '));
                h.innerHTML = words.map((w, i) =>
                    '<span class="w" aria-hidden="true"><span style="transition-delay:' + (i * 80 + 150) + 'ms">' + w + '</span></span>'
                ).join(' ');
            });

            /* ===================== 2. REVEAL SADAR-ARAH ===================== */
            const rvEls = $$('.rv');
            rvEls.forEach(el => { el.dataset.from = 'bottom'; });
            const revealIO = new IntersectionObserver(entries => {
                entries.forEach(en => {
                    const el = en.target;
                    if (en.isIntersecting) {
                        el.classList.add('in');
                    } else {
                        el.dataset.from = en.boundingClientRect.top < 0 ? 'top' : 'bottom';
                        el.classList.remove('in');
                    }
                });
            }, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' });
            rvEls.forEach(el => revealIO.observe(el));

            /* ===================== 3. DOT NAVIGASI (SCROLL-SPY) ===================== */
            const dots = $$('#sectionDots a');
            const spyIO = new IntersectionObserver(entries => {
                entries.forEach(en => {
                    if (en.isIntersecting) {
                        dots.forEach(d => d.classList.toggle('active', d.getAttribute('href') === '#' + en.target.id));
                    }
                });
            }, { rootMargin: '-45% 0px -45% 0px' });
            ['sec-hero', 'sec-layanan', 'sec-prodi', 'sec-berita'].forEach(id => { const s = document.getElementById(id); if (s) spyIO.observe(s); });

            /* ===================== 4. HANDLER SCROLL TERPADU ===================== */
            const bar = $('#scrollIndicator');
            const nav = $('#main-navbar');
            const menu = $('#navbar-menu');
            const hero = $('#sec-hero');
            const hint = $('#scrollHint');
            const backTop = $('#backTop');
            const backBar = $('#backTopBar');
            const wms = $$('.wm');
            const CIRC = 144.5;
            let lastY = window.scrollY, ticking = false;

            function update() {
                const y = window.scrollY;
                const vh = window.innerHeight;
                const max = Math.max(document.documentElement.scrollHeight - vh, 1);
                const prog = Math.min(y / max, 1);

                bar.style.width = (prog * 100) + '%';
                backBar.style.strokeDashoffset = CIRC * (1 - prog);
                backTop.classList.toggle('show', y > 500);
                hint.classList.toggle('hide', y > 80);

                // Navbar: mengecil saat di-scroll, sembunyi saat turun, muncul saat naik
                nav.classList.toggle('navbar-scrolled', y > 50);
                const menuOpen = menu && menu.classList.contains('show');
                const ddOpen = !!$('.dropdown-menu.show');
                if (y > lastY + 6 && y > 220 && !menuOpen && !ddOpen) nav.classList.add('nav-hidden');
                else if (y < lastY - 6 || y < 120 || menuOpen) nav.classList.remove('nav-hidden');

                if (!reduce) {
                    // Hero memudar halus mengikuti scroll
                    if (hero) {
                        const p = Math.min(y / (vh * 0.85), 1);
                        hero.style.opacity = String(1 - p * 0.85);
                        hero.style.transform = 'scale(' + (1 - p * 0.05) + ')';
                    }
                    // Teks outline raksasa bergeser horizontal mengikuti scroll
                    wms.forEach(w => {
                        const r = w.parentElement.getBoundingClientRect();
                        const p = Math.min(Math.max((vh - r.top) / (vh + r.height), 0), 1);
                        const dir = parseInt(w.dataset.wm, 10) || 1;
                        w.style.setProperty('--wx', ((p - 0.5) * -260 * dir) + 'px');
                    });
                }

                lastY = y;
                ticking = false;
            }
            window.addEventListener('scroll', () => { if (!ticking) { ticking = true; requestAnimationFrame(update); } }, { passive: true });
            window.addEventListener('resize', update);
            window.addEventListener('load', update);
            update();

            backTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' }));

            /* ===================== 5. NAVBAR: GLIDER MENU ===================== */
            const ul = $('#navbar-menu .navbar-nav');
            const glider = $('#navGlider');
            if (ul && glider) {
                const moveTo = li => {
                    if (window.innerWidth < 992) return;
                    const first = glider.style.opacity !== '1';
                    if (first) glider.style.transition = 'opacity .3s ease';
                    glider.style.width = li.offsetWidth + 'px';
                    glider.style.transform = 'translate(' + li.offsetLeft + 'px, -50%)';
                    glider.style.opacity = '1';
                    if (first) { void glider.offsetWidth; glider.style.transition = ''; }
                };
                $$('.nav-item', ul).forEach(li => li.addEventListener('mouseenter', () => moveTo(li)));
                ul.addEventListener('mouseleave', () => { glider.style.opacity = '0'; });
            }

            /* ===================== 6. SOROT CAHAYA PADA KARTU ===================== */
            $$('.hover-card').forEach(card => {
                card.addEventListener('pointermove', e => {
                    const r = card.getBoundingClientRect();
                    card.style.setProperty('--mx', (e.clientX - r.left) + 'px');
                    card.style.setProperty('--my', (e.clientY - r.top) + 'px');
                });
            });

            /* ===================== 7. GAMBAR BUKU INTERAKTIF ===================== */
            const stage = $('#bookStage');
            const tilt = $('#bookTilt');
            if (stage && tilt) {
                let rafId = 0;
                const colors = ['#FFD700', '#FFC107', '#800000', '#c0392b', '#ffffff'];

                function track(e) {
                    const r = stage.getBoundingClientRect();
                    const px = Math.min(Math.max((e.clientX - r.left) / r.width, 0), 1);
                    const py = Math.min(Math.max((e.clientY - r.top) / r.height, 0), 1);
                    cancelAnimationFrame(rafId);
                    rafId = requestAnimationFrame(() => {
                        tilt.style.setProperty('--ry', ((px - 0.5) * 26) + 'deg');
                        tilt.style.setProperty('--rx', ((0.5 - py) * 20) + 'deg');
                        tilt.style.setProperty('--sx', ((0.5 - px) * 30));
                        tilt.style.setProperty('--sy', ((0.5 - py) * 24));
                        tilt.style.setProperty('--gx', (px * 100) + '%');
                        tilt.style.setProperty('--gy', (py * 100) + '%');
                    });
                }
                function reset() {
                    cancelAnimationFrame(rafId);
                    tilt.classList.remove('active');
                    stage.classList.remove('pressed');
                    ['--rx', '--ry', '--sx', '--sy', '--sc'].forEach(k => tilt.style.removeProperty(k));
                }
                function burst(e) {
                    const r = stage.getBoundingClientRect();
                    const x = e.clientX - r.left, y = e.clientY - r.top;
                    const ring = document.createElement('i');
                    ring.className = 'ripple';
                    ring.style.setProperty('--x', x + 'px'); ring.style.setProperty('--y', y + 'px');
                    stage.appendChild(ring);
                    setTimeout(() => ring.remove(), 950);
                    for (let i = 0; i < 16; i++) {
                        const s = document.createElement('i');
                        const a = Math.random() * Math.PI * 2, d = 50 + Math.random() * 110;
                        s.className = 'spark';
                        s.style.setProperty('--x', x + 'px'); s.style.setProperty('--y', y + 'px');
                        s.style.setProperty('--dx', (Math.cos(a) * d) + 'px'); s.style.setProperty('--dy', (Math.sin(a) * d) + 'px');
                        s.style.setProperty('--s', (4 + Math.random() * 8) + 'px');
                        s.style.setProperty('--c', colors[(Math.random() * colors.length) | 0]);
                        stage.appendChild(s);
                        setTimeout(() => s.remove(), 1000);
                    }
                }

                if (!reduce) {
                    stage.addEventListener('pointerenter', () => tilt.classList.add('active'));
                    stage.addEventListener('pointermove', track);
                    stage.addEventListener('pointerleave', reset);
                    stage.addEventListener('pointercancel', reset);
                    stage.addEventListener('pointerdown', e => { tilt.classList.add('active'); stage.classList.add('pressed'); tilt.style.setProperty('--sc', '0.96'); track(e); });
                    stage.addEventListener('pointerup', () => {
                        stage.classList.remove('pressed');
                        tilt.style.setProperty('--sc', '1.05');
                        setTimeout(() => tilt.style.setProperty('--sc', '1'), 160);
                    });
                }
                stage.addEventListener('click', burst);
            }
        })();

        /* ===================== ALERT & LOADING ===================== */
        function loginAlert() {
            Swal.fire({
                title: '<span style="color:#800000; font-family:\'Playfair Display\', serif; font-size:2.2rem; font-weight:bold;">Otentikasi Sistem</span>',
                html: 'Akses Portal Akademik menggunakan NIM/NIP Anda secara aman.',
                icon: 'info', showCancelButton: true, confirmButtonColor: '#800000', cancelButtonColor: '#e2e8f0',
                confirmButtonText: '<span style="font-weight:700;">Ke Halaman Login</span>', cancelButtonText: '<span style="color:#475569; font-weight:700;">Tutup</span>',
                background: 'rgba(255,255,255,0.98)', backdrop: `rgba(15, 23, 42, 0.8)`, customClass: { popup: 'swal-premium-glass', confirmButton: 'swal-btn-maroon' }
            }).then((result) => { if (result.isConfirmed) window.location.href = '<?= base_url('login'); ?>'; });
        }

        function aturanAlert() { Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 6000, timerProgressBar: true }).fire({ icon: 'info', title: 'Info Perpustakaan: Pinjam maks <?= $aturan['maks_pinjam']; ?> buku (<?=$aturan['maks_hari']; ?> hari). Denda Rp<?= number_format($aturan['denda'],0,',','.'); ?>/hari.' }); }

        /* ===================== LOADING SCREEN KATALOG ===================== */
        let katalogBusy = false, ldStopParticles = null, ldTimer = 0, ldRaf = 0;
        const LD_MSGS = [
            [0,  "Menghubungkan ke database..."],
            [16, "Memeriksa ketersediaan rak..."],
            [38, "Mengambil sampul dan metadata buku..."],
            [62, "Menyusun koleksi per program studi..."],
            [84, "Menyiapkan antarmuka..."]
        ];
        const LD_TIPS = [
            "Membaca 20 menit sehari membuka wawasan baru.",
            "Gunakan kata kunci judul atau penulis untuk menemukan buku lebih cepat.",
            "Koleksi yang sedang dipinjam bisa direservasi terlebih dahulu.",
            "Kembalikan buku tepat waktu agar terhindar dari denda.",
            "Buku adalah jendela dunia, mari buka satu hari ini."
        ];

        function ldParticles(canvas) {
            const ctx = canvas.getContext('2d');
            const dpr = Math.min(window.devicePixelRatio || 1, 2);
            let w = 0, h = 0, raf = 0, dots = [];
            function size() { w = canvas.clientWidth; h = canvas.clientHeight; canvas.width = w * dpr; canvas.height = h * dpr; ctx.setTransform(dpr, 0, 0, dpr, 0, 0); }
            function mk(initial) { return { x: Math.random() * w, y: initial ? Math.random() * h : h + 10, r: 1 + Math.random() * 2.6, v: .25 + Math.random() * .9, a: .2 + Math.random() * .6, p: Math.random() * 6.28, s: .004 + Math.random() * .012 }; }
            size();
            const n = Math.min(70, Math.max(24, Math.floor(w / 18)));
            for (let i = 0; i < n; i++) dots.push(mk(true));
            function draw() {
                ctx.clearRect(0, 0, w, h);
                for (const d of dots) {
                    d.y -= d.v; d.p += d.s; d.x += Math.sin(d.p) * .35;
                    if (d.y < -10) Object.assign(d, mk(false));
                    ctx.beginPath(); ctx.arc(d.x, d.y, d.r, 0, 6.283);
                    ctx.fillStyle = 'rgba(255,215,0,' + (d.a * (.6 + .4 * Math.sin(d.p * 3))) + ')';
                    ctx.shadowColor = 'rgba(255,215,0,.8)'; ctx.shadowBlur = 10; ctx.fill();
                }
                raf = requestAnimationFrame(draw);
            }
            window.addEventListener('resize', size);
            draw();
            return function stop() { cancelAnimationFrame(raf); window.removeEventListener('resize', size); ctx.clearRect(0, 0, w, h); };
        }

        function ldReset() {
            const loader = document.getElementById('game-loader');
            cancelAnimationFrame(ldRaf); clearInterval(ldTimer);
            if (ldStopParticles) { ldStopParticles(); ldStopParticles = null; }
            loader.classList.remove('active', 'leaving', 'done');
            loader.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
            katalogBusy = false;
        }
        // Tombol "kembali" browser: tutup loader bila halaman dipulihkan dari cache
        window.addEventListener('pageshow', function (e) { if (e.persisted) ldReset(); });

        function goToKatalog(event) {
            event.preventDefault();
            if (katalogBusy) return;
            katalogBusy = true;
            const targetUrl = event.currentTarget.href;
            const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            const $id = id => document.getElementById(id);
            const loader = $id('game-loader'), fill = $id('loaderFill'), status = $id('loaderStatus');
            const pctEl = $id('ldPct'), prog = $id('ldProg'), orbit = $id('ldOrbit'), tipEl = $id('ldTip');
            const CIRC = 578, MIN = reduce ? 700 : 2600, MAX = 9000;

            loader.classList.remove('leaving', 'done');
            loader.classList.add('active');
            loader.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
            if (!reduce) ldStopParticles = ldParticles($id('ldCanvas'));

            // Muat halaman katalog di latar belakang agar benar-benar siap saat dibuka
            let ready = false;
            fetch(targetUrl, { credentials: 'same-origin' }).then(() => { ready = true; }).catch(() => { ready = true; });

            // Tips bergantian
            let tipI = Math.floor(Math.random() * LD_TIPS.length);
            tipEl.textContent = LD_TIPS[tipI];
            ldTimer = setInterval(() => {
                tipEl.classList.add('swap');
                setTimeout(() => { tipI = (tipI + 1) % LD_TIPS.length; tipEl.textContent = LD_TIPS[tipI]; tipEl.classList.remove('swap'); }, 350);
            }, 2200);

            function paint(p) {
                pctEl.textContent = Math.round(p);
                prog.style.strokeDashoffset = CIRC * (1 - p / 100);
                fill.style.width = p + '%';
                orbit.style.transform = 'rotate(' + (p * 3.6) + 'deg)';
                let msg = LD_MSGS[0][1];
                for (const m of LD_MSGS) { if (p >= m[0]) msg = m[1]; }
                if (status.textContent !== msg && !loader.classList.contains('done')) status.textContent = msg;
            }

            function finish() {
                clearInterval(ldTimer);
                loader.classList.add('done');
                status.textContent = 'Siap! Selamat membaca.';
                setTimeout(() => loader.classList.add('leaving'), reduce ? 100 : 550);
                setTimeout(() => { window.location.href = targetUrl; }, reduce ? 300 : 1450);
            }

            const t0 = performance.now();
            let shown = 0, last = t0;
            function frame(now) {
                const dt = Math.min((now - last) / 1000, .1); last = now;
                const el = now - t0;
                let target = (1 - Math.pow(1 - Math.min(el / MIN, 1), 2.2)) * 90;
                if (el > MIN) target = 90 + 6 * (1 - Math.exp(-(el - MIN) / 3000));
                if ((ready && el >= MIN) || el >= MAX) target = 100;
                shown += (target - shown) * (1 - Math.exp(-dt * (target === 100 ? 9 : 5)));
                if (target === 100 && shown > 99.6) shown = 100;
                paint(shown);
                if (shown >= 100) finish(); else ldRaf = requestAnimationFrame(frame);
            }
            paint(0);
            ldRaf = requestAnimationFrame(frame);
        }
    </script>
    <style>
        .swal-premium-glass { border-radius: 24px !important; background: rgba(255, 255, 255, 0.98) !important; backdrop-filter: blur(20px) !important; box-shadow: 0 30px 60px rgba(0,0,0,0.15) !important; border: 1px solid rgba(255,255,255,0.8) !important; }
        .swal-btn-maroon { box-shadow: 0 4px 15px rgba(128,0,0,0.2) !important; border-radius: 50px !important; padding: 12px 30px !important; }
        .swal2-cancel { border-radius: 50px !important; padding: 12px 30px !important; }
    </style>
</body>
</html>

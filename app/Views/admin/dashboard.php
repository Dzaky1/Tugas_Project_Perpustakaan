<?php
// Data hanya dibaca dari variabel controller (tidak ada query di view).
$namaUser   = $username ?? session('username') ?? 'Administrator';
$totalBuku  = (int) ($total_buku ?? 0);
$totalFisik = (int) ($total_fisik ?? 0);
$totalAnggt = (int) ($total_anggota ?? 0);
$totalPinj  = (int) ($total_dipinjam ?? 0);
$persenPinj = $totalFisik > 0 ? min(100, (int) round($totalPinj / $totalFisik * 100)) : 0;

$stat = [
    ['label' => 'Judul Buku',      'val' => $totalBuku,  'url' => 'admin/buku',     'hint' => 'Kelola data buku',
     'icon' => '<path d="M3 19a9 9 0 0 1 9 0a9 9 0 0 1 9 0" /><path d="M3 6a9 9 0 0 1 9 0a9 9 0 0 1 9 0" /><line x1="3" y1="6" x2="3" y2="19" /><line x1="12" y1="6" x2="12" y2="19" /><line x1="21" y1="6" x2="21" y2="19" />'],
    ['label' => 'Eksemplar Fisik', 'val' => $totalFisik, 'url' => 'admin/buku',     'hint' => 'Lihat stok eksemplar',
     'icon' => '<path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" /><path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />'],
    ['label' => 'Anggota Aktif',   'val' => $totalAnggt, 'url' => 'admin/anggota',  'hint' => 'Kelola keanggotaan',
     'icon' => '<path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" /><path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" /><path d="M16 3.13a4 4 0 0 1 0 7.75" /><path d="M21 21v-2a4 4 0 0 0 -3 -3.85" />'],
    ['label' => 'Buku Dipinjam',   'val' => $totalPinj,  'url' => 'admin/sirkulasi', 'hint' => $persenPinj . '% eksemplar sedang keluar', 'bar' => $persenPinj,
     'icon' => '<path d="M4 20h4l10.5 -10.5a2.828 2.828 0 1 0 -4 -4l-10.5 10.5v4" /><path d="M13.5 6.5l4 4" />'],
];
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge"/>
    <title><?= esc($title ?? 'Dashboard Admin'); ?> - <?= esc($universitas ?? 'USN Papua'); ?></title>

    <!-- Pace.js (Progress Bar Pemuatan) -->
    <script src="https://cdn.jsdelivr.net/npm/pace-js@1.2.4/pace.min.js"></script>

    <!-- Tabler Core CSS -->
    <link href="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta19/dist/css/tabler.min.css" rel="stylesheet"/>

    <!-- AOS Scroll Animations -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- SweetAlert2 & AlertifyJS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.3/dist/sweetalert2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/alertify.min.css"/>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">

    <style>
        :root {
            --usn-maroon: #8B0000;
            --usn-maroon-dark: #4A0000;
            --usn-gold: #FFD700;
            --usn-gold-glow: rgba(255, 215, 0, 0.5);
            --usn-dark: #0f172a;
            --bg-color: #f8fafc;
        }

        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--bg-color); overflow-x: hidden; }
        .font-serif { font-family: 'Playfair Display', serif; }

        /* =======================================================
           3. PRELOADER: cincin progres nyata + status + tirai keluar
           ======================================================= */
        #custom-preloader {
            position: fixed; inset: 0; z-index: 999999; color: #fff;
            display: flex; flex-direction: column; justify-content: center; align-items: center; gap: 6px;
            background: radial-gradient(circle at 50% 35%, #2a0000 0%, #0f172a 62%, #050810 100%);
            clip-path: inset(0 0 0 0);
            transition: clip-path .95s cubic-bezier(.77, 0, .18, 1), visibility 0s .95s;
        }
        body.loaded #custom-preloader { clip-path: inset(0 0 100% 0); visibility: hidden; }
        #custom-preloader::before {
            content: ''; position: absolute; inset: 0; opacity: .5;
            background-image: linear-gradient(rgba(255,215,0,.06) 1px, transparent 1px), linear-gradient(90deg, rgba(255,215,0,.06) 1px, transparent 1px);
            background-size: 46px 46px;
            -webkit-mask: radial-gradient(circle at 50% 45%, #000 0%, transparent 70%); mask: radial-gradient(circle at 50% 45%, #000 0%, transparent 70%);
        }
        .pl-ring { position: relative; width: 150px; height: 150px; display: grid; place-items: center; margin-bottom: 14px; }
        .pl-ring svg { position: absolute; inset: 0; transform: rotate(-90deg); overflow: visible; }
        .pl-ring circle { fill: none; stroke-width: 4; }
        .pl-ring .t { stroke: rgba(255,255,255,.1); }
        .pl-ring .p { stroke: var(--usn-gold); stroke-linecap: round; filter: drop-shadow(0 0 8px rgba(255,215,0,.8)); }
        .pl-ring img { width: 104px; height: 104px; border-radius: 50%; object-fit: cover; background: #fff; border: 3px solid var(--usn-gold); box-shadow: 0 0 40px rgba(255,215,0,.35); animation: plBreath 2.2s ease-in-out infinite; }
        @keyframes plBreath { 50% { transform: scale(1.05); box-shadow: 0 0 60px rgba(255,215,0,.6); } }
        .preloader-brand { position: relative; font-family: 'Playfair Display', serif; font-size: 2.2rem; font-weight: 700; letter-spacing: .04em; animation: pulseGlow 1.6s infinite alternate; }
        @keyframes pulseGlow { 0% { text-shadow: 0 0 10px rgba(255,215,0,.2); } 100% { text-shadow: 0 0 26px rgba(255,215,0,.85); } }
        .pl-pct { position: relative; font-weight: 800; font-size: 1.05rem; color: var(--usn-gold); letter-spacing: .12em; font-variant-numeric: tabular-nums; }
        .pl-status { position: relative; font-size: .85rem; color: rgba(255,255,255,.65); font-weight: 600; min-height: 1.3em; }

        /* =======================================================
           4. BACKGROUND INTERAKTIF PARTICLES & ORBS
           ======================================================= */
        #particles-js { position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; z-index: -2; background-color: var(--bg-color); }
        .bg-abstract-orbs { position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; z-index: -1; overflow: hidden; pointer-events: none; }
        .bg-abstract-orbs::before, .bg-abstract-orbs::after { content: ''; position: absolute; border-radius: 50%; filter: blur(120px); opacity: 0.15; animation: floatObj 25s infinite alternate ease-in-out; }
        .bg-abstract-orbs::before { width: 500px; height: 500px; background: var(--usn-gold); top: -100px; right: -100px; }
        .bg-abstract-orbs::after { width: 600px; height: 600px; background: var(--usn-maroon); bottom: -200px; left: -100px; animation-delay: -12s; }
        @keyframes floatObj { 0% { transform: translate(0, 0) scale(1); } 100% { transform: translate(50px, 80px) scale(1.15); } }

        /* =======================================================
           NAVBAR ULTRA PREMIUM - GLASSMORPHISM & GLOW UNDERLINE
           ======================================================= */
        .navbar-floating {
            margin: 1.5rem auto;
            max-width: 95%;
            border-radius: 100px;
            background: linear-gradient(135deg, rgba(139, 0, 0, 0.88) 0%, rgba(74, 0, 0, 0.95) 100%);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 215, 0, 0.25);
            box-shadow: 0 20px 40px rgba(74, 0, 0, 0.3), inset 0 1px 0 rgba(255, 255, 255, 0.2);
            padding: 0.5rem 1.75rem;
            z-index: 1030;
            transition: all 0.5s cubic-bezier(0.165, 0.84, 0.44, 1);
        }
        .navbar-floating.navbar-scrolled {
            margin: 0.5rem auto; max-width: 98%; padding: 0.4rem 1.5rem;
            background: rgba(74, 0, 0, 0.98); box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);
        }

        .navbar-brand img {
            height: 48px; width: 48px; object-fit: cover; border-radius: 50%;
            box-shadow: 0 0 15px var(--usn-gold-glow); border: 2px solid var(--usn-gold);
            transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .navbar-brand:hover img { transform: scale(1.12) rotate(8deg); }
        .brand-title { color: #ffffff; font-family: 'Playfair Display', serif; font-weight: 800; font-size: 1.3rem; letter-spacing: 0.5px; }
        .brand-subtitle { color: var(--usn-gold); font-family: 'Plus Jakarta Sans', sans-serif; font-size: 0.7rem; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; }

        .nav-link {
            position: relative; font-weight: 600; font-size: 0.95rem;
            padding: 0.6rem 1.2rem !important; margin: 0 0.15rem;
            color: rgba(255, 255, 255, 0.8) !important; background: transparent !important; transition: all 0.3s ease;
        }
        .nav-link-icon { color: rgba(255, 215, 0, 0.7); transition: all 0.3s ease; margin-right: 6px; }
        .nav-link:hover, .nav-item.show .nav-link { color: #ffffff !important; transform: translateY(-2px); text-shadow: 0 0 12px rgba(255,255,255,0.6); }
        .nav-link:hover .nav-link-icon { color: var(--usn-gold); transform: scale(1.1); }
        .nav-item.active .nav-link { color: var(--usn-gold) !important; font-weight: 700; text-shadow: 0 0 12px var(--usn-gold-glow); }
        .nav-item.active .nav-link-icon { color: var(--usn-gold); }
        .nav-link::after {
            content: ''; position: absolute; bottom: 2px; left: 50%; transform: translateX(-50%);
            width: 0; height: 3px; background: var(--usn-gold); border-radius: 3px;
            transition: all 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55); box-shadow: 0 0 10px var(--usn-gold); opacity: 0;
        }
        .nav-item.active .nav-link::after { width: 45px; opacity: 1; }
        .nav-link:hover::after { width: 25px; opacity: 0.6; background: #fff; }

        .nav-search-box {
            position: relative; display: flex; align-items: center;
            background: rgba(255, 255, 255, 0.95); border-radius: 50px; padding: 0.35rem 1.1rem;
            margin-right: 1.25rem; box-shadow: inset 0 2px 4px rgba(0,0,0,0.06);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .nav-search-box:focus-within { box-shadow: 0 0 0 3px rgba(255, 215, 0, 0.4), 0 0 20px var(--usn-gold-glow); transform: scale(1.03); }
        .nav-search-box input { width: 140px; border: none; background: transparent; font-weight: 600; outline: none; font-size: 0.85rem; color: var(--usn-dark); transition: width 0.4s ease; }
        .nav-search-box:focus-within input { width: 200px; }
        .nav-search-btn { background: transparent; border: none; color: var(--usn-maroon); padding: 0; margin-left: 6px; transition: transform 0.3s; }
        .nav-search-box:focus-within .nav-search-btn { transform: scale(1.2) rotate(15deg); color: var(--usn-maroon-dark); }

        .profile-trigger { border: 2.5px solid var(--usn-gold); background: #fff !important; color: var(--usn-maroon) !important; transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
        .profile-trigger:hover { box-shadow: 0 0 25px var(--usn-gold-glow); transform: scale(1.1) rotate(5deg); }
        .navbar-floating .nav-link.profile-trigger {
            box-sizing: border-box; width: 44px; height: 44px; min-width: 44px; min-height: 44px;
            flex: 0 0 44px; padding: 0 !important; position: relative; overflow: hidden; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
        }
        .navbar-floating .nav-link.profile-trigger::after { display: none; }
        .profile-trigger .profile-avatar-photo { position: absolute; inset: 0; display: block; width: 100%; height: 100%; max-width: none; object-fit: cover; object-position: center; border-radius: 50%; }
        .profile-trigger .profile-avatar-initial { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; font-weight: 800; color: var(--usn-dark); line-height: 1; }

        .dropdown-menu {
            background: rgba(255, 255, 255, 0.98); backdrop-filter: blur(20px);
            border-radius: 16px; border: 1px solid rgba(0,0,0,0.08);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15); padding: 0.6rem; margin-top: 18px;
            animation: slideDown 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        @keyframes slideDown { 0% { opacity: 0; transform: translateY(-20px) scale(0.95); } 100% { opacity: 1; transform: translateY(0) scale(1); } }
        .dropdown-item { font-weight: 600; border-radius: 10px; padding: 0.65rem 1rem; color: var(--usn-dark); transition: all 0.3s; }
        .dropdown-item:hover { background: rgba(139, 0, 0, 0.06); color: var(--usn-maroon); transform: translateX(8px); }

        /* =======================================================
           KONTEN DASHBOARD
           ======================================================= */
        .dash-chip { display: inline-flex; align-items: center; gap: .55rem; background: #fff; border: 1px solid #eef2f6; border-radius: 50px; padding: .5rem 1.1rem; font-weight: 700; color: #475569; box-shadow: 0 6px 18px rgba(15,23,42,.05); }
        .dash-chip b { color: var(--usn-maroon); font-variant-numeric: tabular-nums; }
        .dash-greet { display: inline-flex; align-items: center; gap: .5rem; font-weight: 700; color: var(--usn-maroon); font-size: .95rem; letter-spacing: .02em; margin-bottom: .35rem; }
        .dash-greet::before { content: ''; width: 26px; height: 3px; border-radius: 3px; background: linear-gradient(90deg, var(--usn-maroon), var(--usn-gold)); }

        /* Kartu statistik */
        .stat-card {
            display: block; position: relative; overflow: hidden; color: inherit; height: 100%;
            background: rgba(255,255,255,0.88); backdrop-filter: blur(15px); border: 1px solid rgba(255,255,255,0.9); border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.04); padding: 1.9rem 1.9rem 1.5rem; transform-style: preserve-3d;
            transition: box-shadow .4s ease;
        }
        .stat-card:hover { color: inherit; box-shadow: 0 24px 50px rgba(139,0,0,.13); }
        .stat-card::before { content: ''; position: absolute; top: 0; left: 0; width: 6px; height: 100%; background: linear-gradient(180deg, var(--usn-maroon), var(--usn-gold)); z-index: 2; }
        .stat-card::after { content: ''; position: absolute; inset: 0; background: linear-gradient(115deg, transparent 35%, rgba(255,215,0,.16) 50%, transparent 65%); transform: translateX(-120%); transition: transform .9s ease; pointer-events: none; }
        .stat-card:hover::after { transform: translateX(120%); }
        .stat-card .d-flex { transform: translateZ(30px); }
        .stat-icon { width: 65px; height: 65px; flex: 0 0 65px; border-radius: 16px; display: flex; align-items: center; justify-content: center; background: rgba(139,0,0,0.05); color: var(--usn-maroon); border: 1px solid rgba(139,0,0,0.05); transition: all 0.5s ease; }
        .stat-card:hover .stat-icon { transform: rotateY(180deg); background: var(--usn-maroon); color: #fff; box-shadow: 0 10px 20px rgba(139,0,0,0.3); }
        .stat-go { color: var(--usn-maroon); opacity: 0; transform: translateX(-8px); transition: all .4s ease; }
        .stat-card:hover .stat-go { opacity: 1; transform: none; }
        .stat-hint { position: relative; margin-top: 1.05rem; padding-top: .8rem; border-top: 1px dashed rgba(15,23,42,.1); font-size: .8rem; font-weight: 700; color: #64748b; transform: translateZ(20px); }
        .stat-bar { height: 7px; margin-top: .75rem; border-radius: 7px; background: rgba(139,0,0,.08); overflow: hidden; transform: translateZ(20px); }
        .stat-bar i { display: block; height: 100%; width: 0; border-radius: 7px; background: linear-gradient(90deg, var(--usn-maroon), var(--usn-gold)); transition: width 1.6s cubic-bezier(.2,.8,.2,1) .5s; }
        .aos-animate .stat-bar i { width: var(--w, 0%); }

        /* Menu cepat */
        .quick-menu-card {
            background: linear-gradient(135deg, var(--usn-maroon) 0%, var(--usn-maroon-dark) 100%);
            border-radius: 24px; padding: 3rem 3.5rem; color: white; position: relative; overflow: hidden;
            box-shadow: 0 25px 50px rgba(139,0,0,0.3); transform-style: preserve-3d; margin-top: 1rem;
        }
        .quick-menu-card > div { transform: translateZ(40px); }
        .quick-menu-card::before { content: ''; position: absolute; top: -50%; right: -10%; width: 400px; height: 400px; background: radial-gradient(circle, rgba(255,215,0,0.15) 0%, transparent 70%); border-radius: 50%; pointer-events: none; animation: qmDrift 9s ease-in-out infinite alternate; }
        .quick-menu-card::after { content: ''; position: absolute; inset: 0; background: linear-gradient(115deg, transparent 40%, rgba(255,255,255,.07) 50%, transparent 60%); background-size: 250% 100%; animation: qmSheen 6s linear infinite; pointer-events: none; }
        @keyframes qmDrift { to { transform: translate(-60px, 40px) scale(1.2); } }
        @keyframes qmSheen { from { background-position: 150% 0; } to { background-position: -100% 0; } }

        .btn-gold { background: var(--usn-gold); color: var(--usn-dark); font-weight: 800; border: none; box-shadow: 0 10px 25px rgba(255,215,0,0.3); transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
        .btn-gold:hover { background: #ffffff; color: var(--usn-maroon); box-shadow: 0 15px 35px rgba(255,255,255,0.5); }
        .btn-soft { background: #fff; color: var(--usn-maroon); font-weight: 800; border: 0; box-shadow: 0 8px 22px rgba(0,0,0,.15); transition: all .4s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
        .btn-soft:hover { background: var(--usn-gold); color: var(--usn-dark); }

        @media (max-width: 767.98px) { .quick-menu-card { padding: 2rem 1.4rem; } .quick-menu-card h3 { font-size: 2rem !important; } .pl-ring { transform: scale(.85); } }
    </style>
    <?= view('admin/_fx_head'); ?>
</head>
<body class="antialiased">
    <?= view('admin/_fx_top'); ?>

    <!-- 3. Preloader Eksklusif -->
    <div id="custom-preloader" role="status" aria-live="polite">
        <div class="pl-ring">
            <svg viewBox="0 0 120 120" aria-hidden="true"><circle class="t" cx="60" cy="60" r="56"/><circle class="p" id="plRing" cx="60" cy="60" r="56"/></svg>
            <img src="<?= base_url('assets/img/logo-usp.jpg'); ?>" alt="" onerror="this.style.display='none'">
        </div>
        <div class="preloader-brand">USN PAPUA</div>
        <div class="pl-pct"><span id="plPct">0</span>%</div>
        <div class="pl-status" id="plStatus">Menghubungkan ke server…</div>
    </div>

    <!-- 4. Background Interaktif -->
    <div id="particles-js"></div>
    <div class="bg-abstract-orbs" aria-hidden="true"></div>

    <div class="page">
        <?= view('admin/_navbar', ['username' => $username ?? session('username'), 'role' => $role ?? session('role'), 'fotoProfilAda' => $fotoProfilAda ?? false]); ?>

        <div class="page-wrapper pt-4">
            <div class="page-body">
                <div class="container-xl">

                    <!-- Header Konten -->
                    <div class="row align-items-center mb-5 g-3">
                        <div class="col" data-aos="fade-right" data-aos-duration="1000">
                            <div class="dash-greet" id="fxGreet">Selamat datang, <?= esc($namaUser); ?></div>
                            <h2 class="page-title font-serif fw-bold text-dark mb-1" style="font-size: 2.6rem;" data-split>Ringkasan Sistem</h2>
                            <div class="text-secondary fs-3 fw-medium">Pemantauan aktivitas literasi sivitas akademika <?= esc($universitas ?? 'USN Papua'); ?>.</div>
                        </div>
                        <div class="col-auto d-none d-md-block" data-aos="zoom-in-left" data-aos-duration="1200" data-aos-delay="200">
                            <div class="d-flex flex-column align-items-end gap-2">
                                <div class="dash-chip fs-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="22" height="22" viewBox="0 0 24 24" stroke-width="2.5" stroke="#8B0000" fill="none"><path d="M4 5m0 2a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2z" /><path d="M16 3l0 4" /><path d="M8 3l0 4" /><path d="M4 11l16 0" /><path d="M8 15h2v2h-2z" /></svg>
                                    <span id="fxDate"><?= date('d F Y') ?></span>
                                </div>
                                <div class="dash-chip">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2.5" stroke="#8B0000" fill="none"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/></svg>
                                    <b id="fxClock">--:--:--</b>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- KOTAK STATISTIK (DATABASE) -->
                    <div class="row row-cards mb-5">
                        <?php foreach ($stat as $i => $s): ?>
                        <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-duration="800" data-aos-delay="<?= 100 + $i * 150; ?>">
                            <a href="<?= esc(perpus_nav_url(base_url($s['url'])), 'attr'); ?>" class="stat-card tilt-card text-decoration-none" data-fx-label="<?= esc(mb_strtoupper('Membuka ' . $s['label']), 'attr'); ?>">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="stat-icon"><svg xmlns="http://www.w3.org/2000/svg" class="icon" width="30" height="30" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><?= $s['icon']; ?></svg></div>
                                    <div class="flex-grow-1">
                                        <div class="text-secondary fw-bold text-uppercase fs-5"><?= esc($s['label']); ?></div>
                                        <div class="fs-1 fw-bolder text-dark lh-1 mt-1"><span data-count="<?= (int) $s['val']; ?>"><?= number_format($s['val'], 0, ',', '.'); ?></span></div>
                                    </div>
                                    <span class="stat-go" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M13 6l6 6-6 6"/></svg></span>
                                </div>
                                <?php if (isset($s['bar'])): ?>
                                    <div class="stat-bar" role="progressbar" aria-valuenow="<?= (int) $s['bar']; ?>" aria-valuemin="0" aria-valuemax="100"><i style="--w: <?= (int) $s['bar']; ?>%"></i></div>
                                <?php endif; ?>
                                <div class="stat-hint"><?= esc($s['hint']); ?></div>
                            </a>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- MENU CEPAT PUSTAKAWAN -->
                    <div class="row" data-aos="zoom-in" data-aos-duration="1200" data-aos-delay="300">
                        <div class="col-lg-12">
                            <div class="quick-menu-card d-flex flex-column flex-md-row align-items-center justify-content-between gap-4 tilt-card">
                                <div class="position-relative z-1 text-center text-md-start">
                                    <h3 class="font-serif fw-bolder mb-2" style="font-size: 2.8rem; text-shadow: 0 4px 10px rgba(0,0,0,0.3);">Akses Pintas Pustakawan</h3>
                                    <p class="fs-3 mb-0 opacity-75">Mulai dari anggota yang dilayani, atau langsung catat peminjaman dan pengembalian.</p>
                                </div>
                                <div class="d-flex flex-wrap justify-content-center gap-4 position-relative z-1 mt-3 mt-md-0">
                                    <a href="<?= esc(perpus_nav_url(base_url('admin/anggota')), 'attr'); ?>" class="btn btn-soft btn-lg px-5 py-3 rounded-pill fx-magnet fx-ripple text-decoration-none fs-4" data-fx-label="MEMBUKA DATA ANGGOTA">Layani Anggota</a>
                                    <a href="<?= esc(perpus_nav_url(base_url('admin/sirkulasi/pinjam')), 'attr'); ?>" class="btn btn-gold btn-lg px-5 py-3 rounded-pill text-decoration-none fs-4 fx-magnet" data-fx-label="MENYIAPKAN PEMINJAMAN">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" fill="none"><path d="M12 5l0 14" /><path d="M5 12l14 0" /></svg>
                                        Catat Peminjaman
                                    </a>
                                    <a href="<?= esc(perpus_nav_url(base_url('admin/sirkulasi/kembali')), 'attr'); ?>" class="btn btn-soft btn-lg px-5 py-3 rounded-pill text-decoration-none fs-4 fx-magnet fx-ripple" data-fx-label="MENYIAPKAN PENGEMBALIAN">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" fill="none"><path d="M4 19l16 0" /><path d="M4 15l4 -6l4 2l4 -5l4 4" /></svg>
                                        Catat Pengembalian
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <footer class="footer footer-transparent d-print-none mt-auto py-5 border-top-0">
                <div class="container-xl text-center text-secondary fs-4 fw-medium" style="position: relative; z-index: 10;">
                    &copy; <?= date('Y'); ?> <?= esc($universitas ?? 'Universitas Sepuluh Nopember Papua'); ?>. Hak Cipta Dilindungi.
                    <div class="fs-5 mt-1 opacity-75">Tekan <kbd>?</kbd> untuk pintasan papan ketik</div>
                </div>
            </footer>
        </div>
    </div>

    <!-- Scripts Framework & Plugin -->
    <script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta19/dist/js/tabler.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-tilt/1.8.1/vanilla-tilt.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.3/dist/sweetalert2.all.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/alertify.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>

    <!-- Efek bersama: progres, transisi, notifikasi, 3D, kursor, logout, pintasan -->
    <?= view('admin/_fx_body', ['fxFlash' => true]); ?>

    <script>
    (function () {
        var D = document, W = window;
        var RM = !!(W.matchMedia && W.matchMedia('(prefers-reduced-motion: reduce)').matches);
        var NAMA = <?= json_encode((string) $namaUser, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
        function $(s) { return D.querySelector(s); }

        /* 3. Preloader: cincin progres, hitungan persen, status bertahap */
        var ring = $('#plRing'), pctEl = $('#plPct'), stEl = $('#plStatus');
        var C = 2 * Math.PI * 56, pct = 0, target = 10, loaded = D.readyState === 'complete', done = false, t0 = Date.now();
        ring.style.strokeDasharray = C; ring.style.strokeDashoffset = C;
        var MSG = [[0, 'Menghubungkan ke server…'], [35, 'Memuat statistik perpustakaan…'], [65, 'Menyiapkan antarmuka…'], [90, 'Hampir siap…'], [100, 'Selamat datang!']];
        function finish() {
            if (done) return; done = true;
            D.body.classList.add('loaded');
            setTimeout(function () { D.dispatchEvent(new Event('fx:ready')); }, 380);
        }
        W.addEventListener('load', function () { loaded = true; });
        var creep = setInterval(function () { if (!loaded) target = Math.min(88, target + 3 + Math.random() * 5); }, 260);
        (function frame() {
            if (loaded && Date.now() - t0 > 900) target = 100;
            pct += (target - pct) * 0.09;
            if (target >= 100 && pct > 99.4) pct = 100;
            ring.style.strokeDashoffset = C * (1 - pct / 100);
            pctEl.textContent = Math.round(pct);
            for (var i = MSG.length - 1; i >= 0; i--) { if (pct >= MSG[i][0]) { if (stEl.textContent !== MSG[i][1]) stEl.textContent = MSG[i][1]; break; } }
            if (pct < 100) requestAnimationFrame(frame); else { clearInterval(creep); setTimeout(finish, 350); }
        })();
        if (D.documentElement.classList.contains('fx-skip-pre')) { clearInterval(creep); finish(); }
        setTimeout(finish, 9000); /* pengaman bila ada library CDN yang lambat */

        /* Judul dipecah per kata (animasi naik) */
        var $$ = function (s) { return Array.prototype.slice.call(D.querySelectorAll(s)); };
        $$('[data-split]').forEach(function (el) {
            var words = el.textContent.trim().split(/\s+/);
            el.setAttribute('aria-label', words.join(' '));
            el.innerHTML = words.map(function (w, i) { return '<span class="sw" aria-hidden="true"><span style="--i:' + i + '">' + w.replace(/[&<>]/g, '') + '</span></span>'; }).join(' ');
        });

        /* Jam & tanggal langsung (bahasa Indonesia) */
        var clk = $('#fxClock'), dt = $('#fxDate');
        function tick() {
            var d = new Date();
            if (clk) clk.textContent = d.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' }).replace(/\./g, ':');
            if (dt) dt.textContent = d.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
        }
        tick(); setInterval(tick, 1000);

        /* Saat siap: sapaan, judul naik, notifikasi selamat datang */
        W.fxOnReady(function () {
            $$('[data-split]').forEach(function (el) { el.classList.add('split-on'); });
            var h = new Date().getHours();
            var sal = h < 11 ? 'Selamat pagi' : h < 15 ? 'Selamat siang' : h < 18 ? 'Selamat sore' : 'Selamat malam';
            var g = $('#fxGreet'); if (g) g.textContent = sal + ', ' + NAMA;
            var sudah = null; try { sudah = sessionStorage.getItem('fxGreet'); sessionStorage.setItem('fxGreet', '1'); } catch (e) {}
            if (!sudah && W.fxNotify) setTimeout(function () { W.fxNotify('success', sal + ', ' + NAMA + '. Sistem berhasil disinkronisasi.'); }, 900);
        });

        /* 1. Animasi scroll (AOS): berulang saat scroll naik/turun */
        if (W.AOS) AOS.init({ once: false, mirror: false, offset: 40, duration: 1000, easing: 'ease-out-cubic', disable: RM });

        /* 4. Particles interaktif (hover = tarik garis, klik = tambah partikel) */
        if (typeof W.particlesJS === 'function') W.particlesJS('particles-js', {
            particles: {
                number: { value: 45, density: { enable: true, value_area: 800 } },
                color: { value: ['#FFD700', '#8B0000', '#ffffff'] },
                shape: { type: 'circle' },
                opacity: { value: 0.35, random: true, anim: { enable: true, speed: 1, opacity_min: 0.1, sync: false } },
                size: { value: 4, random: true },
                line_linked: { enable: true, distance: 160, color: '#FFD700', opacity: 0.15, width: 1 },
                move: { enable: true, speed: 1.5, direction: 'none', random: true, straight: false, out_mode: 'out', bounce: false }
            },
            interactivity: {
                detect_on: 'window',
                events: { onhover: { enable: true, mode: 'grab' }, onclick: { enable: true, mode: 'push' }, resize: true },
                modes: { grab: { distance: 250, line_linked: { opacity: 0.4 } }, push: { particles_nb: 3 } }
            },
            retina_detect: true
        });
    })();
    </script>
</body>
</html>
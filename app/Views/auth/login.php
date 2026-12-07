<?php
/**
 * app/Views/auth/login.php
 * Halaman otentikasi - Perpustakaan USN Papua (CodeIgniter 4 + Tabler)
 */
$flashError   = session()->getFlashdata('error');
$flashSuccess = session()->getFlashdata('success');
$flashErrors  = session()->getFlashdata('errors'); // array dari validator (opsional)
$univ         = $universitas ?? 'USN Papua';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge"/>
    <meta name="theme-color" content="#800000"/>
    <meta name="robots" content="noindex, nofollow"/>
    <title><?= esc($title ?? 'Otentikasi'); ?> - <?= esc($univ); ?></title>

    <!-- Preconnect untuk mempercepat pemuatan CDN & font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>

    <!-- Pace.js (versi dikunci, tidak lagi @latest) -->
    <script src="https://cdn.jsdelivr.net/npm/pace-js@1.2.4/pace.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/pace-js@1.2.4/themes/yellow/pace-theme-minimal.css">

    <!-- Tabler Core CSS -->
    <link href="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta19/dist/css/tabler.min.css" rel="stylesheet"/>
    <!-- AOS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">

    <style>
        :root {
            --usn-maroon: #800000;
            --usn-maroon-dark: #5a0000;
            --usn-gold: #FFD700;
            --usn-dark: #0b1120;
            --bg-color: #f8fafc;
            --ease-out: cubic-bezier(0.25, 1, 0.5, 1);
        }

        *, *::before, *::after { box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            background-color: var(--bg-color);
            margin: 0;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }
        .font-serif { font-family: 'Playfair Display', Georgia, serif; }

        /* Skip link (aksesibilitas) */
        .skip-link {
            position: absolute; left: 12px; top: -60px; z-index: 100;
            background: var(--usn-maroon); color: #fff; padding: 10px 18px;
            border-radius: 10px; font-weight: 700; text-decoration: none;
            transition: top .2s ease;
        }
        .skip-link:focus { top: 12px; color: #fff; }

        :focus-visible { outline: 3px solid rgba(255, 215, 0, .9); outline-offset: 3px; }

        /* ---------- Layout ---------- */
        .login-container { display: flex; min-height: 100vh; min-height: 100dvh; width: 100%; }

        /* ---------- Sisi kiri: branding ---------- */
        .login-brand {
            flex: 1.05;
            background: linear-gradient(135deg, var(--usn-dark) 0%, #1e293b 100%);
            color: #fff;
            display: flex; flex-direction: column; justify-content: center;
            padding: clamp(2rem, 5vw, 4.5rem);
            padding-top: 6.5rem;   /* ruang untuk tombol Kembali agar tidak menimpa logo */
            position: relative; overflow: hidden; isolation: isolate;
        }
        #particles-js-left { position: absolute; inset: 0; z-index: -1; }

        .login-brand::before {
            content: ''; position: absolute; top: -20%; right: -10%; width: 520px; height: 520px;
            background: radial-gradient(circle, rgba(128,0,0,.55) 0%, transparent 70%);
            border-radius: 50%; filter: blur(40px); z-index: -1;
            animation: pulseGlow 6s ease-in-out infinite alternate;
        }
        .login-brand::after {
            content: ''; position: absolute; bottom: -20%; left: -10%; width: 420px; height: 420px;
            background: radial-gradient(circle, rgba(255,215,0,.2) 0%, transparent 70%);
            border-radius: 50%; filter: blur(40px); z-index: -1;
        }
        @keyframes pulseGlow {
            from { transform: scale(1); opacity: .8; }
            to   { transform: scale(1.12); opacity: 1; }
        }

        .brand-content { position: relative; max-width: 600px; margin: 0 auto; width: 100%; }

        .logo-wrapper {
            background: #fff; padding: 10px; border-radius: 50%;
            box-shadow: 0 10px 30px rgba(0,0,0,.55);
            display: inline-flex; align-items: center; justify-content: center;
            border: 3px solid var(--usn-gold);
            transition: transform .4s cubic-bezier(.175,.885,.32,1.275), box-shadow .4s ease;
        }
        .logo-wrapper:hover { transform: scale(1.08) rotate(5deg); box-shadow: 0 15px 40px rgba(255,215,0,.3); }
        .logo-wrapper img { height: 80px; width: 80px; object-fit: cover; border-radius: 50%; display: block; }

        .brand-title {
            font-size: clamp(2.4rem, 4.6vw, 4rem); line-height: 1.12;
            text-shadow: 0 4px 25px rgba(0,0,0,.5);
        }
        .brand-title .accent {
            background: linear-gradient(90deg, #FFD700, #ffec8a, #FFD700);
            -webkit-background-clip: text; background-clip: text; color: transparent;
        }
        .brand-desc { font-size: clamp(1.05rem, 1.6vw, 1.3rem); line-height: 1.75; max-width: 500px; color: rgba(255,255,255,.82); }

        .feature-chip {
            display: inline-flex; align-items: center; gap: 10px;
            padding: 10px 18px; border-radius: 50px;
            background: rgba(255,255,255,.07); border: 1px solid rgba(255,255,255,.14);
            backdrop-filter: blur(8px); font-weight: 600; font-size: 1rem; color: #f1f5f9;
        }
        .feature-chip svg { color: #4ade80; flex-shrink: 0; }

        .brand-footer { margin-top: 3rem; font-size: .85rem; color: rgba(255,255,255,.5); }

        /* ---------- Sisi kanan: form ---------- */
        .login-form-area {
            flex: 1; display: flex; align-items: center; justify-content: center;
            padding: 2rem; position: relative; overflow: hidden;
            background-color: var(--bg-color);
            background-image: radial-gradient(circle at top right, rgba(128,0,0,.05), transparent 60%);
        }
        .ornament-right {
            position: absolute; bottom: 0; right: 0; padding: 2rem; opacity: .45; pointer-events: none;
            animation: floatOrnament 8s ease-in-out infinite;
        }
        @keyframes floatOrnament {
            0%, 100% { transform: translateY(0) rotate(0); }
            50% { transform: translateY(-15px) rotate(2deg); }
        }

        .glass-form-card {
            width: 100%; max-width: 480px; position: relative; z-index: 10;
            background: rgba(255,255,255,.98);
            border-radius: 24px; padding: clamp(2rem, 4vw, 3.5rem) clamp(1.5rem, 3.5vw, 3rem);
            box-shadow: 0 25px 60px rgba(0,0,0,.08), 0 2px 6px rgba(0,0,0,.03);
            border: 1px solid #fff;
        }
        .glass-form-card::before {
            content: ''; position: absolute; top: 0; left: 50%; transform: translateX(-50%);
            width: 90px; height: 5px; border-radius: 0 0 8px 8px;
            background: linear-gradient(90deg, var(--usn-maroon), var(--usn-gold));
        }

        .form-title { font-size: clamp(1.9rem, 3vw, 2.5rem); }

        /* Alert */
        .alert-usn {
            display: flex; gap: 12px; align-items: flex-start;
            padding: 14px 16px; border-radius: 14px; font-weight: 600; font-size: .95rem;
            margin-bottom: 1.5rem; animation: shake .45s ease;
        }
        .alert-usn.danger  { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
        .alert-usn.success { background: #f0fdf4; color: #166534; border: 1px solid #bbf7d0; animation: none; }
        .alert-usn ul { margin: 4px 0 0; padding-left: 18px; font-weight: 500; }
        @keyframes shake {
            20%, 60% { transform: translateX(-6px); }
            40%, 80% { transform: translateX(6px); }
        }

        /* Input */
        .form-label { font-weight: 700; color: #1e293b; margin-bottom: 8px; font-size: .98rem; }
        .field { position: relative; }
        .field .field-icon {
            position: absolute; left: 18px; top: 50%; transform: translateY(-50%);
            color: #94a3b8; pointer-events: none; transition: color .25s ease; display: flex;
        }
        .field:focus-within .field-icon { color: var(--usn-maroon); }

        .custom-input {
            width: 100%; background-color: #f1f5f9; border: 2px solid transparent; border-radius: 14px;
            padding: 14px 18px 14px 52px; font-size: 1.02rem; font-weight: 600; color: var(--usn-dark);
            transition: background-color .25s ease, border-color .25s ease, box-shadow .25s ease;
            box-shadow: inset 0 2px 5px rgba(0,0,0,.02);
        }
        .custom-input:hover { background-color: #e9eef5; }
        .custom-input:focus {
            background-color: #fff; border-color: var(--usn-maroon);
            box-shadow: 0 0 0 4px rgba(128,0,0,.1); outline: none;
        }
        .custom-input::placeholder { color: #94a3b8; font-weight: 400; }
        .custom-input.has-toggle { padding-right: 54px; }

        .toggle-pass {
            position: absolute; right: 8px; top: 50%; transform: translateY(-50%);
            border: 0; background: transparent; color: #64748b; padding: 8px; border-radius: 10px;
            display: flex; cursor: pointer; transition: background-color .2s, color .2s;
        }
        .toggle-pass:hover { background: rgba(128,0,0,.07); color: var(--usn-maroon); }

        .caps-warning {
            display: none; align-items: center; gap: 6px; margin-top: 8px;
            font-size: .85rem; font-weight: 600; color: #b45309;
        }
        .caps-warning.show { display: flex; }

        .forgot-link { color: var(--usn-maroon); font-weight: 700; font-size: .9rem; text-decoration: none; }
        .forgot-link:hover { text-decoration: underline; color: var(--usn-maroon-dark); }

        /* Checkbox */
        .remember { display: flex; align-items: center; gap: 10px; cursor: pointer; user-select: none; }
        .remember input { width: 1.15rem; height: 1.15rem; accent-color: var(--usn-maroon); cursor: pointer; margin: 0; }

        /* Tombol */
        .btn-login {
            position: relative; overflow: hidden; width: 100%;
            background: linear-gradient(135deg, var(--usn-maroon) 0%, var(--usn-maroon-dark) 100%);
            color: #fff; font-weight: 800; font-size: 1.1rem; letter-spacing: .4px;
            padding: 15px; border-radius: 14px; border: 0; margin-top: 8px;
            box-shadow: 0 10px 25px rgba(128,0,0,.25);
            transition: transform .3s var(--ease-out), box-shadow .3s var(--ease-out), color .2s;
        }
        .btn-login::after {
            content: ''; position: absolute; inset: 0;
            background: linear-gradient(120deg, transparent 30%, rgba(255,255,255,.22) 50%, transparent 70%);
            transform: translateX(-120%); transition: transform .7s var(--ease-out);
        }
        .btn-login:hover:not(:disabled) { transform: translateY(-3px); box-shadow: 0 15px 35px rgba(128,0,0,.35); color: var(--usn-gold); }
        .btn-login:hover:not(:disabled)::after { transform: translateX(120%); }
        .btn-login:active:not(:disabled) { transform: translateY(-1px); }
        .btn-login:disabled { opacity: .85; cursor: wait; }
        .btn-login .spinner {
            display: none; width: 22px; height: 22px; border-radius: 50%;
            border: 3px solid rgba(255,255,255,.35); border-top-color: #fff;
            animation: spin .7s linear infinite;
        }
        .btn-login.loading .spinner { display: inline-block; }
        .btn-login.loading .btn-icon { display: none; }
        @keyframes spin { to { transform: rotate(360deg); } }

        .divider { display: flex; align-items: center; gap: 14px; color: #94a3b8; font-size: .85rem; font-weight: 600; margin: 1.6rem 0 1rem; }
        .divider::before, .divider::after { content: ''; flex: 1; height: 1px; background: #e2e8f0; }

        .btn-guest {
            display: flex; align-items: center; justify-content: center; gap: 8px;
            padding: 12px 16px; border-radius: 14px; font-weight: 700; text-decoration: none;
            color: #475569; border: 2px solid #e2e8f0; background: #fff;
            transition: all .25s ease;
        }
        .btn-guest:hover { color: var(--usn-maroon); border-color: rgba(128,0,0,.35); background: rgba(128,0,0,.04); transform: translateY(-2px); }

        /* Tombol kembali ke beranda (selalu terlihat) */
        .btn-back {
            position: fixed; top: 22px; left: 24px; z-index: 50; isolation: isolate; overflow: hidden;
            display: inline-flex; align-items: center; gap: 12px;
            padding: 7px 18px 7px 7px; border-radius: 60px;
            background: rgba(255,255,255,.95); color: var(--usn-dark);
            text-decoration: none; white-space: nowrap; -webkit-tap-highlight-color: transparent;
            backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);
            box-shadow: 0 12px 30px rgba(0,0,0,.22);
            transition: color .4s ease, box-shadow .4s ease, transform .25s var(--ease-out);
            animation: bbRing 2.2s ease-out 1.2s 3;
        }
        @keyframes bbRing {
            0%   { box-shadow: 0 0 0 0 rgba(255,215,0,.75), 0 12px 30px rgba(0,0,0,.22); }
            100% { box-shadow: 0 0 0 20px rgba(255,215,0,0), 0 12px 30px rgba(0,0,0,.22); }
        }
        /* Bingkai emas-maroon yang mengalir */
        .btn-back::before {
            content: ''; position: absolute; inset: 0; border-radius: inherit; padding: 2px; z-index: 3; pointer-events: none;
            background: linear-gradient(120deg, #FFD700, #800000, #FFD700, #800000); background-size: 300% 100%;
            -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0); -webkit-mask-composite: xor;
            mask: linear-gradient(#000 0 0) content-box exclude, linear-gradient(#000 0 0);
            animation: bbFlow 6s linear infinite;
        }
        @keyframes bbFlow { from { background-position: 0% 0; } to { background-position: 300% 0; } }
        /* Kilau yang menyapu saat hover */
        .btn-back::after {
            content: ''; position: absolute; top: 0; left: -70%; width: 45%; height: 100%; z-index: 2; pointer-events: none;
            background: linear-gradient(100deg, transparent, rgba(255,255,255,.55), transparent); transform: skewX(-20deg);
            transition: left .8s var(--ease-out);
        }
        .btn-back:hover::after { left: 130%; }
        /* Lingkaran maroon yang membesar memenuhi tombol */
        .btn-back .bb-fill {
            position: absolute; left: 7px; top: 7px; width: 36px; height: 36px; border-radius: 50%; z-index: -1;
            background: linear-gradient(135deg, var(--usn-maroon), var(--usn-maroon-dark));
            transition: transform .7s var(--ease-out);
        }
        .btn-back:hover .bb-fill, .btn-back:focus-visible .bb-fill { transform: scale(12); }
        /* Ikon panah: keluar kiri, masuk lagi dari kanan */
        .btn-back .bb-ic {
            position: relative; width: 36px; height: 36px; flex: 0 0 36px; border-radius: 50%; overflow: hidden;
            display: grid; place-items: center; color: var(--usn-gold);
            transition: background-color .35s ease, color .35s ease, box-shadow .35s ease;
        }
        .btn-back .bb-ic svg { position: absolute; transition: transform .5s var(--ease-out); }
        .btn-back .bb-ic .a2 { transform: translateX(150%); }
        .btn-back:hover .bb-ic, .btn-back:focus-visible .bb-ic { background: var(--usn-gold); color: var(--usn-maroon-dark); box-shadow: 0 0 0 4px rgba(255,215,0,.28); }
        .btn-back:hover .bb-ic .a1, .btn-back:focus-visible .bb-ic .a1 { transform: translateX(-150%); }
        .btn-back:hover .bb-ic .a2, .btn-back:focus-visible .bb-ic .a2 { transform: translateX(0); }
        /* Teks dua baris */
        .btn-back .bb-txt { display: flex; flex-direction: column; line-height: 1.15; }
        .btn-back .bb-txt small { font-size: .6rem; font-weight: 800; letter-spacing: 2.2px; text-transform: uppercase; color: #b8860b; transition: color .4s ease; }
        .btn-back .bb-txt b { font-size: .98rem; font-weight: 800; letter-spacing: .2px; }
        .btn-back .bb-kbd {
            margin-left: 4px; padding: 2px 8px; border-radius: 8px; font-family: ui-monospace, Menlo, monospace;
            font-size: .68rem; font-weight: 800; color: #94a3b8; border: 1px solid #e2e8f0; border-bottom-width: 2px; background: #f8fafc;
            transition: color .4s ease, background-color .4s ease, border-color .4s ease;
        }
        .btn-back:hover, .btn-back:focus-visible { color: #fff; animation: none; box-shadow: 0 0 0 5px rgba(255,215,0,.3), 0 16px 38px rgba(128,0,0,.35); }
        .btn-back:hover .bb-txt small, .btn-back:focus-visible .bb-txt small { color: var(--usn-gold); }
        .btn-back:hover .bb-kbd, .btn-back:focus-visible .bb-kbd { color: var(--usn-gold); background: rgba(255,255,255,.1); border-color: rgba(255,215,0,.5); }
        .btn-back:active { transform: scale(.97); }
        /* Riak saat diklik */
        .btn-back .bb-rip {
            position: absolute; width: 20px; height: 20px; border-radius: 50%; z-index: 1; pointer-events: none;
            background: rgba(255,215,0,.55); transform: translate(-50%, -50%) scale(0); animation: bbRip .7s ease-out forwards;
        }
        @keyframes bbRip { to { transform: translate(-50%, -50%) scale(16); opacity: 0; } }

        /* Tirai transisi saat kembali ke beranda */
        #leaveWipe {
            position: fixed; inset: 0; z-index: 99997; pointer-events: none; display: grid; place-items: center; color: #fff;
            background: radial-gradient(circle at var(--cx, 50%) var(--cy, 50%), #fffef8 0%, #fff3c4 55%, #FFD700 100%);
            clip-path: circle(0% at var(--cx, 50%) var(--cy, 50%)); transition: clip-path .8s cubic-bezier(.7, 0, .2, 1);
        }
        #leaveWipe.go { clip-path: circle(150% at var(--cx, 50%) var(--cy, 50%)); pointer-events: auto; }
        #leaveWipe .lw-in { display: flex; flex-direction: column; align-items: center; gap: 14px; opacity: 0; transition: opacity .4s ease .35s; }
        #leaveWipe.go .lw-in { opacity: 1; }
        #leaveWipe img { width: 84px; height: 84px; border-radius: 50%; background: #fff; padding: 5px; border: 3px solid var(--usn-gold); box-shadow: 0 18px 40px rgba(128,0,0,.25); }
        #leaveWipe b { font-weight: 800; letter-spacing: .3em; font-size: .85rem; color: var(--usn-maroon); }

        /* ---------- Doodle latar belakang (ikon akademik) ---------- */
        .bg-doodles { position: absolute; inset: 0; z-index: 0; pointer-events: none; overflow: hidden; }
        .doodle {
            position: absolute; fill: none; stroke: currentColor; stroke-width: 1.3;
            stroke-linecap: round; stroke-linejoin: round;
            transform: rotate(var(--r, 0deg));
            animation: doodleFloat var(--d, 9s) ease-in-out var(--delay, 0s) infinite;
        }
        .doodle.maroon { color: rgba(128, 0, 0, .16); }
        .doodle.gold   { color: rgba(201, 150, 0, .30); }
        .doodle.slate  { color: rgba(30, 41, 59, .12); }
        @keyframes doodleFloat {
            0%, 100% { transform: translateY(0) rotate(var(--r, 0deg)); }
            50%      { transform: translateY(-18px) rotate(calc(var(--r, 0deg) + 6deg)); }
        }

        /* ---------- Responsif ---------- */
        @media (max-width: 991.98px) {
            .login-container { flex-direction: column; }
            .login-brand { flex: 0 0 auto; padding: 5.5rem 1.5rem 3.5rem; text-align: center; }
            .brand-content { display: flex; flex-direction: column; align-items: center; }
            .brand-desc, .brand-footer, .feature-list { display: none !important; }
            .logo-wrapper img { height: 64px; width: 64px; }
            .login-form-area { padding: 0 1.25rem 2.5rem; margin-top: -2rem; align-items: flex-start; }
            .btn-back { top: 12px; left: 12px; font-size: .85rem; }
        }
        @media (max-width: 991.98px) { .btn-back .bb-kbd { display: none; } }
        @media (max-width: 420px) { .btn-back .bb-txt small { display: none; } .btn-back { padding-right: 16px; } }
        @media (hover: none) { .btn-back .bb-kbd { display: none; } }

        /* Hormati preferensi gerak berkurang */
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
            #particles-js-left { display: none; }
        }

        .pace .pace-progress { background: var(--usn-gold); height: 4px; }
    </style>
</head>
<body>
    <a href="#form-login" class="skip-link">Lewati ke formulir login</a>

    <!-- Tombol kembali ke beranda (index) -->
    <a href="<?= base_url('/'); ?>" class="btn-back" id="btnBack" data-aos="fade-right" data-aos-delay="300" aria-label="Kembali ke beranda" title="Kembali ke beranda (Esc)">
        <span class="bb-fill" aria-hidden="true"></span>
        <span class="bb-ic" aria-hidden="true">
            <svg class="a1" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" stroke-width="2.8" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l14 0"/><path d="M5 12l6 6"/><path d="M5 12l6 -6"/></svg>
            <svg class="a2" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" stroke-width="2.8" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l14 0"/><path d="M5 12l6 6"/><path d="M5 12l6 -6"/></svg>
        </span>
        <span class="bb-txt"><small>Kembali ke</small><b>Beranda</b></span>
        <kbd class="bb-kbd" aria-hidden="true">Esc</kbd>
    </a>

    <div id="leaveWipe" aria-hidden="true">
        <div class="lw-in">
            <img src="<?= base_url('assets/img/logo-usp.jpg'); ?>" alt="">
            <b>MENUJU BERANDA</b>
        </div>
    </div>

    <div class="login-container">

        <!-- ================= KIRI: BRANDING ================= -->
        <aside class="login-brand" aria-label="Informasi perpustakaan">
            <div id="particles-js-left" aria-hidden="true"></div>

            <div class="brand-content" data-aos="fade-right" data-aos-duration="1100">
                <a href="<?= base_url('/'); ?>" class="d-inline-block text-decoration-none mb-4 mb-lg-5" aria-label="Kembali ke beranda">
                    <span class="logo-wrapper">
                        <img src="<?= base_url('assets/img/logo-usp.jpg'); ?>" alt="Logo <?= esc($univ); ?>" width="80" height="80">
                    </span>
                </a>

                <h1 class="font-serif fw-bold mb-4 brand-title">
                    Portal Akses<br><span class="accent">Sivitas Akademika</span>
                </h1>

                <p class="brand-desc mb-5">
                    Sistem informasi terintegrasi Perpustakaan <?= esc($univ); ?>.
                    Jelajahi literatur, reservasi, dan sirkulasi dalam satu genggaman.
                </p>

                <div class="feature-list d-flex flex-wrap gap-3">
                    <span class="feature-chip">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5l10 -10"/></svg>
                        Akses Jurnal Nasional
                    </span>
                    <span class="feature-chip">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5l10 -10"/></svg>
                        Manajemen Sirkulasi
                    </span>
                    <span class="feature-chip">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5l10 -10"/></svg>
                        Reservasi Online
                    </span>
                </div>

                <p class="brand-footer mb-0">&copy; <?= date('Y'); ?> Perpustakaan <?= esc($univ); ?>. Hak cipta dilindungi.</p>
            </div>
        </aside>

        <!-- ================= KANAN: FORM ================= -->
        <main class="login-form-area">

            <!-- Sprite ikon akademik -->
            <svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
                <defs>
                    <symbol id="ic-book" viewBox="0 0 24 24"><path d="M3 19a9 9 0 0 1 9 0a9 9 0 0 1 9 0"/><path d="M3 6a9 9 0 0 1 9 0a9 9 0 0 1 9 0"/><path d="M3 6l0 13"/><path d="M12 6l0 13"/><path d="M21 6l0 13"/></symbol>
                    <symbol id="ic-cap" viewBox="0 0 24 24"><path d="M22 9l-10 -4l-10 4l10 4l10 -4v6"/><path d="M6 10.6v5.4a6 3 0 0 0 12 0v-5.4"/></symbol>
                    <symbol id="ic-pencil" viewBox="0 0 24 24"><path d="M4 20h4l10.5 -10.5a2.828 2.828 0 1 0 -4 -4l-10.5 10.5v4"/><path d="M13.5 6.5l4 4"/></symbol>
                    <symbol id="ic-search" viewBox="0 0 24 24"><path d="M3 10a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"/><path d="M21 21l-6 -6"/></symbol>
                    <symbol id="ic-bulb" viewBox="0 0 24 24"><path d="M3 12h1m8 -9v1m8 8h1m-15.4 -6.4l.7 .7m12.1 -.7l-.7 .7"/><path d="M9 16a5 5 0 1 1 6 0a3.5 3.5 0 0 0 -1 3a2 2 0 0 1 -4 0a3.5 3.5 0 0 0 -1 -3"/><path d="M9.7 17l4.6 0"/></symbol>
                    <symbol id="ic-globe" viewBox="0 0 24 24"><path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0"/><path d="M3.6 9h16.8"/><path d="M3.6 15h16.8"/><path d="M11.5 3a17 17 0 0 0 0 18"/><path d="M12.5 3a17 17 0 0 1 0 18"/></symbol>
                    <symbol id="ic-laptop" viewBox="0 0 24 24"><path d="M3 19l18 0"/><path d="M5 7a1 1 0 0 1 1 -1h12a1 1 0 0 1 1 1v8a1 1 0 0 1 -1 1h-12a1 1 0 0 1 -1 -1z"/></symbol>
                    <symbol id="ic-bookmark" viewBox="0 0 24 24"><path d="M18 7v14l-6 -4l-6 4v-14a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4z"/></symbol>
                    <symbol id="ic-atom" viewBox="0 0 24 24"><path d="M12 12v.01"/><path d="M19.071 4.929c-1.562 -1.562 -6 .337 -9.9 4.243c-3.905 3.905 -5.804 8.337 -4.242 9.9c1.562 1.561 6 -.338 9.9 -4.244c3.905 -3.905 5.804 -8.337 4.242 -9.9"/><path d="M4.929 4.929c-1.562 1.562 .337 6 4.243 9.9c3.905 3.905 8.337 5.804 9.9 4.242c1.561 -1.562 -.338 -6 -4.244 -9.9c-3.905 -3.905 -8.337 -5.804 -9.9 -4.242"/></symbol>
                    <symbol id="ic-flask" viewBox="0 0 24 24"><path d="M9 3l6 0"/><path d="M10 9l4 0"/><path d="M10 3v6l-4 11a.7 .7 0 0 0 .5 1h11a.7 .7 0 0 0 .5 -1l-4 -11v-6"/></symbol>
                    <symbol id="ic-award" viewBox="0 0 24 24"><path d="M6 9a6 6 0 1 0 12 0a6 6 0 1 0 -12 0"/><path d="M12 15l3.4 5.89l1.598 -3.233l3.598 .232l-3.4 -5.889"/><path d="M6.802 12l-3.4 5.89l3.598 -.233l1.598 3.232l3.4 -5.889"/></symbol>
                    <symbol id="ic-ruler" viewBox="0 0 24 24"><path d="M5 4h14a1 1 0 0 1 1 1v5a1 1 0 0 1 -1 1h-7a1 1 0 0 0 -1 1v7a1 1 0 0 1 -1 1h-5a1 1 0 0 1 -1 -1v-14a1 1 0 0 1 1 -1"/><path d="M4 8l2 0"/><path d="M4 12l3 0"/><path d="M4 16l2 0"/><path d="M8 4l0 2"/><path d="M12 4l0 3"/><path d="M16 4l0 2"/></symbol>
                    <symbol id="ic-star" viewBox="0 0 24 24"><path d="M12 17.75l-6.172 3.245l1.179 -6.873l-5 -4.867l6.9 -1l3.086 -6.253l3.086 6.253l6.9 1l-5 4.867l1.179 6.873z"/></symbol>
                    <symbol id="ic-pin" viewBox="0 0 24 24"><path d="M9 4v6l-2 4v2h10v-2l-2 -4v-6"/><path d="M12 16l0 5"/><path d="M8 4l8 0"/></symbol>
                </defs>
            </svg>

            <!-- Latar dekoratif: buku, topi wisuda, pensil, globe, laptop, dll. -->
            <div class="bg-doodles" aria-hidden="true">
                <?php
                // [ikon, top%, left%, ukuran px, rotasi deg, warna, durasi s, delay s]
                $doodles = [
                    ['book',     6,  8, 74, -12, 'maroon', 10, 0],
                    ['cap',     10, 70, 86,   8, 'gold',    9, 1],
                    ['pencil',  22, 36, 46,  35, 'slate',   8, 2],
                    ['globe',   30,  4, 82,   0, 'maroon', 11, 0.5],
                    ['bulb',    14, 88, 58,  14, 'gold',   10, 3],
                    ['laptop',  46, 90, 84,  -8, 'slate',   9, 1.5],
                    ['bookmark',58, 12, 50,  -10, 'gold',    8, 2.5],
                    ['atom',    70, 78, 80,  10, 'maroon', 12, 0],
                    ['flask',   82, 24, 62, -14, 'slate',  10, 1],
                    ['award',   88, 58, 66,   8, 'gold',    9, 3.5],
                    ['search',  66, 40, 52,  -6, 'maroon',  8, 2],
                    ['ruler',    4, 48, 60,  25, 'slate',  11, 4],
                    ['star',    40, 20, 34,  15, 'gold',    7, 1],
                    ['book',    92,  6, 56,  14, 'slate',  10, 2],
                    ['cap',     56, 60, 44, -18, 'maroon',  9, 0.8],
                    ['pin',     18, 18, 38,  20, 'maroon',  8, 3],
                    ['star',    78, 92, 30, -10, 'maroon',  7, 2],
                    ['pencil',  92, 86, 48, -40, 'maroon', 9, 1.2],
                    ['bulb',    48, 3,  42, -12, 'slate',  10, 0.3],
                    ['globe',    3, 28, 40,  10, 'gold',   10, 2.2],
                    ['laptop',  76, 52, 40,   6, 'gold',    9, 4],
                    ['flask',   30, 62, 38,  12, 'maroon', 11, 1.8],
                ];
                foreach ($doodles as [$ic, $t, $l, $s, $r, $c, $d, $dl]): ?>
                    <svg class="doodle <?= $c; ?>" width="<?= $s; ?>" height="<?= $s; ?>"
                         style="top:<?= $t; ?>%;left:<?= $l; ?>%;--r:<?= $r; ?>deg;--d:<?= $d; ?>s;--delay:<?= $dl; ?>s">
                        <use href="#ic-<?= $ic; ?>"/>
                    </svg>
                <?php endforeach; ?>
            </div>

            <section class="glass-form-card" id="form-login" data-aos="zoom-in" data-aos-duration="900">
                <div class="text-center mb-4">
                    <h2 class="font-serif fw-bolder text-dark mb-2 form-title">Otentikasi Akun</h2>
                    <p class="text-secondary fw-medium mb-0">Verifikasi identitas Anda untuk mengakses sistem.</p>
                </div>

                <!-- Pesan sistem -->
                <?php if ($flashSuccess): ?>
                    <div class="alert-usn success" role="status">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round" class="flex-shrink-0"><path d="M5 12l5 5l10 -10"/></svg>
                        <div><?= esc($flashSuccess); ?></div>
                    </div>
                <?php endif; ?>

                <?php if ($flashError || !empty($flashErrors)): ?>
                    <div class="alert-usn danger" role="alert">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round" class="flex-shrink-0"><path d="M12 9v4"/><path d="M10.363 3.591l-8.106 13.534a1.914 1.914 0 0 0 1.636 2.871h16.214a1.914 1.914 0 0 0 1.636 -2.87l-8.106 -13.536a1.914 1.914 0 0 0 -3.274 0z"/><path d="M12 16h.01"/></svg>
                        <div>
                            <?php if ($flashError): ?><?= esc($flashError); ?><?php endif; ?>
                            <?php if (!empty($flashErrors) && is_array($flashErrors)): ?>
                                <ul>
                                    <?php foreach ($flashErrors as $err): ?><li><?= esc($err); ?></li><?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('auth/process'); ?>" method="post" id="loginForm" novalidate>
                    <?= csrf_field(); ?>

                    <!-- Username -->
                    <div class="mb-4">
                        <label class="form-label" for="username">ID Pengguna (Username / NIM / NIP)</label>
                        <div class="field">
                            <span class="field-icon" aria-hidden="true">
                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0"/><path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/></svg>
                            </span>
                            <input type="text" id="username" name="username" class="custom-input"
                                   value="<?= esc(old('username') ?? ''); ?>"
                                   placeholder="Ketik username / NIM / NIP Anda"
                                   required autocomplete="username" autocapitalize="none" spellcheck="false" autofocus>
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label m-0" for="password">Kata Sandi</label>
                            <a class="forgot-link" target="_blank" rel="noopener noreferrer"
                               href="https://wa.me/628218894453?text=<?= rawurlencode('Halo Admin Perpustakaan, saya lupa kata sandi akun sistem saya. Mohon bantuannya.'); ?>">
                                Lupa sandi?
                            </a>
                        </div>
                        <div class="field">
                            <span class="field-icon" aria-hidden="true">
                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M5 13a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v6a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2z"/><path d="M8 11v-4a4 4 0 1 1 8 0v4"/></svg>
                            </span>
                            <input type="password" id="password" name="password" class="custom-input has-toggle"
                                   placeholder="Masukkan kata sandi" required autocomplete="current-password" aria-describedby="capsWarning">
                            <button type="button" class="toggle-pass" id="togglePass" aria-label="Tampilkan kata sandi" aria-pressed="false">
                                <svg id="eyeOn" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/></svg>
                                <svg id="eyeOff" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round" style="display:none"><path d="M10.585 10.587a2 2 0 0 0 2.829 2.828"/><path d="M16.681 16.673a8.717 8.717 0 0 1 -4.681 1.327c-3.6 0 -6.6 -2 -9 -6c1.272 -2.12 2.712 -3.678 4.32 -4.674m2.86 -1.146a9.055 9.055 0 0 1 1.82 -.18c3.6 0 6.6 2 9 6c-.666 1.11 -1.379 2.067 -2.138 2.87"/><path d="M3 3l18 18"/></svg>
                            </button>
                        </div>
                        <div class="caps-warning" id="capsWarning" role="status" aria-live="polite">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M12 9v4"/><path d="M12 16h.01"/><path d="M10.363 3.591l-8.106 13.534a1.914 1.914 0 0 0 1.636 2.871h16.214a1.914 1.914 0 0 0 1.636 -2.87l-8.106 -13.536a1.914 1.914 0 0 0 -3.274 0z"/></svg>
                            Caps Lock sedang aktif
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="remember">
                            <input type="checkbox" name="remember" value="1">
                            <span class="text-secondary fw-medium">Ingat sesi saya di perangkat ini</span>
                        </label>
                    </div>

                    <button type="submit" class="btn-login d-flex align-items-center justify-content-center gap-2" id="btnLogin">
                        <span class="btn-label">Otentikasi Masuk</span>
                        <span class="spinner" aria-hidden="true"></span>
                        <svg class="btn-icon" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l14 0"/><path d="M13 18l6 -6"/><path d="M13 6l6 6"/></svg>
                    </button>

                    <div class="divider"><span>atau</span></div>

                    <a href="<?= base_url('katalog'); ?>" class="btn-guest">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 19a9 9 0 0 1 9 0a9 9 0 0 1 9 0"/><path d="M3 6a9 9 0 0 1 9 0a9 9 0 0 1 9 0"/><path d="M3 6l0 13"/><path d="M12 6l0 13"/><path d="M21 6l0 13"/></svg>
                        Jelajahi Katalog sebagai Tamu
                    </a>
                </form>
            </section>

            <div class="ornament-right d-none d-lg-block" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" width="200" height="200" viewBox="0 0 24 24" stroke-width="0.2" stroke="#800000" fill="none"><path d="M3 19a9 9 0 0 1 9 0a9 9 0 0 1 9 0"/><path d="M3 6a9 9 0 0 1 9 0a9 9 0 0 1 9 0"/><line x1="3" y1="6" x2="3" y2="19"/><line x1="12" y1="6" x2="12" y2="19"/><line x1="21" y1="6" x2="21" y2="19"/></svg>
            </div>
        </main>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>
    <script>
    (function () {
        'use strict';

        var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        // Animasi muncul
        if (window.AOS && !reduceMotion) {
            AOS.init({ once: true, offset: 40, duration: 900, easing: 'ease-out-cubic' });
        } else {
            document.querySelectorAll('[data-aos]').forEach(function (el) { el.removeAttribute('data-aos'); });
        }

        // Partikel (dimatikan di mobile / reduced motion agar hemat baterai)
        if (window.particlesJS && !reduceMotion && window.innerWidth >= 992) {
            particlesJS('particles-js-left', {
                particles: {
                    number: { value: 45, density: { enable: true, value_area: 800 } },
                    color: { value: '#FFD700' },
                    shape: { type: 'circle' },
                    opacity: { value: 0.5, random: true },
                    size: { value: 4, random: true },
                    line_linked: { enable: true, distance: 180, color: '#ffffff', opacity: 0.2, width: 1 },
                    move: { enable: true, speed: 1.4, direction: 'none', random: true, straight: false, out_mode: 'out' }
                },
                interactivity: {
                    detect_on: 'canvas',
                    events: { onhover: { enable: true, mode: 'grab' }, resize: true },
                    modes: { grab: { distance: 200, line_linked: { opacity: 0.6 } } }
                },
                retina_detect: true
            });
        }

        var form     = document.getElementById('loginForm');
        var btn      = document.getElementById('btnLogin');
        var userEl   = document.getElementById('username');
        var passEl   = document.getElementById('password');
        var toggle   = document.getElementById('togglePass');
        var eyeOn    = document.getElementById('eyeOn');
        var eyeOff   = document.getElementById('eyeOff');
        var capsWarn = document.getElementById('capsWarning');

        // Tampilkan / sembunyikan kata sandi
        toggle.addEventListener('click', function () {
            var show = passEl.type === 'password';
            passEl.type = show ? 'text' : 'password';
            eyeOn.style.display  = show ? 'none' : '';
            eyeOff.style.display = show ? '' : 'none';
            toggle.setAttribute('aria-pressed', show ? 'true' : 'false');
            toggle.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            passEl.focus();
        });

        // Deteksi Caps Lock
        function checkCaps(e) {
            if (typeof e.getModifierState !== 'function') return;
            capsWarn.classList.toggle('show', e.getModifierState('CapsLock'));
        }
        passEl.addEventListener('keydown', checkCaps);
        passEl.addEventListener('keyup', checkCaps);
        passEl.addEventListener('blur', function () { capsWarn.classList.remove('show'); });

        // Validasi ringan + cegah double submit
        form.addEventListener('submit', function (e) {
            userEl.value = userEl.value.trim();

            if (!userEl.value || !passEl.value) {
                e.preventDefault();
                (userEl.value ? passEl : userEl).focus();
                form.classList.remove('was-shaken'); void form.offsetWidth;
                return;
            }
            if (btn.disabled) { e.preventDefault(); return; }

            btn.disabled = true;
            btn.classList.add('loading');
            btn.querySelector('.btn-label').textContent = 'Memverifikasi...';
        });

        // Transisi tirai saat kembali ke beranda
        var back = document.getElementById('btnBack');
        var wipe = document.getElementById('leaveWipe');
        if (back && wipe && !reduceMotion) {
            back.addEventListener('click', function (e) {
                if (e.metaKey || e.ctrlKey || e.shiftKey || e.button !== 0) return;
                e.preventDefault();
                var r = back.getBoundingClientRect();
                var cx = e.detail === 0 ? r.left + r.width / 2 : e.clientX;
                var cy = e.detail === 0 ? r.top + r.height / 2 : e.clientY;
                var rip = document.createElement('span');
                rip.className = 'bb-rip'; rip.style.left = (cx - r.left) + 'px'; rip.style.top = (cy - r.top) + 'px';
                back.appendChild(rip);
                wipe.style.setProperty('--cx', cx + 'px');
                wipe.style.setProperty('--cy', cy + 'px');
                wipe.classList.add('go');
                setTimeout(function () { window.location.href = back.href; }, 850);
            });
        }
        window.addEventListener('pageshow', function (e) { if (e.persisted && wipe) wipe.classList.remove('go'); });

        // Tekan Esc untuk kembali ke beranda (kecuali sedang mengetik)
        document.addEventListener('keydown', function (e) {
            var el = e.target || {}, t = el.tagName || '';
            var typing = /^(INPUT|TEXTAREA|SELECT)$/.test(t) && el.value;   // abaikan bila kolom sudah terisi
            if (e.key === 'Escape' && !typing && back) { back.click(); }
        });

        // Reset tombol bila pengguna kembali lewat tombol Back (bfcache)
        window.addEventListener('pageshow', function (e) {
            if (e.persisted) {
                btn.disabled = false;
                btn.classList.remove('loading');
                btn.querySelector('.btn-label').textContent = 'Otentikasi Masuk';
            }
        });
    })();
    </script>
</body>
</html>

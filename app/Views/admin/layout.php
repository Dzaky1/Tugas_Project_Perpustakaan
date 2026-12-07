<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover"/>
<title><?= esc($title ?? 'Panel Administrator'); ?> - <?= esc($universitas ?? 'USN Papua'); ?></title>
<link href="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta19/dist/css/tabler.min.css" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.3/dist/sweetalert2.min.css" rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/alertify.min.css" rel="stylesheet"/>
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet"/>
<?= $this->renderSection('page_head'); ?>
<style>
:root { --usn-maroon:#8B0000; --usn-maroon-dark:#4A0000; --usn-gold:#FFD700; --usn-gold-glow:rgba(255,215,0,.4); --usn-dark:#0f172a; --bg-color:#f8fafc; }
html {scroll-behavior:smooth}
body.usn-admin {font-family:'Plus Jakarta Sans',sans-serif; background:#f8fafc; color:#0f172a; min-height:100vh; overflow-x:hidden}
.font-serif,.usn-main-content h1,.usn-main-content .page-title {font-family:'Playfair Display',serif}
#particles-js {position:fixed;inset:0;z-index:-2;pointer-events:none;background:#f8fafc}
.bg-abstract-orbs {position:fixed;inset:0;z-index:-1;pointer-events:none;overflow:hidden}
.bg-abstract-orbs:before,.bg-abstract-orbs:after {content:"";position:absolute;border-radius:50%;filter:blur(110px);opacity:.16;animation:usnFloat 24s ease-in-out infinite alternate}
.bg-abstract-orbs:before {width:500px;height:500px;top:-160px;right:-140px;background:#FFD700}
.bg-abstract-orbs:after {width:550px;height:550px;bottom:-220px;left:-160px;background:#8B0000;animation-delay:-10s}
@keyframes usnFloat {to{transform:translate(50px,65px) scale(1.15)}}
/* Navbar identik dengan bahasa visual Dashboard Admin */
.navbar-floating {margin:1.5rem auto;max-width:95%;border-radius:100px;background:linear-gradient(135deg,rgba(139,0,0,.9),rgba(74,0,0,.98));backdrop-filter:blur(20px);-webkit-backdrop-filter:blur(20px);border:1px solid rgba(255,215,0,.25);box-shadow:0 20px 40px rgba(74,0,0,.3),inset 0 1px rgba(255,255,255,.2);padding:.5rem 1.5rem;z-index:1030;transition:margin .3s,max-width .3s,box-shadow .3s}
.navbar-floating.navbar-scrolled {margin:.5rem auto;max-width:98%;background:rgba(74,0,0,.98);box-shadow:0 14px 32px rgba(0,0,0,.3)}
.navbar-floating .navbar-brand img {height:46px;width:46px;object-fit:cover;border-radius:50%;border:2px solid var(--usn-gold);box-shadow:0 0 15px var(--usn-gold-glow)}
.navbar-floating .brand-title {color:#fff;font-family:'Playfair Display',serif;font-size:1.25rem;font-weight:800;line-height:1.2}
.navbar-floating .brand-subtitle {color:var(--usn-gold);font-size:.65rem;font-weight:800;letter-spacing:2px;text-transform:uppercase}
.navbar-floating .nav-link {position:relative;color:rgba(255,255,255,.85)!important;background:transparent!important;font-size:.89rem;font-weight:650;padding:.65rem .85rem!important;transition:color .2s,transform .2s;white-space:nowrap}
.navbar-floating .nav-link-icon {color:var(--usn-gold);font-size:1.15rem;margin-right:7px;display:inline-block}
.navbar-floating .nav-item.active > .nav-link,.navbar-floating .nav-link:hover {color:var(--usn-gold)!important;text-shadow:0 0 12px rgba(255,215,0,.3)}
.navbar-floating .nav-item.active > .nav-link:after {content:"";position:absolute;bottom:1px;left:28%;right:28%;height:3px;background:var(--usn-gold);border-radius:6px;box-shadow:0 0 9px var(--usn-gold-glow)}
.navbar-floating .nav-role {font-size:.7rem;font-weight:800;color:var(--usn-gold);text-transform:capitalize}
.navbar-floating .profile-trigger {background:white!important;color:var(--usn-maroon)!important;border:2px solid var(--usn-gold)!important;box-shadow:0 0 18px rgba(255,215,0,.2)}
.navbar-floating .profile-trigger:hover {transform:scale(1.06)}
.navbar-floating .nav-search-box {position:relative;display:flex;align-items:center;border-radius:50px;background:rgba(255,255,255,.95);padding:.35rem .85rem;margin-right:.35rem;min-width:160px}
.navbar-floating .nav-search-box input {width:125px;background:transparent;border:0;outline:0;color:var(--usn-dark);font-size:.8rem;font-weight:600;transition:width .3s}
.navbar-floating .nav-search-box:focus-within input {width:170px}
.navbar-floating .nav-search-btn {background:transparent;border:0;color:var(--usn-maroon);padding:0 .2rem}
.navbar-floating .dropdown-menu {border-radius:16px;background:rgba(255,255,255,.99);border:1px solid rgba(139,0,0,.07);box-shadow:0 22px 42px rgba(15,23,42,.17);padding:.6rem;margin-top:10px}
.navbar-floating .dropdown-item {font-weight:650;border-radius:9px;padding:.65rem .85rem;color:#0f172a}
.navbar-floating .dropdown-item:hover,.navbar-floating .dropdown-item.active {background:rgba(139,0,0,.08);color:#8B0000}
.navbar-floating .navbar-toggler {border-color:rgba(255,215,0,.5);color:white}
.usn-main-content {min-height:calc(100vh - 300px);position:relative;z-index:1;padding:14px 0 40px}
.usn-breadcrumb {position:relative;z-index:1;font-weight:700;color:#64748b;display:flex;gap:10px;align-items:center;font-size:.8rem;margin-bottom:14px}
.usn-breadcrumb a {color:#8B0000;text-decoration:none}
.usn-main-content h1 {font-weight:800;font-size:clamp(1.65rem,2.5vw,2.65rem);letter-spacing:-.5px;color:#0f172a;margin-bottom:1.2rem}
.usn-main-content h2.font-serif {letter-spacing:-.5px}
.usn-main-content .card {background:rgba(255,255,255,.94);border:1px solid rgba(148,163,184,.16);border-radius:20px;box-shadow:0 15px 35px rgba(15,23,42,.05);overflow:hidden}
.usn-main-content .card-header {background:transparent;border-bottom:1px solid rgba(15,23,42,.07);padding:1.2rem 1.5rem}
.usn-main-content .card-header h2,.usn-main-content .card-header h3 {font-weight:750;margin:0}
.usn-main-content .card-body {padding:1.5rem}
.usn-main-content .table {margin-bottom:0}
.usn-main-content .table th {background:rgba(139,0,0,.035);color:#334155;font-size:.79rem;font-weight:800;text-transform:uppercase;letter-spacing:.04em;padding:1rem;border-bottom:1px solid rgba(139,0,0,.08)}
.usn-main-content .table td {padding:.95rem 1rem;vertical-align:middle}
.usn-main-content .table tbody tr:hover {background:rgba(255,215,0,.04)}
.usn-main-content .form-control,.usn-main-content .form-select {border-radius:10px;border:1px solid #dbe1e9;min-height:41px}
.usn-main-content .form-control:focus,.usn-main-content .form-select:focus {border-color:#d4af37;box-shadow:0 0 0 .2rem rgba(255,215,0,.15)}
.usn-main-content .form-label {font-weight:700;color:#334155}
.usn-main-content .btn {font-weight:700;border-radius:30px}
.usn-main-content .btn-maroon {background:linear-gradient(135deg,#8B0000,#4A0000);border:none;color:white;box-shadow:0 5px 15px rgba(139,0,0,.13)}
.usn-main-content .btn-maroon:hover {background:#4A0000;color:white;transform:translateY(-1px)}
.usn-main-content .btn-gold {background:linear-gradient(135deg,#FFDF00,#D4AF37);border:0;color:#0f172a;font-weight:800}
.usn-main-content .btn-gold:hover {background:#ffeb6a;color:#4A0000}
.usn-main-content .alert {border-radius:14px}
.usn-main-content .nav-tabs .nav-link {color:#64748b!important;background:transparent!important}
.usn-main-content .nav-tabs .nav-link.active {color:#8B0000!important;border-bottom:3px solid #8B0000}
.usn-main-content .glass-card {background:rgba(255,255,255,.95);border-radius:20px}
.usn-footer {font-size:.85rem;color:#64748b;padding:26px 12px 40px;text-align:center}
@media(max-width:1199.98px) {.navbar-floating .nav-search-box {display:none!important}}
@media(max-width:991.98px) {
 .navbar-floating {border-radius:24px;max-width:96%;padding:.7rem 1rem;margin:1rem auto}
 .navbar-floating .container-xl {flex-wrap:wrap}
 .navbar-floating .navbar-collapse {flex-basis:100%;order:3}
 .navbar-floating .nav-link {white-space:normal}
 .navbar-floating .nav-item.active > .nav-link:after {display:none}
 .navbar-floating .dropdown-menu {margin:0 0 .65rem;box-shadow:none}
 .usn-main-content {padding:10px 0 30px}
 .usn-main-content .card-body {padding:1rem}
}
@media print {.navbar-floating,.usn-breadcrumb,.usn-footer,#particles-js,.bg-abstract-orbs {display:none!important}.usn-main-content{padding:0}.usn-main-content .card{box-shadow:none;border:1px solid #ddd}body.usn-admin {background:white}}
</style>
<?= view('admin/_fx_head'); ?>
<!-- Lib dipasang sebelum konten agar JavaScript view lama tetap berfungsi -->
<script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta19/dist/js/tabler.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.3/dist/sweetalert2.all.min.js"></script>
</head>
<body class="usn-admin antialiased">
<?= view('admin/_fx_top'); ?>
<div id="particles-js" aria-hidden="true"></div><div class="bg-abstract-orbs" aria-hidden="true"></div>
<div class="page">
    <main class="page-wrapper">
        <div class="page-body usn-main-content">

            <?= $this->renderSection('content'); ?>
        </div>
    </main>
    <footer class="usn-footer d-print-none">&copy; <?= date('Y'); ?> <?= esc($universitas ?? 'Universitas Sepuluh Nopember Papua'); ?> · Sistem Informasi Perpustakaan</footer>
</div>
<script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-tilt/1.8.1/vanilla-tilt.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/alertify.min.js"></script>
<script>
if (typeof window.particlesJS === 'function' && document.getElementById('particles-js')) {
  particlesJS('particles-js', {particles:{number:{value:25,density:{enable:true,value_area:1000}},color:{value:['#FFD700','#8B0000']},shape:{type:'circle'},opacity:{value:.22,random:true},size:{value:3,random:true},line_linked:{enable:true,distance:155,color:'#D4AF37',opacity:.13,width:1},move:{enable:true,speed:1,direction:'none',out_mode:'out'}},interactivity:{detect_on:'window',events:{onhover:{enable:true,mode:'grab'},onclick:{enable:false},resize:true},modes:{grab:{distance:180,line_linked:{opacity:.35}}}},retina_detect:true});
}
</script>
<?= view('admin/_fx_body'); ?>
</body>
</html>
<?php
// Satu navigasi untuk semua modul admin. Tidak menjalankan query atau mengubah data.
$uriAdmin = trim(uri_string(), '/');
$isDash = in_array($uriAdmin, ['dashboard', 'admin/dashboard'], true);
$isBooks = str_starts_with($uriAdmin, 'admin/buku');
$isCatalog = str_starts_with($uriAdmin, 'admin/katalog');
$isLoans = str_starts_with($uriAdmin, 'admin/sirkulasi');
$isMembers = str_starts_with($uriAdmin, 'admin/anggota');
$isMaster = str_starts_with($uriAdmin, 'admin/master');
$isReports = str_starts_with($uriAdmin, 'admin/laporan');
$isSettings = str_starts_with($uriAdmin, 'admin/pengaturan');
$isProfile = str_starts_with($uriAdmin, 'admin/profil');
$navUsername = $username ?? session('username') ?? 'Administrator';
$navRole = $role ?? session('role') ?? 'admin';
?>
<header class="navbar navbar-expand-lg navbar-floating navbar-dark" id="main-navbar" data-bs-theme="dark">
    <div class="container-xl gap-2">
        <a href="<?= esc(perpus_nav_url(base_url('admin/dashboard')), 'attr'); ?>" class="navbar-brand d-flex align-items-center gap-2 text-decoration-none" data-fx-label="MEMBUKA DASHBOARD">
            <img src="<?= base_url('assets/img/logo-usp.jpg'); ?>" alt="Logo USN" onerror="this.style.display='none'">
            <span class="brand-wrapper"><span class="brand-title d-block">USN Papua</span><span class="brand-subtitle d-block">Back-Office</span></span>
        </a>
        <button class="navbar-toggler ms-auto order-lg-1" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-menu" aria-controls="navbar-menu" aria-expanded="false" aria-label="Buka navigasi admin"><span class="navbar-toggler-icon"></span></button>
        <div class="navbar-nav flex-row order-lg-last align-items-center gap-2">
            <form action="<?= base_url('katalog'); ?>" method="get" class="nav-search-box d-none d-xl-flex" role="search">
                <input type="search" name="q" placeholder="Pencarian pustaka..." aria-label="Cari buku pada katalog publik">
                <kbd class="nav-kbd" aria-hidden="true">/</kbd>
                <button type="submit" class="nav-search-btn" aria-label="Cari"><svg xmlns="http://www.w3.org/2000/svg" class="icon" width="18" height="18" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" fill="none"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg></button>
            </form>
            <button type="button" class="nav-bell" id="btnBell" aria-label="Buka pusat notifikasi" title="Notifikasi (N)">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="M10 5a2 2 0 1 1 4 0a7 7 0 0 1 4 6v3a4 4 0 0 0 2 3H4a4 4 0 0 0 2 -3v-3a7 7 0 0 1 4 -6"/><path d="M9 17v1a3 3 0 0 0 6 0v-1"/></svg>
                <span class="bell-cnt" id="bellCnt" aria-hidden="true"></span>
            </button>
            <div class="d-none d-xl-flex flex-column text-end pe-3 border-end border-light border-opacity-25 me-1"><span class="text-white fw-bolder fs-4 lh-1"><?= esc($navUsername); ?></span><span class="nav-role mt-1"><?= esc($navRole); ?></span></div>
            <div class="nav-item dropdown">
                <a href="#" class="nav-link d-flex lh-1 text-reset profile-trigger rounded-circle" data-bs-toggle="dropdown" aria-label="Buka menu akun" aria-expanded="false">
                    <?php if (!empty($fotoProfilAda)): ?>
                        <img src="<?= esc(base_url('admin/profil/foto'), 'attr'); ?>" alt="" class="profile-avatar-photo" width="39" height="39" onerror="this.classList.add('d-none');this.nextElementSibling.classList.remove('d-none');">
                    <?php endif; ?>
                    <span class="profile-avatar-initial<?= !empty($fotoProfilAda) ? ' d-none' : ''; ?>" aria-hidden="true"><?= esc(strtoupper(substr((string) $navUsername, 0, 1))); ?></span>
                </a>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow"><div class="dropdown-header fw-bolder text-uppercase text-muted">Akun Administrator</div>
                    <a href="<?= esc(perpus_nav_url(base_url('admin/profil')), 'attr'); ?>" class="dropdown-item" data-fx-label="MEMBUKA PROFIL">Profil Saya</a>
                    <div class="dropdown-divider"></div>
                    <a href="<?= base_url('auth/logout'); ?>" id="btn-logout" class="dropdown-item text-danger fw-bold">Keluar Sistem</a>
                </div>
            </div>
        </div>
        <div class="collapse navbar-collapse order-lg-0" id="navbar-menu">
            <ul class="navbar-nav mx-auto gap-lg-1">
                <li class="nav-item <?= $isDash ? 'active' : ''; ?>"><a class="nav-link" href="<?= esc(perpus_nav_url(base_url('admin/dashboard')), 'attr'); ?>" data-fx-label="MEMBUKA DASHBOARD"><span class="nav-link-icon"><svg xmlns="http://www.w3.org/2000/svg" class="icon" width="18" height="18" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" fill="none"><path d="M5 12l-2 0l9 -9l9 9l-2 0" /><path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7" /><path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6" /></svg></span>Dashboard</a></li>
                <li class="nav-item dropdown <?= ($isBooks || $isCatalog) ? 'active' : ''; ?>">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-expanded="false"><span class="nav-link-icon"><svg xmlns="http://www.w3.org/2000/svg" class="icon" width="18" height="18" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" fill="none"><path d="M3 19a9 9 0 0 1 9 0a9 9 0 0 1 9 0" /><path d="M3 6a9 9 0 0 1 9 0a9 9 0 0 1 9 0" /><line x1="3" y1="6" x2="3" y2="19" /><line x1="12" y1="6" x2="12" y2="19" /><line x1="21" y1="6" x2="21" y2="19" /></svg></span>Koleksi Pustaka</a>
                    <div class="dropdown-menu"><a class="dropdown-item <?= $isBooks ? 'active' : ''; ?>" href="<?= esc(perpus_nav_url(base_url('admin/buku')), 'attr'); ?>">Data Master Buku</a><a class="dropdown-item <?= $isCatalog ? 'active' : ''; ?>" href="<?= esc(perpus_nav_url(base_url('admin/katalog')), 'attr'); ?>">Manajemen Katalog</a><a class="dropdown-item" href="<?= esc(perpus_nav_url(base_url('admin/layanan/pemeliharaan')), 'attr'); ?>">Periksa Kondisi Buku</a></div>
                </li>
                <li class="nav-item dropdown <?= ($isLoans || $isMembers) ? 'active' : ''; ?>">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-expanded="false"><span class="nav-link-icon"><svg xmlns="http://www.w3.org/2000/svg" class="icon" width="18" height="18" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" fill="none"><path d="M8 7h3l5 5h-4z" /><path d="M16 12l-5 5h-3l5 -5z" /><path d="M4 20h4l10.5 -10.5a2.828 2.828 0 1 0 -4 -4l-10.5 10.5v4" /></svg></span>Sirkulasi &amp; Pengguna</a>
                    <div class="dropdown-menu"><a class="dropdown-item <?= $isLoans ? 'active' : ''; ?>" href="<?= esc(perpus_nav_url(base_url('admin/sirkulasi')), 'attr'); ?>">Peminjaman &amp; Pengembalian</a><a class="dropdown-item <?= $isMembers ? 'active' : ''; ?>" href="<?= esc(perpus_nav_url(base_url('admin/anggota')), 'attr'); ?>">Data Keanggotaan</a><a class="dropdown-item" href="<?= esc(perpus_nav_url(base_url('admin/layanan/reservasi')), 'attr'); ?>">Pesankan Buku (Reservasi)</a><a class="dropdown-item" href="<?= esc(perpus_nav_url(base_url('admin/layanan/perpanjangan')), 'attr'); ?>">Perpanjangan Pinjaman</a><a class="dropdown-item" href="<?= esc(perpus_nav_url(base_url('admin/layanan/denda')), 'attr'); ?>">Lihat &amp; Bayar Denda</a><a class="dropdown-item" href="<?= esc(perpus_nav_url(base_url('admin/layanan/kunjungan')), 'attr'); ?>">Buku Tamu Digital</a></div>
                </li>
                <li class="nav-item dropdown <?= ($isMaster || $isReports || $isSettings || $isProfile) ? 'active' : ''; ?>">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-expanded="false"><span class="nav-link-icon"><svg xmlns="http://www.w3.org/2000/svg" class="icon" width="18" height="18" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" fill="none"><path d="M10.325 4.317c.426 -1.756 2.924 -1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543 -.94 3.31 .826 2.37 2.37a1.724 1.724 0 0 0 1.065 2.572c1.756 .426 1.756 2.924 0 3.35a1.724 1.724 0 0 0 -1.066 2.573c.94 1.543 -.826 3.31 -2.37 2.37a1.724 1.724 0 0 0 -2.572 1.065c-.426 1.756 -2.924 1.756 -3.35 0a1.724 1.724 0 0 0 -2.573 -1.066c-1.543 .94 -3.31 -.826 -2.37 -2.37a1.724 1.724 0 0 0 -1.065 -2.572c-1.756 -.426 -1.756 -2.924 0 -3.35a1.724 1.724 0 0 0 1.066 -2.573c-.94 -1.543 .826 -3.31 2.37 -2.37c1 .608 2.296 .07 2.572 -1.065z" /><path d="M9 12a3 3 0 1 0 6 0a3 3 0 0 0 -6 0" /></svg></span>Sistem</a>
                    <div class="dropdown-menu"><a class="dropdown-item <?= $isMaster ? 'active' : ''; ?>" href="<?= esc(perpus_nav_url(base_url('admin/master')), 'attr'); ?>">Master Akademik &amp; Petugas</a><a class="dropdown-item <?= $isReports ? 'active' : ''; ?>" href="<?= esc(perpus_nav_url(base_url('admin/laporan')), 'attr'); ?>">Laporan Sistem</a><a class="dropdown-item <?= $isSettings ? 'active' : ''; ?>" href="<?= esc(perpus_nav_url(base_url('admin/pengaturan')), 'attr'); ?>">Pengaturan Perpustakaan</a><a class="dropdown-item <?= $isProfile ? 'active' : ''; ?>" href="<?= esc(perpus_nav_url(base_url('admin/profil')), 'attr'); ?>">Profil Administrator</a><a class="dropdown-item" href="<?= esc(perpus_nav_url(base_url('admin/layanan/log')), 'attr'); ?>">Riwayat Aktivitas</a></div>
                </li>
            </ul>
        </div>
    </div>
</header>
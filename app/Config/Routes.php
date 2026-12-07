<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->setAutoRoute(false);

// Publik
$routes->get('/', 'Home::index');
$routes->get('katalog', 'Katalog::index');
// URL yang digunakan frontend katalog asli, tetapi file disimpan di uploads/sampul.
$routes->get('assets/img/buku/(:segment)', 'Cover::show/$1');

// Otentikasi. Rute pembuat admin via GET lama sengaja DITIADAKAN.
$routes->get('login', 'Auth::login');
$routes->post('auth/process', 'Auth::process');
$routes->get('auth/logout', 'Auth::logout'); // Dipakai tombol logout frontend lama.

// Dashboard + menu admin yang sudah ada di navbar.
$routes->get('dashboard', 'Admin::dashboard');
$routes->get('admin/dashboard', 'Admin::dashboard');
$routes->get('admin/profil', 'Admin::profil');
$routes->get('admin/laporan', 'Admin::laporan');
$routes->get('admin/pengaturan', 'Admin::pengaturan');
$routes->post('admin/pengaturan/simpan', 'Admin::simpanPengaturan');
$routes->post('admin/profil/ganti-password', 'Admin::gantiPassword');
$routes->get('admin/profil/foto', 'Admin::tampilFotoProfil');
$routes->post('admin/profil/foto', 'Admin::simpanFotoProfil');
$routes->post('admin/profil/foto/hapus', 'Admin::hapusFotoProfil');
$routes->get('admin/anggota', 'Admin::anggota');
$routes->get('admin/anggota/layani/(:num)', 'Admin::layaniAnggota/$1');
$routes->post('admin/anggota/simpan', 'Admin::simpanAnggota');
$routes->get('admin/master', 'MasterAkademik::index');
$routes->post('admin/master/fakultas', 'MasterAkademik::simpanFakultas');
$routes->post('admin/master/prodi', 'MasterAkademik::simpanProdi');
$routes->post('admin/master/petugas', 'MasterAkademik::simpanPetugas');
$routes->get('admin/sirkulasi', 'Admin::sirkulasi');
$routes->get('admin/sirkulasi/pinjam', 'Sirkulasi::pinjam');
$routes->post('admin/sirkulasi/pinjam', 'Sirkulasi::simpanPinjam');
$routes->get('admin/sirkulasi/kembali', 'Sirkulasi::kembali');
$routes->post('admin/sirkulasi/kembali', 'Sirkulasi::simpanKembali');

// Buku
$routes->get('admin/buku', 'Buku::index');
$routes->get('admin/buku/tambah', 'Buku::tambah');
$routes->post('admin/buku/simpan', 'Buku::simpan');
$routes->get('admin/buku/edit/(:num)', 'Buku::edit/$1');
$routes->post('admin/buku/update/(:num)', 'Buku::update/$1');
$routes->get('admin/buku/cetak', 'Buku::cetak');
// GET = konfirmasi; POST = mengubah status, menjaga link UI asli.
$routes->get('admin/buku/hapus/(:num)', 'Buku::konfirmasiHapus/$1');
$routes->post('admin/buku/hapus/(:num)', 'Buku::hapus/$1');

// Manajemen referensi
$routes->get('admin/katalog', 'AdminKatalog::index');
$routes->post('admin/katalog/simpan-kategori', 'AdminKatalog::simpanKategori');
$routes->get('admin/katalog/edit-kategori/(:num)', 'AdminKatalog::editKategori/$1');
$routes->post('admin/katalog/update-kategori/(:num)', 'AdminKatalog::updateKategori/$1');
$routes->get('admin/katalog/hapus-kategori/(:num)', 'AdminKatalog::hapusKategori/$1');
$routes->post('admin/katalog/hapus-kategori/(:num)', 'AdminKatalog::prosesHapusKategori/$1');
$routes->post('admin/katalog/simpan-rak', 'AdminKatalog::simpanRak');
$routes->get('admin/katalog/edit-rak/(:num)', 'AdminKatalog::editRak/$1');
$routes->post('admin/katalog/update-rak/(:num)', 'AdminKatalog::updateRak/$1');
$routes->get('admin/katalog/hapus-rak/(:num)', 'AdminKatalog::hapusRak/$1');
$routes->post('admin/katalog/hapus-rak/(:num)', 'AdminKatalog::prosesHapusRak/$1');

// Layanan lanjutan (semua mutasi POST + CSRF global).
$routes->get('admin/layanan/reservasi', 'Layanan::reservasi');
$routes->post('admin/layanan/reservasi/buat', 'Layanan::buatReservasi');
$routes->post('admin/layanan/reservasi/proses', 'Layanan::prosesReservasi');
$routes->get('admin/layanan/perpanjangan', 'Layanan::perpanjangan');
$routes->post('admin/layanan/perpanjangan/simpan', 'Layanan::simpanPerpanjangan');
$routes->get('admin/layanan/denda', 'Layanan::denda');
$routes->post('admin/layanan/denda/bayar', 'Layanan::bayarDenda');
$routes->get('admin/layanan/kunjungan', 'Layanan::kunjungan');
$routes->post('admin/layanan/kunjungan/masuk', 'Layanan::masukKunjungan');
$routes->post('admin/layanan/kunjungan/keluar', 'Layanan::keluarKunjungan');
$routes->get('admin/layanan/log', 'Layanan::log');

$routes->get('admin/layanan/pemeliharaan', 'Layanan::pemeliharaan');
$routes->post('admin/layanan/pemeliharaan/simpan', 'Layanan::simpanPemeliharaan');

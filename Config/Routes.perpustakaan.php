<?php
/**
 * Tambahkan ke AKHIR app/Config/Routes.php proyek asli:
 * require APPPATH . 'Config/Routes.perpustakaan.php';
 *
 * Variabel $routes disediakan oleh framework CodeIgniter.
 * Jangan mengganti seluruh Routes.php yang sudah berisi konfigurasi framework.
 */

$routes->setAutoRoute(false);

// Halaman publik.
$routes->get('/', 'Home::index');
$routes->get('katalog', 'Katalog::index');

// Login: kedua nama URL POST disediakan agar form login lama tetap kompatibel.
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::process');
$routes->post('auth/process', 'Auth::process');
$routes->get('logout', 'Auth::logout');
$routes->post('logout', 'Auth::logout');

// Alias yang kemungkinan sudah digunakan di navbar proyek lama.
$routes->get('dashboard', 'Admin::dashboard');

$routes->group('admin', static function ($routes) {
    $routes->get('dashboard', 'Admin::dashboard');

    $routes->get('buku', 'Buku::index');
    $routes->get('buku/cetak', 'Buku::cetak');
    $routes->get('buku/tambah', 'Buku::tambah');
    $routes->post('buku/simpan', 'Buku::simpan');
    $routes->get('buku/edit/(:num)', 'Buku::edit/$1');
    $routes->post('buku/update/(:num)', 'Buku::update/$1');
    // Link GET lama ditujukan ke halaman konfirmasi, bukan aksi berbahaya.
    $routes->get('buku/hapus/(:num)', 'Buku::konfirmasiHapus/$1');
    $routes->post('buku/hapus/(:num)', 'Buku::hapus/$1');

    $routes->get('katalog', 'AdminKatalog::index');
    $routes->post('katalog/simpan-kategori', 'AdminKatalog::simpanKategori');
    $routes->post('katalog/simpan-rak', 'AdminKatalog::simpanRak');
    $routes->get('katalog/edit-kategori/(:num)', 'AdminKatalog::editKategori/$1');
    $routes->post('katalog/edit-kategori/(:num)', 'AdminKatalog::updateKategori/$1');
    $routes->get('katalog/hapus-kategori/(:num)', 'AdminKatalog::konfirmasiHapusKategori/$1');
    $routes->post('katalog/hapus-kategori/(:num)', 'AdminKatalog::hapusKategori/$1');
    $routes->get('katalog/edit-rak/(:num)', 'AdminKatalog::editRak/$1');
    $routes->post('katalog/edit-rak/(:num)', 'AdminKatalog::updateRak/$1');
    $routes->get('katalog/hapus-rak/(:num)', 'AdminKatalog::konfirmasiHapusRak/$1');
    $routes->post('katalog/hapus-rak/(:num)', 'AdminKatalog::hapusRak/$1');

    // Halaman baru yang tidak memodifikasi tab penerbit existing.
    $routes->get('katalog/tambah-penerbit', 'AdminKatalog::tambahPenerbit');
    $routes->post('katalog/tambah-penerbit', 'AdminKatalog::simpanPenerbit');
});

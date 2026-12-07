<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        // Menampilkan aturan sesuai tabel pengaturan, tanpa mengubah view homepage.
        $db = \Config\Database::connect();
        $pengaturan = $db->table('pengaturan')->where('id_pengaturan', 1)
            ->get()->getRowArray() ?? [];

        // Data asli berdasarkan portal resmi USN Papua & Struktur Database
        $data = [
            'title' => 'Perpustakaan USN Papua',
            'universitas' => 'Universitas Sepuluh Nopember Papua',
            'slogan' => 'Gerbang Masa Depan di Tanah Papua.',
            'visi' => 'Unggul, Berbudaya, & Inovatif',
            'alamat' => 'Jl. Ardipura II, Polimak, Jayapura, Papua, Indonesia',
            'kontak' => '+628218894453',
            'email' => 'center@usn-papua.ac.id',
            'kode_pt' => '141019',
            'sk_pendirian' => '485/E/O/2023',
            'link_utama' => 'https://usn-papua.ac.id/',
            'link_daftar' => 'https://docs.google.com/forms/d/e/1FAIpQLScPLFvQa4Sns2N1Rj2Ou5sFfAYJcPDq85YG_KnpUMlaRadfVA/viewform',
            
            // Aturan berdasarkan SQL Pengaturan
            'aturan' => [
                'maks_pinjam' => (int) ($pengaturan['maksimal_buku_dipinjam'] ?? 3),
                'maks_hari' => (int) ($pengaturan['maksimal_hari_pinjam'] ?? 7),
                'denda' => (float) ($pengaturan['denda_per_hari'] ?? 1000)
            ],

            // Data riil Prodi
            'prodi' => [
                ['nama' => 'Teknik Informatika', 'jenjang' => 'S1', 'akreditasi' => 'Baik Sekali', 'icon' => 'device-laptop', 'link' => 'https://ti.usn-papua.ac.id/'],
                ['nama' => 'Sistem Informasi', 'jenjang' => 'S1', 'akreditasi' => 'Baik', 'icon' => 'database', 'link' => 'https://si.usn-papua.ac.id/'],
                ['nama' => 'Ilmu Hukum', 'jenjang' => 'S1', 'akreditasi' => 'Baik', 'icon' => 'scale', 'link' => 'https://hukum.usn-papua.ac.id/'],
                ['nama' => 'Manajemen', 'jenjang' => 'S1', 'akreditasi' => 'Baik Sekali', 'icon' => 'briefcase', 'link' => 'https://manajemen.usn-papua.ac.id/'],
                ['nama' => 'Teknologi Pangan', 'jenjang' => 'S1', 'akreditasi' => 'Baik', 'icon' => 'leaf', 'link' => 'https://pertanian.usn-papua.ac.id/']
            ],

            // Data riil Berita USN Papua
            'berita' => [
                [
                    'judul' => 'Program Papua Cerdas BAZNAS Provinsi Papua, Mahasiswa USN Terima Beasiswa',
                    'tanggal' => '04 September 2026',
                    'kutipan' => 'Badan Amil Zakat Nasional (BAZNAS) Provinsi Papua melalui Program Papua Cerdas kembali menunjukkan komitmennya...',
                    'link' => 'https://usn-papua.ac.id/berita/program-papua-cerdas-baznas-provinsi-papua-mahasiswa-usn-terima-beasiswa-satu-masjid-satu-sarjana'
                ],
                [
                    'judul' => 'Bawaslu Goes to Campus Perkaya Pengetahuan Hukum Pemilu Mahasiswa Hukum',
                    'tanggal' => '17 September 2026',
                    'kutipan' => 'Program Studi Hukum USN menyelenggarakan kegiatan Bawaslu Goes to Campus sebagai bagian dari upaya meningkatkan pemahaman...',
                    'link' => 'https://usn-papua.ac.id/berita/bawaslu-goes-to-campus-perkaya-pengetahuan-hukum-pemilu-mahasiswa-hukum-usn'
                ],
                [
                    'judul' => 'Peringatan Hari Kesaktian Pancasila USN Papua',
                    'tanggal' => '01 Oktober 2026',
                    'kutipan' => 'Peringatan sejarah perjuangan bangsa di lingkungan kampus Universitas Sepuluh Nopember Papua...',
                    'link' => 'https://usn-papua.ac.id/berita/hari-kesaktian-pancasila'
                ]
            ],

            // Data riil Testimoni Alumni USN
            'testimoni' => [
                [
                    'nama' => 'Irfan Cahya Putra',
                    'prodi' => 'Teknik Informatika',
                    'angkatan' => '2012',
                    'pekerjaan' => 'IT Networking - Epenthink Papua',
                    'pesan' => 'Mulai dari Dosen hingga Pengurus kampus sangat membantu saya hingga bisa mendapatkan gelar S.Kom dimana dalam dunia kerja saat ini sangat dibutuhkan tenaga ahli berlatar IT. Saya bangga!'
                ],
                [
                    'nama' => 'Ken Dianto',
                    'prodi' => 'Teknik Informatika',
                    'angkatan' => '2014',
                    'pekerjaan' => 'IT Networking - Epenthink Papua',
                    'pesan' => 'Program studi sangatlah luas dan banyak hal baru yang akan menjadi tantangan disetiap mata kuliahnya. Ilmu yang didapat sangat bersaing dengan kampus lainnya.'
                ]
            ]
        ];
        
        return view('perpustakaan/index', $data);
    }
}

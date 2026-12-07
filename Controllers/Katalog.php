<?php

namespace App\Controllers;

class Katalog extends BaseController
{
    public function index()
    {
        $db      = \Config\Database::connect();
        $keyword = trim((string) $this->request->getGet('q'));

        // Nama kolom keluaran tetap kompatibel dengan view katalog publik.
        // Hitung stok aktif langsung dari eksemplar, bukan total termasuk nonaktif
        // pada definisi awal v_stok_buku milik pengguna.
        $builder = $db->table('v_stok_buku v')
            ->select('v.id_buku, v.judul, v.isbn, v.nomor_klasifikasi,
                v.nama_kategori, b.cover_image, b.tahun_terbit, b.sinopsis,
                p.nama_penerbit', false)
            ->select("(SELECT GROUP_CONCAT(pen2.nama_penulis ORDER BY bp2.urutan_penulis, pen2.id_penulis SEPARATOR ', ')
                FROM buku_penulis bp2 JOIN penulis pen2 ON pen2.id_penulis = bp2.id_penulis
                WHERE bp2.id_buku = v.id_buku) AS nama_penulis", false)
            ->select("(SELECT COUNT(*) FROM eksemplar_buku e WHERE e.id_buku = v.id_buku
                AND e.status_eksemplar <> 'nonaktif') AS stok_total", false)
            ->select("(SELECT COUNT(*) FROM eksemplar_buku e WHERE e.id_buku = v.id_buku
                AND e.status_eksemplar = 'tersedia') AS stok_tersedia", false)
            ->select("(SELECT COUNT(*) FROM eksemplar_buku e WHERE e.id_buku = v.id_buku
                AND e.status_eksemplar = 'dipinjam') AS stok_dipinjam", false)
            ->select("(SELECT COUNT(*) FROM eksemplar_buku e WHERE e.id_buku = v.id_buku
                AND e.status_eksemplar = 'dipesan') AS stok_dipesan", false)
            ->select("(SELECT COUNT(*) FROM eksemplar_buku e WHERE e.id_buku = v.id_buku
                AND e.status_eksemplar = 'perbaikan') AS stok_perbaikan", false)
            ->select("(SELECT COUNT(*) FROM eksemplar_buku e WHERE e.id_buku = v.id_buku
                AND e.status_eksemplar = 'hilang') AS stok_hilang", false)
            ->join('buku b', 'b.id_buku = v.id_buku')
            ->join('penerbit p', 'p.id_penerbit = b.id_penerbit', 'left')
            ->where('b.status', 'aktif');

        if ($keyword !== '') {
            // JOIN ini hanya diperlukan untuk filter penulis; DISTINCT memastikan
            // sebuah buku tidak berulang meskipun memiliki beberapa penulis.
            $builder->join('buku_penulis bp', 'bp.id_buku = b.id_buku', 'left')
                ->join('penulis pen', 'pen.id_penulis = bp.id_penulis', 'left')
                ->groupStart()
                ->like('v.judul', $keyword)
                ->orLike('v.isbn', $keyword)
                ->orLike('pen.nama_penulis', $keyword)
                ->orLike('v.nama_kategori', $keyword)
                ->groupEnd()
                ->distinct();
        }

        return view('perpustakaan/katalog', [
            'title'       => 'Katalog Buku',
            'universitas' => 'Universitas Sepuluh Nopember Papua',
            'alamat'      => 'Jl. Ardipura II, Polimak, Jayapura, Papua, Indonesia',
            'kontak'      => '+628218894453',
            'email'       => 'center@usn-papua.ac.id',
            'buku'        => $builder->orderBy('v.judul', 'ASC')->get()->getResultArray(),
            'kategori'    => $db->table('kategori_buku')->where('status', 'aktif')
                ->orderBy('nama_kategori')->get()->getResultArray(),
            'keyword'     => $keyword,
            'link_utama'  => 'https://usn-papua.ac.id/',
        ]);
    }
}

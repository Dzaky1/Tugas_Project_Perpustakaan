<?php

namespace App\Controllers;

class Katalog extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $keyword = trim((string) $this->request->getGet('q'));

        // Satu buku = satu baris. Subquery penulis menghindari GROUP BY pada
        // kolom non-agregat (masalah ketika MariaDB ONLY_FULL_GROUP_BY aktif).
        // Stok aktif konsisten dengan BukuModel admin, tidak menghitung copy nonaktif.
        $builder = $db->table('buku b')
            ->select('b.id_buku, b.judul, b.isbn, b.nomor_klasifikasi, b.tahun_terbit,
                b.sinopsis, b.cover_image, kb.nama_kategori, p.nama_penerbit', false)
            ->select("(SELECT GROUP_CONCAT(pn.nama_penulis ORDER BY bp.urutan_penulis, pn.id_penulis SEPARATOR ', ')
                FROM buku_penulis bp JOIN penulis pn ON pn.id_penulis = bp.id_penulis
                WHERE bp.id_buku = b.id_buku) AS nama_penulis", false)
            ->select("(SELECT COUNT(*) FROM eksemplar_buku e WHERE e.id_buku = b.id_buku
                AND e.status_eksemplar <> 'nonaktif') AS stok_total", false)
            ->select("(SELECT COUNT(*) FROM eksemplar_buku e WHERE e.id_buku = b.id_buku
                AND e.status_eksemplar = 'tersedia') AS stok_tersedia", false)
            ->select("(SELECT COUNT(*) FROM eksemplar_buku e WHERE e.id_buku = b.id_buku
                AND e.status_eksemplar = 'dipinjam') AS stok_dipinjam", false)
            ->select("(SELECT COUNT(*) FROM eksemplar_buku e WHERE e.id_buku = b.id_buku
                AND e.status_eksemplar = 'dipesan') AS stok_dipesan", false)
            ->join('kategori_buku kb', 'kb.id_kategori_buku = b.id_kategori_buku')
            ->join('penerbit p', 'p.id_penerbit = b.id_penerbit', 'left')
            ->where('b.status', 'aktif');

        if ($keyword !== '') {
            $like = '%' . $db->escapeLikeString($keyword) . '%';
            $penulisSubquery = "EXISTS (SELECT 1 FROM buku_penulis bp2 JOIN penulis pn2
                ON pn2.id_penulis = bp2.id_penulis
                WHERE bp2.id_buku = b.id_buku AND pn2.nama_penulis LIKE "
                . $db->escape($like) . " ESCAPE '!')";
            $builder->groupStart()
                ->like('b.judul', $keyword)
                ->orLike('b.isbn', $keyword)
                ->orLike('kb.nama_kategori', $keyword)
                ->orWhere($penulisSubquery, null, false)
                ->groupEnd();
        }
        $buku = $builder->orderBy('b.id_buku', 'DESC')->get()->getResultArray();
        $kategori = $db->table('kategori_buku')->where('status', 'aktif')
            ->orderBy('nama_kategori')->get()->getResultArray();
        $pengaturan = $db->table('pengaturan')->where('id_pengaturan', 1)->get()->getRowArray();

        return view('perpustakaan/katalog', [
            'title' => 'Katalog Buku',
            'universitas' => 'Universitas Sepuluh Nopember Papua',
            'alamat' => 'Jl. Ardipura II, Polimak, Jayapura, Papua, Indonesia',
            'kontak' => '+628218894453',
            'email' => 'center@usn-papua.ac.id',
            'buku' => $buku,
            'kategori' => $kategori,
            'keyword' => $keyword,
            'link_utama' => 'https://usn-papua.ac.id/',
            'aturan' => [
                'maks_pinjam' => (int) ($pengaturan['maksimal_buku_dipinjam'] ?? 3),
                'maks_hari' => (int) ($pengaturan['maksimal_hari_pinjam'] ?? 7),
                'denda' => (float) ($pengaturan['denda_per_hari'] ?? 1000),
            ],
        ]);
    }
}

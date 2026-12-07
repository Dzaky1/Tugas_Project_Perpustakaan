<?php

namespace App\Models;

use CodeIgniter\Model;

class BukuModel extends Model
{
    protected $table         = 'buku';
    protected $primaryKey    = 'id_buku';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'id_kategori_buku', 'id_penerbit', 'judul', 'isbn',
        'tahun_terbit', 'cover_image', 'status',
    ];
    protected $useTimestamps = true;

    /**
     * Mengambil satu baris per judul buku. Alias dipertahankan agar seluruh
     * template admin (termasuk edit.php) tetap bisa digunakan tanpa mengubah HTML.
     * Rak berada pada eksemplar_buku, BUKAN pada tabel buku.
     */
    public function getKatalogBuku($id = false)
    {
        $builder = $this->db->table('buku b')
            ->select('b.id_buku, b.id_kategori_buku, b.id_kategori_buku AS id_kategori,
                b.id_penerbit, b.judul, b.isbn, b.tahun_terbit, b.status,
                b.cover_image, b.cover_image AS sampul,
                kb.nama_kategori AS kategori, pb.nama_penerbit AS nama_penerbit', false)
            ->select("(SELECT GROUP_CONCAT(p.nama_penulis ORDER BY bp.urutan_penulis, p.id_penulis SEPARATOR ', ')
                FROM buku_penulis bp INNER JOIN penulis p ON p.id_penulis = bp.id_penulis
                WHERE bp.id_buku = b.id_buku) AS pengarang", false)
            ->select("(SELECT COUNT(*) FROM eksemplar_buku e
                WHERE e.id_buku = b.id_buku AND e.status_eksemplar <> 'nonaktif') AS stok", false)
            ->select("(SELECT COUNT(*) FROM eksemplar_buku e
                WHERE e.id_buku = b.id_buku AND e.status_eksemplar = 'tersedia') AS stok_tersedia", false)
            ->select("(SELECT MIN(e.id_rak) FROM eksemplar_buku e
                WHERE e.id_buku = b.id_buku AND e.status_eksemplar <> 'nonaktif') AS id_rak", false)
            ->join('kategori_buku kb', 'kb.id_kategori_buku = b.id_kategori_buku', 'left')
            ->join('penerbit pb', 'pb.id_penerbit = b.id_penerbit', 'left');

        if ($id === false) {
            return $builder->where('b.status', 'aktif')
                ->orderBy('b.id_buku', 'DESC')->get()->getResultArray();
        }

        return $builder->where('b.id_buku', (int) $id)->get()->getRowArray();
    }
}


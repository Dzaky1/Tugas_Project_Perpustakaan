<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI as CodeIgniterCLI;
use Throwable;

/** Jalankan: php spark perpustakaan:cek */
class CekIntegrasi extends BaseCommand
{
    protected $group       = 'Perpustakaan';
    protected $name        = 'perpustakaan:cek';
    protected $description = 'Cek koneksi MariaDB dan kolom tabel utama perpustakaan.';

    public function run(array $params)
    {
        $persyaratan = [
            'users'             => ['id_user', 'username', 'password_hash', 'role'],
            'kategori_buku'     => ['id_kategori_buku', 'nama_kategori', 'status'],
            'rak'               => ['id_rak', 'kode_rak', 'status'],
            'penerbit'          => ['id_penerbit', 'nama_penerbit', 'status'],
            'penulis'           => ['id_penulis', 'nama_penulis'],
            'buku'              => ['id_buku', 'id_kategori_buku', 'id_penerbit', 'judul', 'cover_image'],
            'buku_penulis'      => ['id_buku', 'id_penulis'],
            'eksemplar_buku'    => ['id_eksemplar', 'id_buku', 'id_rak', 'status_eksemplar'],
            'anggota'           => ['id_anggota'],
            'peminjaman'        => ['id_peminjaman'],
            'detail_peminjaman' => ['id_detail', 'id_peminjaman', 'status_item'],
            'pengaturan'        => ['id_pengaturan', 'maksimal_buku_dipinjam', 'denda_per_hari'],
            'v_stok_buku'       => ['id_buku', 'judul', 'nama_kategori'],
        ];

        try {
            $db = \Config\Database::connect();
            $db->initialize();
            $gagal = 0;
            foreach ($persyaratan as $tabel => $kolomWajib) {
                try {
                    $kolomAda = $db->getFieldNames($tabel);
                    $kurang = array_diff($kolomWajib, $kolomAda);
                    if ($kurang) {
                        $gagal++;
                        CodeIgniterCLI::write('[GAGAL] ' . $tabel . ': kolom hilang '
                            . implode(', ', $kurang), 'red');
                    } else {
                        CodeIgniterCLI::write('[OK]    ' . $tabel, 'green');
                    }
                } catch (Throwable $e) {
                    $gagal++;
                    CodeIgniterCLI::write('[GAGAL] ' . $tabel . ': ' . $e->getMessage(), 'red');
                }
            }
            CodeIgniterCLI::write($gagal === 0
                ? 'Semua tabel dan kolom penting cocok dengan database lampiran.'
                : 'Ada ' . $gagal . ' komponen database yang belum cocok.');
        } catch (Throwable $e) {
            CodeIgniterCLI::error('Koneksi database gagal: ' . $e->getMessage());
        }
    }
}

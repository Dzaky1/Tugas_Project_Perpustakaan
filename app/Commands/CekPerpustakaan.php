<?php

namespace App\Commands;

use App\Models\BukuModel;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use Throwable;

class CekPerpustakaan extends BaseCommand
{
    protected $group = 'Perpustakaan';
    protected $name = 'perpus:cek';
    protected $description = 'Audit koneksi DB, status buku, stok dan hasil model tanpa mengubah data.';

    public function run(array $params)
    {
        try {
            $db = \Config\Database::connect();
            $db->initialize();
            CLI::write('DATABASE AKTIF: ' . $db->database, 'yellow');
            $nama = $db->query('SELECT DATABASE() AS db')->getRowArray();
            CLI::write('MariaDB SELECT DATABASE(): ' . ($nama['db'] ?? '(tidak diketahui)'));
            foreach (['buku', 'kategori_buku', 'rak', 'penerbit', 'penulis', 'buku_penulis',
                'eksemplar_buku', 'anggota', 'petugas', 'peminjaman', 'detail_peminjaman',
                'pengaturan', 'v_total_denda'] as $table) {
                $ada = $db->tableExists($table);
                CLI::write(str_pad($table, 24) . ': ' . ($ada ? 'ADA' : 'TIDAK ADA'), $ada ? 'green' : 'red');
            }
            if (! $db->tableExists('buku')) return;
            $total = $db->table('buku')->countAllResults();
            $aktif = $db->table('buku')->where('status', 'aktif')->countAllResults();
            CLI::write("Total buku di DB: {$total}; aktif: {$aktif}");
            $hasil = (new BukuModel())->getKatalogBuku();
            CLI::write('Total buku yang dikembalikan BukuModel: ' . count($hasil), count($hasil) === $aktif ? 'green' : 'red');
            foreach ($hasil as $b) {
                CLI::write('#' . $b['id_buku'] . ' | ' . $b['judul'] . ' | ISBN: ' . ($b['isbn'] ?? '-') . ' | stok: ' . $b['stok']);
            }
            if ($aktif > 0 && count($hasil) === 0) {
                CLI::write('PERHATIAN: data aktif ada tetapi query model kosong. Periksa JOIN/query.', 'red');
            }
            CLI::write('Cocokkan NAMA DATABASE di atas dengan database pada ekstensi SQL VS Code.', 'yellow');
        } catch (Throwable $e) {
            CLI::write('ERROR: ' . $e->getMessage(), 'red');
        }
    }
}

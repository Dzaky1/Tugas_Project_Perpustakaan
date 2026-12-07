<?php

namespace App\Commands;

use App\Libraries\ProdiUsn;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use RuntimeException;
use Throwable;

class SinkronProdiUsn extends BaseCommand
{
    protected $group = 'Perpustakaan';
    protected $name = 'perpus:prodi-usn';
    protected $description = 'Sinkronkan lima prodi resmi USN Papua tanpa menghapus anggota atau prodi lama.';

    public function run(array $params)
    {
        $db = \Config\Database::connect();
        $started = false;
        try {
            $db->initialize();
            if ($db->database !== 'db_perpustakaan') {
                throw new RuntimeException('Database aktif bukan db_perpustakaan. Periksa .env sebelum melanjutkan.');
            }
            $db->transBegin();
            $started = true;
            $rows = $db->table('prodi')->get()->getResultArray();
            $parent = null;
            $messages = [];
            foreach (ProdiUsn::DAFTAR as $kode => $nama) {
                $sameCode = array_values(array_filter($rows, fn($r) => (string)$r['kode_prodi'] === (string)$kode));
                $sameName = array_values(array_filter($rows, fn($r) => ProdiUsn::cocok($r['nama_prodi'], $nama)));
                if (count($sameName) > 1 || ($sameCode && !ProdiUsn::cocok($sameCode[0]['nama_prodi'], $nama))) {
                    throw new RuntimeException('Data bertentangan untuk ' . $nama . '. Periksa tabel prodi; tidak ada perubahan yang disimpan.');
                }
                $existing = $sameCode[0] ?? $sameName[0] ?? null;
                $data = ['kode_prodi'=>(string)$kode, 'nama_prodi'=>$nama, 'jenjang'=>'S1', 'status'=>'aktif'];
                if ($existing) {
                    // Pertahankan id_prodi dan fakultas yang sudah ada, termasuk FK anggota.
                    if (! $db->table('prodi')->where('id_prodi', $existing['id_prodi'])->update($data)) {
                        throw new RuntimeException('Gagal memperbarui ' . $nama);
                    }
                    $messages[] = 'Diselaraskan: ' . $nama . ' (ID ' . $existing['id_prodi'] . ')';
                } else {
                    if ($parent === null) {
                        $row = $db->table('fakultas')->where('kode_fakultas', 'USN-INDUK')->get()->getRowArray();
                        $label = 'USN Papua (induk administratif)';
                        if ($row && ($row['nama_fakultas'] !== $label || $row['status'] !== 'aktif')) {
                            throw new RuntimeException('Kode USN-INDUK sudah dipakai atau nonaktif; periksa master fakultas.');
                        }
                        if (!$row) {
                            if (!$db->table('fakultas')->insert(['kode_fakultas'=>'USN-INDUK','nama_fakultas'=>$label,'status'=>'aktif'])) {
                                throw new RuntimeException('Gagal membuat induk administratif.');
                            }
                            $parent = (int)$db->insertID();
                        } else $parent = (int)$row['id_fakultas'];
                    }
                    $data['id_fakultas'] = $parent;
                    if (!$db->table('prodi')->insert($data)) throw new RuntimeException('Gagal menambah ' . $nama);
                    $messages[] = 'Ditambahkan: ' . $nama;
                }
            }
            if (!$db->transStatus() || count(ProdiUsn::pilihan($db)) !== 5) throw new RuntimeException('Verifikasi lima prodi gagal.');
            if (!$db->transCommit()) throw new RuntimeException('Commit gagal.');
            $started = false;
            foreach ($messages as $msg) CLI::write($msg, 'green');
            CLI::write('Selesai: 5 prodi resmi aktif. Anggota lama dan prodi lain tidak dihapus.', 'green');
            return 0;
        } catch (Throwable $e) {
            if ($started) $db->transRollback();
            CLI::error($e->getMessage());
            return 1;
        }
    }
}

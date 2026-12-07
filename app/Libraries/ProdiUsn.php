<?php

namespace App\Libraries;

/** Referensi prodi S1 USN Papua: situs resmi kampus dan PDDikti, 12 Nov 2026. */
final class ProdiUsn
{
    public const DAFTAR = [
        '55201' => 'Teknik Informatika',
        '57201' => 'Sistem Informasi',
        '74201' => 'Hukum',
        '61201' => 'Manajemen',
        '41223' => 'Teknologi Pangan dan Hasil Pertanian',
    ];

    public static function pilihan($db): array
    {
        $rows = $db->table('prodi')->whereIn('kode_prodi', array_keys(self::DAFTAR))
            ->where('status', 'aktif')->get()->getResultArray();
        $byCode = array_column($rows, null, 'kode_prodi');
        $result = [];
        foreach (self::DAFTAR as $kode => $nama) {
            if (isset($byCode[$kode])) {
                $row = $byCode[$kode];
                // Jangan tampilkan kode resmi yang ternyata menunjuk prodi berbeda.
                if (! self::cocok($row['nama_prodi'], $nama)) continue;
                $row['nama_prodi'] = $nama;
                $result[] = $row;
            }
        }
        return $result;
    }

    public static function cocok(string $aktual, string $resmi): bool
    {
        $a = strtolower(trim($aktual));
        return $a === strtolower($resmi) || ($resmi === 'Hukum' && $a === 'ilmu hukum');
    }
}

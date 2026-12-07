<?php
namespace App\Libraries;

use DateTimeImmutable;
use DateTimeZone;
use RuntimeException;

/** Kebijakan lokal: toleransi 3 hari kalender; tarif dari pengaturan. */
final class DendaKeterlambatan
{
    public const TOLERANSI = 3;
    private const MAX_SEN = 999999999999; // DECIMAL(12,2)

    public static function hitung(string $jatuhTempo, string $tarif, ?DateTimeImmutable $waktu = null): array
    {
        $zona = new DateTimeZone('Asia/Jayapura');
        $waktu = ($waktu ?? new DateTimeImmutable('now', $zona))->setTimezone($zona);
        $jatuh = new DateTimeImmutable($jatuhTempo, $zona);
        $hari = max(0, (int)$jatuh->setTime(0,0)->diff($waktu->setTime(0,0))->format('%r%a'));
        $kena = max(0, $hari - self::TOLERANSI);
        if (!preg_match('/^\d{1,10}(?:\.\d{1,2})?$/D', $tarif)) {
            throw new RuntimeException('Tarif denda tidak valid. Periksa Pengaturan Perpustakaan.');
        }
        $bagian = explode('.', $tarif);
        $sen = (int)$bagian[0]*100 + (int)str_pad($bagian[1] ?? '',2,'0');
        if ($kena > 0 && $sen > intdiv(self::MAX_SEN, $kena)) {
            throw new RuntimeException('Denda melebihi kapasitas database. Periksa tarif di Pengaturan Perpustakaan.');
        }
        $total = $kena * $sen;
        return ['hari_terlambat'=>$hari, 'hari_dikenai'=>$kena,
            'tarif'=>self::desimal($sen), 'jumlah'=>self::desimal($total), 'sen'=>$total];
    }

    private static function desimal(int $sen): string
    {
        return sprintf('%d.%02d', intdiv($sen,100), $sen%100);
    }
}

<?php
namespace App\Libraries;

use RuntimeException;

/** Usulan kebijakan lokal, bukan tarif resmi universitas. Nilai dalam sen. */
final class DendaKerusakan
{
    public const RINGAN = 25;
    public const BERAT = 100;
    private const TINGKAT = ['baik'=>0, 'rusak_ringan'=>1, 'rusak_berat'=>2];

    public static function hitung(string $awal, string $akhir, ?string $harga, ?string $hargaAcuan = null, string $alasanBebas = ''): array
    {
        if (!isset(self::TINGKAT[$awal], self::TINGKAT[$akhir])) {
            throw new RuntimeException('Kondisi buku tidak valid.');
        }
        $alasanBebas = trim($alasanBebas);
        if (!preg_match('/^.{0,200}$/usD', $alasanBebas)) throw new RuntimeException('Alasan bebas denda maksimal 200 karakter.');
        $kosong = ['sen'=>0, 'jumlah'=>'0.00', 'harga'=>'0.00', 'persen'=>0, 'sumber'=>'', 'catatan'=>'Kondisi tidak memburuk.'];
        if (self::TINGKAT[$akhir] <= self::TINGKAT[$awal]) return $kosong;
        if ($alasanBebas !== '') {
            $kosong['catatan'] = 'Bebas denda: '.$alasanBebas;
            return $kosong;
        }
        $sen = self::sen($harga);
        $sumber = 'harga perolehan eksemplar';
        if ($sen <= 0) {
            $sen = self::sen($hargaAcuan);
            $sumber = 'harga acuan yang diverifikasi petugas';
        }
        if ($sen <= 0) throw new RuntimeException('Harga buku belum tercatat. Isi harga acuan berdasarkan bukti harga buku sebelum menyimpan pengembalian rusak.');
        $persen = $akhir === 'rusak_ringan' ? self::RINGAN : self::BERAT;
        // Pembulatan half-up ke dua desimal; DECIMAL(12,2) aman pada PHP 64-bit.
        $total = intdiv($sen * $persen + 50, 100);
        if ($total === 0) $total = 1;
        $catatan = sprintf('Kondisi %s → %s; %d%% × Rp%s (%s).', $awal, $akhir, $persen, self::desimal($sen), $sumber);
        return ['sen'=>$total, 'jumlah'=>self::desimal($total), 'harga'=>self::desimal($sen), 'persen'=>$persen, 'sumber'=>$sumber, 'catatan'=>$catatan];
    }

    private static function sen(?string $nilai): int
    {
        $nilai = trim($nilai ?? '');
        if ($nilai === '') return 0;
        if (!preg_match('/^\d{1,10}(?:\.\d{1,2})?$/D', $nilai)) throw new RuntimeException('Harga acuan tidak valid. Masukkan angka positif maksimal 9.999.999.999,99.');
        $bagian = explode('.', $nilai);
        return (int)$bagian[0]*100 + (int)str_pad($bagian[1] ?? '',2,'0');
    }
    private static function desimal(int $sen): string
    {
        return sprintf('%d.%02d', intdiv($sen,100), $sen%100);
    }
}

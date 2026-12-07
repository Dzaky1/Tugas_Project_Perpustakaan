<?php

namespace App\Libraries;

use RuntimeException;

/** Semua nilai uang internal dalam sen (integer), tanpa aritmetika float. */
final class PembayaranDenda
{
    public static function hitung(int $sisa, int $diterima, string $metode): array
    {
        if ($sisa <= 0) throw new RuntimeException('Tagihan ini sudah lunas. Tidak ada pembayaran tambahan yang diperlukan.');
        if ($diterima <= 0 || !in_array($metode, ['tunai', 'transfer', 'qris', 'lainnya'], true)) {
            throw new RuntimeException('Masukkan jumlah uang yang lebih dari nol dan pilih metode pembayaran yang valid.');
        }
        if ($metode !== 'tunai' && $diterima > $sisa) {
            throw new RuntimeException('Pembayaran non-tunai tidak boleh melebihi sisa tagihan. Sesuaikan nominal pembayaran.');
        }
        $dibayar = min($diterima, $sisa);
        return ['dibayar' => $dibayar, 'kembalian' => $diterima - $dibayar, 'sisa' => $sisa - $dibayar];
    }

    public static function desimal(int $sen): string
    {
        return sprintf('%d.%02d', intdiv($sen, 100), $sen % 100);
    }

    public static function rupiah(int $sen): string
    {
        return 'Rp' . number_format(intdiv($sen, 100), 0, ',', '.') . ($sen % 100 ? ',' . sprintf('%02d', $sen % 100) : '');
    }
}

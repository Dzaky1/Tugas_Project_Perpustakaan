<?php

namespace App\Libraries;

use RuntimeException;

/** Penyimpanan privat foto profil; tidak bergantung pada ekstensi fileinfo. */
final class FotoProfil
{
    public const MAX_BYTES = 2097152;

    public static function mime(string $path): ?string
    {
        if (!is_file($path) || !is_readable($path)) return null;
        $size = @filesize($path);
        if ($size === false || $size < 1 || $size > self::MAX_BYTES) return null;
        $image = @getimagesize($path);
        if (!$image || $image[0] < 1 || $image[1] < 1 || $image[0] > 6000 || $image[1] > 6000) return null;
        $mime = $image['mime'] ?? '';
        if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) return null;
        // fileinfo pada PHP Windows kadang belum aktif. getimagesize tetap
        // memeriksa header gambar; file tidak pernah disajikan sebagai skrip.
        if (class_exists(\finfo::class)) {
            $detected = (new \finfo(FILEINFO_MIME_TYPE))->file($path);
            if ($detected !== $mime) return null;
        }
        return $mime;
    }

    public static function upload(string $source, string $target): void
    {
        if (!is_uploaded_file($source)) throw new RuntimeException('File sementara upload tidak ditemukan. Pilih foto kembali.');
        if (!self::mime($source)) throw new RuntimeException('Foto tidak valid. Pilih JPG, PNG atau WebP maksimal 2 MB dan 6000 × 6000 piksel.');
        $directory = dirname($target);
        if (!is_dir($directory) && !@mkdir($directory, 0750, true) && !is_dir($directory)) {
            throw new RuntimeException('Folder foto belum dapat dibuat. Buat folder writable/uploads/profil di proyek dan pastikan dapat ditulis.');
        }
        if (!is_writable($directory)) throw new RuntimeException('Folder writable/uploads/profil tidak dapat ditulis. Periksa izin Modify pada folder tersebut.');
        $temporary = $directory . DIRECTORY_SEPARATOR . bin2hex(random_bytes(16)) . '.tmp';
        $backup = null;
        $lock = @fopen($target . '.lock', 'c+b');
        if ($lock === false) throw new RuntimeException('Folder foto tidak mengizinkan pembuatan file. Periksa izin folder writable/uploads/profil.');
        try {
            if (!flock($lock, LOCK_EX)) throw new RuntimeException('Penyimpanan sedang digunakan. Coba simpan foto kembali.');
            if (!@move_uploaded_file($source, $temporary)) {
                $error = error_get_last();
                log_message('error', 'Pindah upload profil: ' . ($error['message'] ?? 'move_uploaded_file gagal'));
                throw new RuntimeException('PHP gagal memindahkan foto. Periksa folder penyimpanan dan upload_tmp_dir pada PHP.');
            }
            if (!self::mime($temporary)) throw new RuntimeException('Foto tidak terbaca setelah diunggah. Pilih foto lain.');
            // rename umumnya atomik. Windows dapat menolak mengganti target
            // yang sudah ada; simpan salinan lama terlebih dahulu jika perlu.
            if (!@rename($temporary, $target)) {
                if (!is_file($target)) throw new RuntimeException('Foto gagal dipindahkan ke folder profil. Periksa izin folder.');
                $backup = $directory . DIRECTORY_SEPARATOR . bin2hex(random_bytes(16)) . '.bak';
                if (!@rename($target, $backup)) throw new RuntimeException('Foto lama tidak dapat diganti. Periksa izin file atau tutup aplikasi yang membukanya.');
                if (!@rename($temporary, $target)) {
                    if (!@rename($backup, $target)) log_message('critical', 'Pemulihan foto profil gagal, salinan lama: ' . $backup);
                    else $backup = null;
                    throw new RuntimeException('Foto baru gagal disimpan. Foto lama dipertahankan atau tersedia sebagai salinan cadangan.');
                }
                @unlink($backup);
                $backup = null;
            }
            @chmod($target, 0640);
        } finally {
            if (is_file($temporary)) @unlink($temporary);
            // Jangan hapus backup jika proses pemulihan gagal.
            flock($lock, LOCK_UN);
            fclose($lock);
        }
    }

    public static function hapus(string $target): bool
    {
        if (!is_file($target)) return true;
        $lock = @fopen($target . '.lock', 'c+b');
        if ($lock === false) return false;
        try {
            return flock($lock, LOCK_EX) && (!is_file($target) || @unlink($target));
        } finally {
            flock($lock, LOCK_UN);
            fclose($lock);
        }
    }
}

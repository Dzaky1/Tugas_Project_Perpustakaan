<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run()
    {
        // Jalankan hanya secara sengaja setelah set variabel di .env:
        // PERPUSTAKAAN_ADMIN_PASSWORD = "password-aman-minimal-12-karakter"
        // Tidak ada password 123 atau akun admin otomatis pada halaman login.
        $password = (string) env('PERPUSTAKAAN_ADMIN_PASSWORD', '');
        if (strlen($password) < 12) {
            throw new RuntimeException('Atur PERPUSTAKAAN_ADMIN_PASSWORD (min. 12 karakter) di .env sebelum db:seed AdminSeeder.');
        }
        $username = trim((string) env('PERPUSTAKAAN_ADMIN_USERNAME', 'admin'));
        if ($username === '' || strlen($username) > 50) {
            throw new RuntimeException('Nama pengguna admin tidak valid.');
        }
        $existing = $this->db->table('users')->where('username', $username)->get()->getRowArray();
        if ($existing) {
            // Tidak mengganti akun lama secara diam-diam.
            return;
        }
        $this->db->table('users')->insert([
            'username' => $username,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'role' => 'admin',
            'status' => 'aktif',
        ]);
    }
}

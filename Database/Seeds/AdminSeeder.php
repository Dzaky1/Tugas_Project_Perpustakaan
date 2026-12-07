<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run()
    {
        $username = trim((string) env('PERPUSTAKAAN_ADMIN_USERNAME', 'admin'));
        $password = (string) env('PERPUSTAKAAN_ADMIN_PASSWORD', '');

        if ($username === '' || strlen($username) > 50 || strlen($password) < 12 || str_starts_with($password, 'GANTI_')) {
            throw new RuntimeException(
                'Set PERPUSTAKAAN_ADMIN_USERNAME dan PERPUSTAKAAN_ADMIN_PASSWORD (minimal 12 karakter) pada .env sebelum menjalankan seeder.'
            );
        }

        $existing = $this->db->table('users')->where('username', $username)
            ->get()->getRowArray();
        if ($existing) {
            // Tidak menimpa password akun yang sudah ada.
            echo "Username admin sudah terdaftar. Seeder tidak mengubah password.\n";
            return;
        }

        $this->db->table('users')->insert([
            'username'      => $username,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'role'          => 'admin',
            'status'        => 'aktif',
        ]);
        echo "Akun admin dibuat. Segera amankan konfigurasi dan jangan publikasikan .env.\n";
    }
}

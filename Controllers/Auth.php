<?php

namespace App\Controllers;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to($this->halamanSetelahLogin((string) session('role')));
        }

        // Akun admin TIDAK dibuat diam-diam ketika login dibuka.
        // Gunakan: php spark db:seed AdminSeeder
        return view('auth/login', [
            'title'       => 'Otentikasi',
            'universitas' => 'USN Papua',
        ]);
    }

    public function process()
    {
        if (! $this->validate([
            'username' => 'required|max_length[50]',
            'password' => 'required',
        ])) {
            return redirect()->back()->withInput()
                ->with('error', 'Username dan kata sandi harus diisi.');
        }

        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');
        $db       = \Config\Database::connect();
        $user     = $db->table('users')->where('username', $username)->get()->getRowArray();

        // Pesan seragam: tidak membocorkan apakah username terdaftar.
        if (! $user || $user['status'] !== 'aktif'
            || ! password_verify($password, (string) $user['password_hash'])) {
            return redirect()->back()->withInput()
                ->with('error', 'Username atau kata sandi salah, atau akun tidak aktif.');
        }

        $role = (string) $user['role'];
        if (! in_array($role, ['admin', 'petugas', 'anggota'], true)) {
            return redirect()->back()->with('error', 'Role akun tidak valid.');
        }

        session()->regenerate();
        session()->set([
            'id_user'    => (int) $user['id_user'],
            'username'   => $user['username'],
            'role'       => $role,
            'id_anggota' => $user['id_anggota'] ?? null,
            'id_petugas' => $user['id_petugas'] ?? null,
            'isLoggedIn' => true,
        ]);

        $db->table('users')->where('id_user', $user['id_user'])
            ->update(['last_login' => date('Y-m-d H:i:s')]);

        return redirect()->to($this->halamanSetelahLogin($role))
            ->with('success', 'Berhasil login!');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('login'));
    }

    private function halamanSetelahLogin(string $role): string
    {
        // View dashboard role petugas/anggota tidak disertakan pada lampiran;
        // keduanya tetap dapat masuk ke katalog publik dengan aman.
        return $role === 'admin' ? base_url('admin/dashboard') : base_url('katalog');
    }
}

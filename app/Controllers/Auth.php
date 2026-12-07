<?php

namespace App\Controllers;

class Auth extends BaseController
{
    public function login()
    {
        // Jangan pernah membuat admin/password bawaan saat halaman login diakses.
        if (session()->get('isLoggedIn')) {
            return redirect()->to(base_url(session('role') === 'admin' ? 'admin/dashboard' : 'katalog'));
        }
        return view('auth/login', ['title' => 'Otentikasi', 'universitas' => 'USN Papua']);
    }

    public function process()
    {
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');
        if ($username === '' || $password === '') {
            return redirect()->to(base_url('login'))->with('error', 'Username dan kata sandi wajib diisi.');
        }
        $db = \Config\Database::connect();
        $user = $db->table('users')->where('username', $username)->get()->getRowArray();
        if (! $user || $user['status'] !== 'aktif' || ! password_verify($password, $user['password_hash'])) {
            return redirect()->to(base_url('login'))->with('error', 'Username, kata sandi, atau status akun tidak valid.');
        }
        session()->regenerate(true);
        session()->set([
            'id_user' => (int) $user['id_user'],
            'username' => $user['username'],
            'role' => $user['role'],
            'id_petugas' => $user['id_petugas'] ?? null,
            'id_anggota' => $user['id_anggota'] ?? null,
            'isLoggedIn' => true,
        ]);
        $db->table('users')->where('id_user', $user['id_user'])
            ->update(['last_login' => date('Y-m-d H:i:s')]);
        $this->catatAktivitas('Login berhasil', 'users', $user['id_user']);
        return redirect()->to(base_url($user['role'] === 'admin' ? 'admin/dashboard' : 'katalog'))
            ->with('success', 'Berhasil masuk.');
    }

    public function logout()
    {
        $this->catatAktivitas('Logout', 'users', session('id_user'));
        session()->destroy();
        return redirect()->to(base_url('login'));
    }
}

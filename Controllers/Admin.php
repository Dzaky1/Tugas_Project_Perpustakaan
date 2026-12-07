<?php

namespace App\Controllers;

class Admin extends BaseController
{
    public function dashboard()
    {
        if ($guard = $this->adminOnly()) {
            return $guard;
        }

        $db = \Config\Database::connect();

        return view('admin/dashboard', [
            'title'          => 'Dashboard Admin',
            'universitas'    => 'Universitas Sepuluh Nopember Papua',
            'username'       => session('username'),
            'role'           => session('role'),
            'total_buku'     => $db->table('buku')->where('status', 'aktif')->countAllResults(),
            // Eksemplar yang dinonaktifkan tidak dihitung sebagai stok fisik aktif.
            'total_fisik'    => $db->table('eksemplar_buku')
                ->where('status_eksemplar !=', 'nonaktif')->countAllResults(),
            'total_anggota'  => $db->table('anggota')->where('status', 'aktif')->countAllResults(),
            'total_dipinjam' => $db->table('detail_peminjaman')
                ->where('status_item', 'dipinjam')->countAllResults(),
        ]);
    }
}

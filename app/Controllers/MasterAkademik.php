<?php

namespace App\Controllers;

use Throwable;

/** Menyediakan master FK yang diperlukan Anggota dan Sirkulasi. */
class MasterAkademik extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        if ($guard = $this->adminOnly()) return $guard;
        return view('admin/master/index', [
            'fakultas' => $this->db->table('fakultas')->orderBy('nama_fakultas')->get()->getResultArray(),
            'prodi' => $this->db->table('prodi p')
                ->select('p.kode_prodi, p.nama_prodi, p.jenjang, p.status, f.nama_fakultas')
                ->join('fakultas f', 'f.id_fakultas = p.id_fakultas')
                ->orderBy('p.nama_prodi')->get()->getResultArray(),
            'petugas' => $this->db->table('petugas')->orderBy('nama_petugas')->get()->getResultArray(),
        ]);
    }

    private function balik(string $msg, string $type = 'error')
    {
        return redirect()->to(perpus_nav_url(base_url('admin/master'), 'redirect'))->with($type, $msg);
    }

    public function simpanFakultas()
    {
        if ($guard = $this->adminOnly()) return $guard;
        if (! $this->validate(['kode_fakultas' => 'required|max_length[20]', 'nama_fakultas' => 'required|max_length[150]'])) {
            return $this->balik(implode(' ', $this->validator->getErrors()));
        }
        try {
            $this->db->table('fakultas')->insert([
                'kode_fakultas' => trim((string) $this->request->getPost('kode_fakultas')),
                'nama_fakultas' => trim((string) $this->request->getPost('nama_fakultas')),
                'status' => 'aktif',
            ]);
            return $this->balik('Fakultas berhasil ditambahkan.', 'success');
        } catch (Throwable $e) {
            log_message('error', 'Master fakultas: ' . $e->getMessage());
            return $this->balik('Fakultas gagal disimpan (kode/nama mungkin sudah terpakai).');
        }
    }

    public function simpanProdi()
    {
        if ($guard = $this->adminOnly()) return $guard;
        if (! $this->validate([
            'id_fakultas' => 'required|is_natural_no_zero',
            'kode_prodi' => 'required|max_length[20]',
            'nama_prodi' => 'required|max_length[150]',
            'jenjang' => 'permit_empty|max_length[20]',
        ])) return $this->balik(implode(' ', $this->validator->getErrors()));
        $idFakultas = (int) $this->request->getPost('id_fakultas');
        if (! $this->db->table('fakultas')->where('id_fakultas', $idFakultas)->where('status', 'aktif')->countAllResults()) {
            return $this->balik('Fakultas belum terdaftar atau nonaktif.');
        }
        try {
            $this->db->table('prodi')->insert([
                'id_fakultas' => $idFakultas,
                'kode_prodi' => trim((string) $this->request->getPost('kode_prodi')),
                'nama_prodi' => trim((string) $this->request->getPost('nama_prodi')),
                'jenjang' => trim((string) $this->request->getPost('jenjang')) ?: null,
                'status' => 'aktif',
            ]);
            return $this->balik('Program studi berhasil ditambahkan.', 'success');
        } catch (Throwable $e) {
            log_message('error', 'Master prodi: ' . $e->getMessage());
            return $this->balik('Program studi gagal disimpan (kode/nama mungkin sudah terpakai).');
        }
    }

    public function simpanPetugas()
    {
        if ($guard = $this->adminOnly()) return $guard;
        if (! $this->validate([
            'kode_petugas' => 'required|max_length[30]',
            'nama_petugas' => 'required|max_length[150]',
            'jabatan' => 'required|max_length[100]',
            'email' => 'permit_empty|valid_email|max_length[150]',
        ])) return $this->balik(implode(' ', $this->validator->getErrors()));
        try {
            $this->db->table('petugas')->insert([
                'kode_petugas' => trim((string) $this->request->getPost('kode_petugas')),
                'nama_petugas' => trim((string) $this->request->getPost('nama_petugas')),
                'jabatan' => trim((string) $this->request->getPost('jabatan')),
                'email' => trim((string) $this->request->getPost('email')) ?: null,
                'status' => 'aktif',
            ]);
            return $this->balik('Petugas berhasil ditambahkan.', 'success');
        } catch (Throwable $e) {
            log_message('error', 'Master petugas: ' . $e->getMessage());
            return $this->balik('Petugas gagal disimpan (kode/email mungkin sudah terpakai).');
        }
    }
}

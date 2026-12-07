<?php

namespace App\Controllers;

use RuntimeException;
use Throwable;

class AdminKatalog extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        if ($guard = $this->adminOnly()) {
            return $guard;
        }

        return view('admin/katalog/index', [
            'title'       => 'Manajemen Katalog & Referensi',
            'universitas' => 'USN Papua',
            'username'    => session('username'),
            'role'        => session('role'),
            'kategori'    => $this->db->table('kategori_buku')
                ->orderBy('nama_kategori', 'ASC')->get()->getResultArray(),
            'rak'         => $this->db->table('rak')
                ->orderBy('kode_rak', 'ASC')->get()->getResultArray(),
            'penerbit'    => $this->db->table('penerbit')
                ->orderBy('nama_penerbit', 'ASC')->get()->getResultArray(),
            'penulis'     => $this->db->table('penulis')
                ->orderBy('nama_penulis', 'ASC')->get()->getResultArray(),
        ]);
    }

    public function simpanKategori()
    {
        if ($guard = $this->adminOnly()) {
            return $guard;
        }
        if (! $this->validate(['nama_kategori' => 'required|max_length[100]'])) {
            return redirect()->back()->withInput()->with('error', 'Nama kategori wajib diisi.');
        }
        $nama = trim((string) $this->request->getPost('nama_kategori'));
        if ($this->db->table('kategori_buku')->where('nama_kategori', $nama)->countAllResults()) {
            return redirect()->to(base_url('admin/katalog'))
                ->with('error', 'Kategori sudah terdaftar.');
        }
        try {
            $berhasil = $this->db->table('kategori_buku')->insert([
                'nama_kategori' => $nama,
                'deskripsi'     => trim((string) $this->request->getPost('deskripsi')) ?: null,
                'status'        => 'aktif',
            ]);
            if (! $berhasil) {
                throw new RuntimeException('Insert kategori gagal.');
            }
            return redirect()->to(base_url('admin/katalog'))
                ->with('success', 'Kategori baru berhasil ditambahkan!');
        } catch (Throwable $e) {
            log_message('error', 'Kategori baru: ' . $e->getMessage());
            return redirect()->to(base_url('admin/katalog'))
                ->with('error', 'Gagal menambahkan kategori.');
        }
    }

    public function simpanRak()
    {
        if ($guard = $this->adminOnly()) {
            return $guard;
        }
        if (! $this->validate([
            'kode_rak' => 'required|max_length[30]',
            'nama_rak' => 'permit_empty|max_length[100]',
            'lokasi'   => 'permit_empty|max_length[150]',
        ])) {
            return redirect()->back()->withInput()->with('error', 'Data rak tidak valid.');
        }
        $kode = trim((string) $this->request->getPost('kode_rak'));
        if ($this->db->table('rak')->where('kode_rak', $kode)->countAllResults()) {
            return redirect()->to(base_url('admin/katalog'))
                ->with('error', 'Kode rak sudah digunakan.');
        }
        try {
            $berhasil = $this->db->table('rak')->insert([
                'kode_rak'   => $kode,
                'nama_rak'   => trim((string) $this->request->getPost('nama_rak')) ?: null,
                'lokasi'     => trim((string) $this->request->getPost('lokasi')) ?: null,
                'keterangan' => null,
                'status'     => 'aktif',
            ]);
            if (! $berhasil) {
                throw new RuntimeException('Insert rak gagal.');
            }
            return redirect()->to(base_url('admin/katalog'))
                ->with('success', 'Rak baru berhasil ditambahkan!');
        } catch (Throwable $e) {
            log_message('error', 'Rak baru: ' . $e->getMessage());
            return redirect()->to(base_url('admin/katalog'))
                ->with('error', 'Gagal menambahkan rak.');
        }
    }

    public function editKategori($id)
    {
        if ($guard = $this->adminOnly()) {
            return $guard;
        }
        $data = $this->temukan('kategori_buku', 'id_kategori_buku', (int) $id);
        return view('admin/katalog/form_referensi', [
            'title'  => 'Edit Kategori',
            'jenis'  => 'kategori',
            'data'   => $data,
            'action' => base_url('admin/katalog/edit-kategori/' . $id),
        ]);
    }

    public function updateKategori($id)
    {
        if ($guard = $this->adminOnly()) {
            return $guard;
        }
        $this->temukan('kategori_buku', 'id_kategori_buku', (int) $id);
        if (! $this->validate([
            'nama_kategori' => 'required|max_length[100]',
            'status' => 'required|in_list[aktif,nonaktif]',
        ])) {
            return redirect()->back()->withInput()->with('error', 'Data kategori tidak valid.');
        }
        $nama = trim((string) $this->request->getPost('nama_kategori'));
        $bentrok = $this->db->table('kategori_buku')->where('nama_kategori', $nama)
            ->where('id_kategori_buku !=', (int) $id)->countAllResults();
        if ($bentrok) {
            return redirect()->back()->withInput()->with('error', 'Nama kategori sudah digunakan.');
        }
        return $this->simpanUpdate('kategori_buku', 'id_kategori_buku', (int) $id, [
            'nama_kategori' => $nama,
            'deskripsi'     => trim((string) $this->request->getPost('deskripsi')) ?: null,
            'status'        => $this->request->getPost('status'),
        ], 'Kategori berhasil diperbarui.');
    }

    public function editRak($id)
    {
        if ($guard = $this->adminOnly()) {
            return $guard;
        }
        $data = $this->temukan('rak', 'id_rak', (int) $id);
        return view('admin/katalog/form_referensi', [
            'title'  => 'Edit Rak',
            'jenis'  => 'rak',
            'data'   => $data,
            'action' => base_url('admin/katalog/edit-rak/' . $id),
        ]);
    }

    public function updateRak($id)
    {
        if ($guard = $this->adminOnly()) {
            return $guard;
        }
        $this->temukan('rak', 'id_rak', (int) $id);
        if (! $this->validate([
            'kode_rak' => 'required|max_length[30]',
            'nama_rak' => 'permit_empty|max_length[100]',
            'lokasi'   => 'permit_empty|max_length[150]',
            'status'   => 'required|in_list[aktif,nonaktif]',
        ])) {
            return redirect()->back()->withInput()->with('error', 'Data rak tidak valid.');
        }
        $kode = trim((string) $this->request->getPost('kode_rak'));
        $bentrok = $this->db->table('rak')->where('kode_rak', $kode)
            ->where('id_rak !=', (int) $id)->countAllResults();
        if ($bentrok) {
            return redirect()->back()->withInput()->with('error', 'Kode rak sudah digunakan.');
        }
        return $this->simpanUpdate('rak', 'id_rak', (int) $id, [
            'kode_rak' => $kode,
            'nama_rak' => trim((string) $this->request->getPost('nama_rak')) ?: null,
            'lokasi'   => trim((string) $this->request->getPost('lokasi')) ?: null,
            'status'   => $this->request->getPost('status'),
        ], 'Rak berhasil diperbarui.');
    }

    /** Tambah penerbit melalui URL langsung, tanpa mengubah tab frontend lama. */
    public function tambahPenerbit()
    {
        if ($guard = $this->adminOnly()) {
            return $guard;
        }
        return view('admin/katalog/form_referensi', [
            'title'  => 'Tambah Penerbit',
            'jenis'  => 'penerbit',
            'data'   => ['nama_penerbit' => '', 'kota' => '', 'status' => 'aktif'],
            'action' => base_url('admin/katalog/tambah-penerbit'),
        ]);
    }

    public function simpanPenerbit()
    {
        if ($guard = $this->adminOnly()) {
            return $guard;
        }
        if (! $this->validate([
            'nama_penerbit' => 'required|max_length[150]',
            'kota'         => 'permit_empty|max_length[100]',
        ])) {
            return redirect()->back()->withInput()->with('error', 'Data penerbit tidak valid.');
        }
        $nama = trim((string) $this->request->getPost('nama_penerbit'));
        if ($this->db->table('penerbit')->where('nama_penerbit', $nama)->countAllResults()) {
            return redirect()->back()->withInput()->with('error', 'Penerbit sudah terdaftar.');
        }
        try {
            $berhasil = $this->db->table('penerbit')->insert([
                'nama_penerbit' => $nama,
                'kota'          => trim((string) $this->request->getPost('kota')) ?: null,
                'status'        => 'aktif',
            ]);
            if (! $berhasil) {
                throw new RuntimeException('Insert penerbit gagal.');
            }
            return redirect()->to(base_url('admin/katalog'))
                ->with('success', 'Penerbit baru berhasil ditambahkan.');
        } catch (Throwable $e) {
            log_message('error', 'Tambah penerbit: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Gagal menambah penerbit.');
        }
    }

    public function konfirmasiHapusKategori($id)
    {
        if ($guard = $this->adminOnly()) {
            return $guard;
        }
        $row = $this->temukan('kategori_buku', 'id_kategori_buku', (int) $id);
        return view('admin/katalog/konfirmasi_hapus', [
            'title'      => 'Hapus Kategori',
            'nama'       => $row['nama_kategori'],
            'keterangan' => 'Kategori yang sudah dipakai buku tidak bisa dihapus.',
            'action'     => base_url('admin/katalog/hapus-kategori/' . $id),
            'back'       => base_url('admin/katalog'),
        ]);
    }

    public function hapusKategori($id)
    {
        if ($guard = $this->adminOnly()) {
            return $guard;
        }
        $id = (int) $id;
        $this->temukan('kategori_buku', 'id_kategori_buku', $id);
        if ($this->db->table('buku')->where('id_kategori_buku', $id)->countAllResults()) {
            return redirect()->to(base_url('admin/katalog'))
                ->with('error', 'Kategori tidak bisa dihapus karena sudah dipakai oleh buku.');
        }
        return $this->hapusReferensi('kategori_buku', 'id_kategori_buku', $id,
            'Kategori berhasil dihapus.');
    }

    public function konfirmasiHapusRak($id)
    {
        if ($guard = $this->adminOnly()) {
            return $guard;
        }
        $row = $this->temukan('rak', 'id_rak', (int) $id);
        return view('admin/katalog/konfirmasi_hapus', [
            'title'      => 'Hapus Rak',
            'nama'       => $row['nama_rak'] ?: $row['kode_rak'],
            'keterangan' => 'Rak yang masih ditautkan ke eksemplar tidak bisa dihapus.',
            'action'     => base_url('admin/katalog/hapus-rak/' . $id),
            'back'       => base_url('admin/katalog'),
        ]);
    }

    public function hapusRak($id)
    {
        if ($guard = $this->adminOnly()) {
            return $guard;
        }
        $id = (int) $id;
        $this->temukan('rak', 'id_rak', $id);
        if ($this->db->table('eksemplar_buku')->where('id_rak', $id)->countAllResults()) {
            return redirect()->to(base_url('admin/katalog'))
                ->with('error', 'Rak tidak bisa dihapus karena masih digunakan eksemplar buku.');
        }
        return $this->hapusReferensi('rak', 'id_rak', $id,
            'Rak berhasil dihapus.');
    }

    private function temukan(string $tabel, string $kolom, int $id): array
    {
        $row = $this->db->table($tabel)->where($kolom, $id)->get()->getRowArray();
        if (! $row) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        return $row;
    }

    private function simpanUpdate(string $tabel, string $kolom, int $id,
        array $data, string $pesan)
    {
        try {
            if (! $this->db->table($tabel)->where($kolom, $id)->update($data)) {
                throw new RuntimeException('Update gagal.');
            }
            return redirect()->to(base_url('admin/katalog'))->with('success', $pesan);
        } catch (Throwable $e) {
            log_message('error', 'Update referensi ' . $tabel . ': ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui data.');
        }
    }

    private function hapusReferensi(string $tabel, string $kolom, int $id, string $pesan)
    {
        try {
            if (! $this->db->table($tabel)->where($kolom, $id)->delete()) {
                throw new RuntimeException('Delete gagal.');
            }
            return redirect()->to(base_url('admin/katalog'))->with('success', $pesan);
        } catch (Throwable $e) {
            log_message('error', 'Hapus referensi ' . $tabel . ': ' . $e->getMessage());
            return redirect()->to(base_url('admin/katalog'))
                ->with('error', 'Data tidak bisa dihapus karena masih memiliki relasi.');
        }
    }
}

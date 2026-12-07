<?php

namespace App\Controllers;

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
        if ($guard = $this->adminOnly()) return $guard;

        return view('admin/katalog/index', [
            'title'       => 'Manajemen Katalog & Referensi',
            'universitas' => 'USN Papua',
            'username'    => session('username'),
            'role'        => session('role'),
            'kategori'    => $this->db->table('kategori_buku')->orderBy('nama_kategori')->get()->getResultArray(),
            'rak'         => $this->db->table('rak')->orderBy('kode_rak')->get()->getResultArray(),
            'penerbit'    => $this->db->table('penerbit')->orderBy('nama_penerbit')->get()->getResultArray(),
            'penulis'     => $this->db->table('penulis')->orderBy('nama_penulis')->get()->getResultArray(),
        ]);
    }

    private function kembali(string $pesan, string $tipe = 'error')
    {
        return redirect()->to(perpus_nav_url(base_url('admin/katalog'), 'redirect'))->with($tipe, $pesan);
    }

    public function simpanKategori()
    {
        if ($guard = $this->adminOnly()) return $guard;
        if (! $this->validate(['nama_kategori' => 'required|max_length[100]'])) {
            return $this->kembali(implode(' ', $this->validator->getErrors()));
        }
        $nama = trim((string) $this->request->getPost('nama_kategori'));
        if ($this->db->table('kategori_buku')->where('nama_kategori', $nama)->countAllResults()) {
            return $this->kembali('Nama kategori sudah terdaftar.');
        }
        try {
            $ok = $this->db->table('kategori_buku')->insert([
                'nama_kategori' => $nama,
                'deskripsi' => trim((string) $this->request->getPost('deskripsi')) ?: null,
                'status' => 'aktif',
            ]);
            if (! $ok) throw new \RuntimeException('Insert kategori gagal.');
            return $this->kembali('Kategori berhasil ditambahkan.', 'success');
        } catch (Throwable $e) {
            log_message('error', 'Simpan kategori: ' . $e->getMessage());
            return $this->kembali('Kategori gagal disimpan. Periksa nama kategori.');
        }
    }

    public function editKategori(int $id)
    {
        if ($guard = $this->adminOnly()) return $guard;
        $data = $this->db->table('kategori_buku')->where('id_kategori_buku', $id)->get()->getRowArray();
        if (! $data) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        return view('admin/katalog/form_referensi', [
            'title' => 'Edit Kategori', 'jenis' => 'kategori', 'data' => $data,
            'action' => base_url('admin/katalog/update-kategori/' . $id),
        ]);
    }

    public function updateKategori(int $id)
    {
        if ($guard = $this->adminOnly()) return $guard;
        if (! $this->validate(['nama_kategori' => 'required|max_length[100]', 'status' => 'required|in_list[aktif,nonaktif]'])) {
            return redirect()->to(perpus_nav_url(base_url('admin/katalog/edit-kategori/' . $id), 'redirect'))->with('error', implode(' ', $this->validator->getErrors()));
        }
        $lama = $this->db->table('kategori_buku')->where('id_kategori_buku', $id)->get()->getRowArray();
        if (! $lama) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        $nama = trim((string) $this->request->getPost('nama_kategori'));
        $status = (string) $this->request->getPost('status');
        if ($status === 'nonaktif' && $this->db->table('buku')->where('id_kategori_buku', $id)->where('status', 'aktif')->countAllResults()) {
            return $this->kembali('Kategori masih digunakan oleh buku aktif.');
        }
        if ($this->db->table('kategori_buku')->where('nama_kategori', $nama)->where('id_kategori_buku !=', $id)->countAllResults()) {
            return $this->kembali('Nama kategori sudah dipakai.');
        }
        try {
            $this->db->table('kategori_buku')->where('id_kategori_buku', $id)->update([
                'nama_kategori' => $nama,
                'deskripsi' => trim((string) $this->request->getPost('deskripsi')) ?: null,
                'status' => $status,
            ]);
            return $this->kembali('Kategori diperbarui.', 'success');
        } catch (Throwable $e) {
            log_message('error', 'Update kategori: ' . $e->getMessage());
            return $this->kembali('Kategori gagal diperbarui.');
        }
    }

    public function hapusKategori(int $id)
    {
        if ($guard = $this->adminOnly()) return $guard;
        $data = $this->db->table('kategori_buku')->where('id_kategori_buku', $id)->get()->getRowArray();
        if (! $data) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        return view('admin/katalog/konfirmasi_hapus', [
            'title' => 'Nonaktifkan Kategori', 'nama' => $data['nama_kategori'],
            'keterangan' => 'Kategori dinonaktifkan (tidak dihapus fisik). Kategori yang masih digunakan oleh buku aktif tidak dapat dinonaktifkan.',
            'action' => base_url('admin/katalog/hapus-kategori/' . $id),
            'back' => base_url('admin/katalog'),
        ]);
    }

    public function prosesHapusKategori(int $id)
    {
        if ($guard = $this->adminOnly()) return $guard;
        if ($this->db->table('buku')->where('id_kategori_buku', $id)->where('status', 'aktif')->countAllResults()) {
            return $this->kembali('Kategori masih digunakan buku aktif; pindahkan buku ke kategori lain dahulu.');
        }
        $this->db->table('kategori_buku')->where('id_kategori_buku', $id)->update(['status' => 'nonaktif']);
        return $this->kembali('Kategori dinonaktifkan; data historis tetap aman.', 'success');
    }

    public function simpanRak()
    {
        if ($guard = $this->adminOnly()) return $guard;
        if (! $this->validate(['kode_rak' => 'required|max_length[30]', 'nama_rak' => 'permit_empty|max_length[100]'])) {
            return $this->kembali(implode(' ', $this->validator->getErrors()));
        }
        $kode = trim((string) $this->request->getPost('kode_rak'));
        if ($this->db->table('rak')->where('kode_rak', $kode)->countAllResults()) return $this->kembali('Kode rak sudah terdaftar.');
        try {
            $ok = $this->db->table('rak')->insert([
                'kode_rak' => $kode,
                'nama_rak' => trim((string) $this->request->getPost('nama_rak')) ?: null,
                'lokasi' => trim((string) $this->request->getPost('lokasi')) ?: null,
                'keterangan' => null,
                'status' => 'aktif',
            ]);
            if (! $ok) throw new \RuntimeException('Insert rak gagal.');
            return $this->kembali('Rak berhasil ditambahkan dan tersedia di Tambah Buku.', 'success');
        } catch (Throwable $e) {
            log_message('error', 'Simpan rak: ' . $e->getMessage());
            return $this->kembali('Rak gagal disimpan.');
        }
    }

    public function editRak(int $id)
    {
        if ($guard = $this->adminOnly()) return $guard;
        $data = $this->db->table('rak')->where('id_rak', $id)->get()->getRowArray();
        if (! $data) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        return view('admin/katalog/form_referensi', [
            'title' => 'Edit Rak', 'jenis' => 'rak', 'data' => $data,
            'action' => base_url('admin/katalog/update-rak/' . $id),
        ]);
    }

    public function updateRak(int $id)
    {
        if ($guard = $this->adminOnly()) return $guard;
        if (! $this->validate(['kode_rak' => 'required|max_length[30]', 'status' => 'required|in_list[aktif,nonaktif]'])) {
            return $this->kembali(implode(' ', $this->validator->getErrors()));
        }
        $kode = trim((string) $this->request->getPost('kode_rak'));
        $status = (string) $this->request->getPost('status');
        if ($status === 'nonaktif' && $this->db->table('eksemplar_buku')->where('id_rak', $id)
            ->whereIn('status_eksemplar', ['tersedia', 'dipinjam', 'dipesan', 'perbaikan'])->countAllResults()) {
            return $this->kembali('Rak masih digunakan oleh eksemplar aktif.');
        }
        if ($this->db->table('rak')->where('kode_rak', $kode)->where('id_rak !=', $id)->countAllResults()) {
            return $this->kembali('Kode rak sudah dipakai.');
        }
        $this->db->table('rak')->where('id_rak', $id)->update([
            'kode_rak' => $kode,
            'nama_rak' => trim((string) $this->request->getPost('nama_rak')) ?: null,
            'lokasi' => trim((string) $this->request->getPost('lokasi')) ?: null,
            'status' => $status,
        ]);
        return $this->kembali('Rak berhasil diperbarui.', 'success');
    }

    public function hapusRak(int $id)
    {
        if ($guard = $this->adminOnly()) return $guard;
        $data = $this->db->table('rak')->where('id_rak', $id)->get()->getRowArray();
        if (! $data) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        return view('admin/katalog/konfirmasi_hapus', [
            'title' => 'Nonaktifkan Rak', 'nama' => $data['kode_rak'],
            'keterangan' => 'Rak akan dinonaktifkan tanpa menghapus data. Rak yang masih digunakan eksemplar aktif harus dikosongkan dahulu.',
            'action' => base_url('admin/katalog/hapus-rak/' . $id),
            'back' => base_url('admin/katalog'),
        ]);
    }

    public function prosesHapusRak(int $id)
    {
        if ($guard = $this->adminOnly()) return $guard;
        if ($this->db->table('eksemplar_buku')->where('id_rak', $id)
            ->whereIn('status_eksemplar', ['tersedia', 'dipinjam', 'dipesan', 'perbaikan'])->countAllResults()) {
            return $this->kembali('Rak masih dipakai eksemplar aktif. Pindahkan buku dahulu.');
        }
        $this->db->table('rak')->where('id_rak', $id)->update(['status' => 'nonaktif']);
        return $this->kembali('Rak dinonaktifkan tanpa menghapus data buku.', 'success');
    }
}

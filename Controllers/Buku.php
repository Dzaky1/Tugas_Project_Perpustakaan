<?php

namespace App\Controllers;

use App\Models\BukuModel;
use RuntimeException;
use Throwable;

class Buku extends BaseController
{
    protected BukuModel $bukuModel;
    protected $db;

    public function __construct()
    {
        $this->bukuModel = new BukuModel();
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        if ($guard = $this->adminOnly()) {
            return $guard;
        }

        return view('admin/buku/index', [
            'title'       => 'Data Master Buku',
            'universitas' => 'Universitas Sepuluh Nopember Papua',
            'username'    => session('username'),
            'role'        => session('role'),
            'buku'        => $this->bukuModel->getKatalogBuku(),
        ]);
    }

    public function cetak()
    {
        if ($guard = $this->adminOnly()) {
            return $guard;
        }

        return view('admin/buku/cetak', [
            'title' => 'Cetak Rekap Buku',
            'buku'  => $this->bukuModel->getKatalogBuku(),
        ]);
    }

    public function tambah()
    {
        if ($guard = $this->adminOnly()) {
            return $guard;
        }

        return view('admin/buku/tambah', $this->dataForm('Tambah Buku'));
    }

    public function edit($id)
    {
        if ($guard = $this->adminOnly()) {
            return $guard;
        }

        $buku = $this->bukuModel->getKatalogBuku((int) $id);
        if (! $buku || $buku['status'] !== 'aktif') {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('admin/buku/edit', array_merge($this->dataForm('Edit Data Buku'), [
            'buku' => $buku,
        ]));
    }

    private function dataForm(string $title): array
    {
        // id_kategori adalah alias untuk kompatibilitas dengan view ORIGINAL,
        // tetapi nama kolom asli pada database adalah id_kategori_buku.
        return [
            'title'           => $title,
            'universitas'     => 'Universitas Sepuluh Nopember Papua',
            'validation'      => $this->validasiUntukTampilan(),
            'kategori_buku'   => $this->db->table('kategori_buku')
                ->select('id_kategori_buku, id_kategori_buku AS id_kategori, nama_kategori')
                ->where('status', 'aktif')->orderBy('nama_kategori', 'ASC')
                ->get()->getResultArray(),
            // Tampilkan semua rak agar data yang sudah terdaftar terlihat,
            // termasuk rak tanpa nama (view akan memakai kode_rak sebagai label).
            // Rak nonaktif tampil sebagai informasi, tetapi tidak dapat dipilih.
            'rak_buku'        => $this->db->table('rak')
                ->orderBy('kode_rak', 'ASC')
                ->get()->getResultArray(),
            'daftar_penerbit' => $this->db->table('penerbit')
                ->where('status', 'aktif')->orderBy('nama_penerbit', 'ASC')
                ->get()->getResultArray(),
        ];
    }

    /**
     * Frontend lama memanggil $validation->hasError() / getError().
     * Adapter ini memulihkan pesan dari array sederhana, bukan menyimpan
     * objek Validation (yang dapat menyimpan objek UploadedFile) ke session.
     */
    private function validasiUntukTampilan(): object
    {
        $errors = session()->getFlashdata('form_errors');
        if (! is_array($errors)) {
            $errors = [];
        }

        return new class($errors) {
            public function __construct(private array $errors) {}

            public function hasError(string $field): bool
            {
                return isset($this->errors[$field]) && $this->errors[$field] !== '';
            }

            public function getError(string $field): string
            {
                return (string) ($this->errors[$field] ?? '');
            }
        };
    }

    /**
     * Redirect aman untuk multipart/form-data:
     * hanya nilai teks POST yang disimpan sebagai old() ke session.
     * NEVER menyimpan UploadedFile atau object Validation di session.
     * Dengan redirect eksplisit, gagal validasi di /simpan tidak kembali
     * ke URL POST dan pesan error dapat tampil di halaman form.
     */
    private function kembaliKeForm(?int $idBuku = null, array $errors = [], ?string $pesan = null)
    {
        $old = [];
        foreach ([
            'judul', 'penulis', 'id_penerbit', 'nama_penerbit_baru',
            'isbn', 'id_kategori', 'id_rak', 'tahun_terbit', 'stok',
        ] as $field) {
            $value = $this->request->getPost($field);
            if (is_scalar($value) || $value === null) {
                $old[$field] = $value === null ? '' : (string) $value;
            }
        }

        $session = session();
        // Bersihkan flashdata lama yang salah sebelum session disimpan lagi.
        $session->remove('validation');
        $session->setFlashdata('_ci_old_input', ['get' => [], 'post' => $old]);
        if ($errors !== []) {
            $session->setFlashdata('form_errors', $errors);
        }
        if ($pesan !== null) {
            $session->setFlashdata('error', $pesan);
        }

        $url = $idBuku === null ? 'admin/buku/tambah' : 'admin/buku/edit/' . $idBuku;
        return redirect()->to(base_url($url));
    }

    private function validasiForm(?int $idBuku = null): bool
    {
        $pilihanPenerbit = trim((string) $this->request->getPost('id_penerbit'));
        $menambahPenerbit = $pilihanPenerbit === '__baru__';
        $rules = [
            'judul'        => 'required|max_length[255]',
            'penulis'      => 'required|max_length[150]',
            'isbn'         => 'permit_empty|max_length[20]',
            'id_kategori'  => 'required|is_natural_no_zero',
            'id_rak'       => 'permit_empty|is_natural_no_zero',
            'id_penerbit'  => $menambahPenerbit
                ? 'required|in_list[__baru__]' : 'permit_empty|is_natural_no_zero',
            'nama_penerbit_baru' => $menambahPenerbit
                ? 'required|max_length[150]' : 'permit_empty|max_length[150]',
            'tahun_terbit' => 'permit_empty|integer|greater_than_equal_to[1901]|less_than_equal_to[2155]',
            'stok'         => 'required|is_natural|less_than_equal_to[10000]',
        ];

        $file = $this->request->getFile('sampul');
        if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            $rules['sampul'] = 'uploaded[sampul]|is_image[sampul]'
                . '|mime_in[sampul,image/jpg,image/jpeg,image/png]'
                . '|max_size[sampul,2048]';
        }

        if (! $this->validate($rules)) {
            // Jangan diam-diam redirect: simpan pesan validasi sederhana
            // (bukan objek UploadedFile) untuk ditampilkan pada form.
            log_message('warning', 'Validasi buku ditolak: ' . json_encode(
                \Config\Services::validation()->getErrors(), JSON_UNESCAPED_UNICODE
            ));
            return false;
        }

        $kategori = (int) $this->request->getPost('id_kategori');
        $penerbit = $menambahPenerbit ? 0 : (int) $pilihanPenerbit;
        $rak      = (int) $this->request->getPost('id_rak');

        if ($menambahPenerbit && trim((string) $this->request->getPost('nama_penerbit_baru')) === '') {
            session()->setFlashdata('error', 'Masukkan nama penerbit baru.');
            return false;
        }

        // Memastikan relasi benar-benar menunjuk record yang aktif.
        if (! $this->db->table('kategori_buku')->where('id_kategori_buku', $kategori)
            ->where('status', 'aktif')->countAllResults()) {
            session()->setFlashdata('error', 'Kategori buku yang dipilih tidak ditemukan.');
            return false;
        }
        if ($penerbit && ! $this->db->table('penerbit')->where('id_penerbit', $penerbit)
            ->where('status', 'aktif')->countAllResults()) {
            session()->setFlashdata('error', 'Penerbit yang dipilih tidak ditemukan.');
            return false;
        }
        if ($rak && ! $this->db->table('rak')->where('id_rak', $rak)
            ->where('status', 'aktif')->countAllResults()) {
            session()->setFlashdata('error', 'Rak buku yang dipilih tidak ditemukan.');
            return false;
        }

        // Kolom ISBN UNIQUE pada database; string kosong dinormalisasi ke NULL.
        $isbn = trim((string) $this->request->getPost('isbn'));
        if ($isbn !== '') {
            $query = $this->db->table('buku')->where('isbn', $isbn);
            if ($idBuku !== null) {
                $query->where('id_buku !=', $idBuku);
            }
            if ($query->countAllResults()) {
                session()->setFlashdata('error', 'ISBN sudah digunakan buku lain.');
                return false;
            }
        }

        return true;
    }

    /**
     * Dipanggil setelah transBegin(): penerbit baru dan buku tersimpan atomik.
     * Penerbit yang sudah ada dipakai ulang (termasuk reaktivasi jika dipilih
     * sebagai penerbit baru) agar UNIQUE nama_penerbit tidak dilanggar.
     */
    private function tentukanPenerbit(): ?int
    {
        $pilihan = trim((string) $this->request->getPost('id_penerbit'));
        if ($pilihan === '') {
            return null;
        }
        if ($pilihan !== '__baru__') {
            return (int) $pilihan;
        }

        $nama = trim((string) $this->request->getPost('nama_penerbit_baru'));
        if ($nama === '') {
            throw new RuntimeException('Nama penerbit baru wajib diisi.');
        }
        $terdaftar = $this->db->table('penerbit')
            ->where('nama_penerbit', $nama)->get()->getRowArray();

        if ($terdaftar) {
            if ($terdaftar['status'] !== 'aktif') {
                $this->cekQuery($this->db->table('penerbit')
                    ->where('id_penerbit', $terdaftar['id_penerbit'])
                    ->update(['status' => 'aktif']), 'Gagal mengaktifkan penerbit.');
            }
            return (int) $terdaftar['id_penerbit'];
        }

        $this->cekQuery($this->db->table('penerbit')->insert([
            'nama_penerbit' => $nama,
            'kota' => null,
            'status' => 'aktif',
        ]), 'Gagal menyimpan penerbit baru.');

        return (int) $this->db->insertID();
    }

    private function isiBuku(?string $namaSampul = null, ?int $idPenerbit = null): array
    {
        $isbn  = trim((string) $this->request->getPost('isbn'));
        $tahun = trim((string) $this->request->getPost('tahun_terbit'));

        $data = [
            'id_kategori_buku' => (int) $this->request->getPost('id_kategori'),
            'id_penerbit'      => $idPenerbit,
            'judul'            => trim((string) $this->request->getPost('judul')),
            'isbn'             => $isbn !== '' ? $isbn : null,
            'tahun_terbit'     => $tahun !== '' ? $tahun : null,
        ];

        if ($namaSampul !== null) {
            $data['cover_image'] = $namaSampul;
        }
        return $data;
    }

    private function rakTerpilih(): ?int
    {
        $nilai = trim((string) $this->request->getPost('id_rak'));
        return $nilai !== '' ? (int) $nilai : null;
    }

    /** @return string|null Nama berkas baru; null jika sampul tidak diubah. */
    private function unggahSampul(): ?string
    {
        $file = $this->request->getFile('sampul');
        if (! $file || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if (! $file->isValid() || $file->hasMoved()) {
            throw new RuntimeException('Sampul tidak berhasil diunggah.');
        }

        $folder = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'sampul';
        if (! is_dir($folder) && ! mkdir($folder, 0755, true) && ! is_dir($folder)) {
            throw new RuntimeException('Folder sampul gagal dibuat.');
        }

        $nama = $file->getRandomName();
        $file->move($folder, $nama);
        return $nama;
    }

    private function hapusFileSampul(?string $nama): void
    {
        if (! $nama) {
            return;
        }
        $path = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'sampul'
            . DIRECTORY_SEPARATOR . basename($nama);
        if (is_file($path)) {
            @unlink($path);
        }
    }

    private function cekQuery(bool $berhasil, string $pesan): void
    {
        if (! $berhasil) {
            throw new RuntimeException($pesan);
        }
    }

    /** Penulis disimpan ke tabel penulis dan buku_penulis, bukan kolom buku. */
    private function sambungkanPenulis(int $idBuku, string $namaPenulis): void
    {
        $namaPenulis = trim($namaPenulis);
        $penulis     = $this->db->table('penulis')
            ->where('nama_penulis', $namaPenulis)->get()->getRowArray();

        if ($penulis) {
            $idPenulis = (int) $penulis['id_penulis'];
        } else {
            $this->cekQuery($this->db->table('penulis')
                ->insert(['nama_penulis' => $namaPenulis]), 'Gagal menyimpan penulis.');
            $idPenulis = (int) $this->db->insertID();
        }

        // Update menggunakan delete + insert dalam satu transaksi.
        $this->cekQuery($this->db->table('buku_penulis')->where('id_buku', $idBuku)
            ->delete(), 'Gagal memperbarui relasi penulis.');
        $this->cekQuery($this->db->table('buku_penulis')->insert([
            'id_buku'    => $idBuku,
            'id_penulis' => $idPenulis,
        ]), 'Gagal mengaitkan buku dengan penulis.');
    }

    private function tambahEksemplar(int $idBuku, ?int $idRak, int $jumlah): void
    {
        for ($i = 0; $i < $jumlah; $i++) {
            // Barcode dihasilkan acak; tidak bergantung pada time() per detik.
            $barcode = 'B' . str_pad((string) $idBuku, 6, '0', STR_PAD_LEFT)
                . '-' . strtoupper(bin2hex(random_bytes(8)));
            $this->cekQuery($this->db->table('eksemplar_buku')->insert([
                'id_buku'          => $idBuku,
                'id_rak'           => $idRak,
                'barcode'          => $barcode,
                'status_eksemplar' => 'tersedia',
            ]), 'Gagal menambah eksemplar fisik.');
        }
    }

    public function simpan()
    {
        if ($guard = $this->adminOnly()) {
            return $guard;
        }
        if (! $this->validasiForm()) {
            return $this->kembaliKeForm(null, \Config\Services::validation()->getErrors());
        }

        $namaBaru = null;
        try {
            $namaBaru = $this->unggahSampul();
            $this->db->transBegin();

            $dataBuku           = $this->isiBuku($namaBaru, $this->tentukanPenerbit());
            $dataBuku['status'] = 'aktif';
            $this->cekQuery($this->db->table('buku')->insert($dataBuku),
                'Gagal menyimpan buku utama.');
            $idBuku = (int) $this->db->insertID();

            $this->sambungkanPenulis($idBuku, (string) $this->request->getPost('penulis'));
            $this->tambahEksemplar($idBuku, $this->rakTerpilih(),
                (int) $this->request->getPost('stok'));

            if ($this->db->transStatus() === false) {
                throw new RuntimeException('Transaksi database gagal.');
            }
            if (! $this->db->transCommit()) {
                throw new RuntimeException('Database tidak berhasil melakukan commit.');
            }
            return redirect()->to(base_url('admin/buku'))
                ->with('success', 'Buku dan eksemplarnya berhasil ditambahkan!');
        } catch (Throwable $e) {
            $this->db->transRollback();
            $this->hapusFileSampul($namaBaru);
            log_message('error', 'Simpan buku: ' . $e->getMessage());
            return $this->kembaliKeForm(null, [],
                ENVIRONMENT === 'development'
                    ? 'Gagal menyimpan buku: ' . $e->getMessage()
                    : 'Gagal menyimpan buku. Periksa log aplikasi atau hubungi administrator.');
        }
    }

    public function update($id)
    {
        if ($guard = $this->adminOnly()) {
            return $guard;
        }
        $id = (int) $id;
        $bukuLama = $this->bukuModel->getKatalogBuku($id);
        if (! $bukuLama || $bukuLama['status'] !== 'aktif') {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        if (! $this->validasiForm($id)) {
            return $this->kembaliKeForm($id, \Config\Services::validation()->getErrors());
        }

        $namaBaru = null;
        try {
            $namaBaru = $this->unggahSampul();
            $this->db->transBegin();

            // Lock serialisasi pembaruan stok pada satu judul buku.
            $this->db->query('SELECT id_buku FROM buku WHERE id_buku = ? FOR UPDATE', [$id]);
            $eksemplar = $this->db->query(
                'SELECT id_eksemplar, status_eksemplar FROM eksemplar_buku WHERE id_buku = ? FOR UPDATE',
                [$id]
            )->getResultArray();
            $aktif = array_values(array_filter($eksemplar,
                static fn (array $e) => $e['status_eksemplar'] !== 'nonaktif'));
            $stokLama = count($aktif);
            $stokBaru = (int) $this->request->getPost('stok');
            $idRak = $this->rakTerpilih();

            $dataBuku = $this->isiBuku($namaBaru, $this->tentukanPenerbit());
            $this->cekQuery($this->db->table('buku')->where('id_buku', $id)
                ->update($dataBuku), 'Gagal memperbarui data buku.');
            // Jangan merusak relasi multi-penulis bila teks pada form tidak diubah.
            // Form lama hanya menyediakan satu kolom penulis.
            $namaPenulisBaru = trim((string) $this->request->getPost('penulis'));
            if ($namaPenulisBaru !== trim((string) ($bukuLama['pengarang'] ?? ''))) {
                $this->sambungkanPenulis($id, $namaPenulisBaru);
            }

            // Pilihan rak pada form berlaku bagi semua eksemplar aktif judul ini.
            $this->cekQuery($this->db->table('eksemplar_buku')->where('id_buku', $id)
                ->where('status_eksemplar !=', 'nonaktif')
                ->update(['id_rak' => $idRak]), 'Gagal mengubah lokasi rak.');

            if ($stokBaru > $stokLama) {
                $this->tambahEksemplar($id, $idRak, $stokBaru - $stokLama);
            } elseif ($stokBaru < $stokLama) {
                $selisih = $stokLama - $stokBaru;
                $tersedia = array_values(array_filter($aktif,
                    static fn (array $e) => $e['status_eksemplar'] === 'tersedia'));
                if (count($tersedia) < $selisih) {
                    throw new RuntimeException('Stok tidak bisa dikurangi karena sebagian eksemplar sedang dipinjam/dipesan atau dalam kondisi lain.');
                }

                $idNonaktif = array_map(static fn (array $e) => (int) $e['id_eksemplar'],
                    array_slice($tersedia, 0, $selisih));
                // Jangan DELETE: copy mungkin ditautkan pada riwayat peminjaman.
                $this->cekQuery($this->db->table('eksemplar_buku')
                    ->whereIn('id_eksemplar', $idNonaktif)
                    ->update(['status_eksemplar' => 'nonaktif']),
                    'Gagal mengurangi stok.');
            }

            if ($this->db->transStatus() === false) {
                throw new RuntimeException('Transaksi database gagal.');
            }
            if (! $this->db->transCommit()) {
                throw new RuntimeException('Database tidak berhasil melakukan commit.');
            }
            if ($namaBaru !== null) {
                $this->hapusFileSampul($bukuLama['cover_image'] ?? null);
            }
            return redirect()->to(base_url('admin/buku'))
                ->with('success', 'Data buku, relasi, dan stok berhasil diperbarui!');
        } catch (Throwable $e) {
            $this->db->transRollback();
            $this->hapusFileSampul($namaBaru);
            log_message('error', 'Update buku ' . $id . ': ' . $e->getMessage());
            return $this->kembaliKeForm($id, [],
                $e instanceof RuntimeException
                    ? $e->getMessage() : 'Gagal memperbarui buku. Periksa data dan koneksi database.');
        }
    }

    public function konfirmasiHapus($id)
    {
        if ($guard = $this->adminOnly()) {
            return $guard;
        }
        $buku = $this->bukuModel->getKatalogBuku((int) $id);
        if (! $buku || $buku['status'] !== 'aktif') {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        return view('admin/katalog/konfirmasi_hapus', [
            'title'      => 'Konfirmasi Hapus Buku',
            'nama'       => $buku['judul'],
            'keterangan' => 'Buku akan disembunyikan dari katalog. Riwayat peminjaman tetap disimpan.',
            'action'     => base_url('admin/buku/hapus/' . $id),
            'back'       => base_url('admin/buku'),
        ]);
    }

    /** Hapus secara logis, agar foreign key dan audit riwayat tetap utuh. */
    public function hapus($id)
    {
        if ($guard = $this->adminOnly()) {
            return $guard;
        }
        $id   = (int) $id;
        $buku = $this->bukuModel->getKatalogBuku($id);
        if (! $buku || $buku['status'] !== 'aktif') {
            return redirect()->to(base_url('admin/buku'))
                ->with('error', 'Buku tidak ditemukan atau sudah nonaktif.');
        }

        try {
            $this->db->transBegin();
            $this->cekQuery($this->db->table('buku')->where('id_buku', $id)
                ->update(['status' => 'nonaktif']), 'Gagal menonaktifkan buku.');
            $this->cekQuery($this->db->table('eksemplar_buku')
                ->where('id_buku', $id)->where('status_eksemplar', 'tersedia')
                ->update(['status_eksemplar' => 'nonaktif']), 'Gagal menonaktifkan eksemplar.');
            if ($this->db->transStatus() === false) {
                throw new RuntimeException('Transaksi database gagal.');
            }
            if (! $this->db->transCommit()) {
                throw new RuntimeException('Database tidak berhasil melakukan commit.');
            }
            return redirect()->to(base_url('admin/buku'))
                ->with('success', 'Buku dihapus dari katalog; riwayat tetap aman.');
        } catch (Throwable $e) {
            $this->db->transRollback();
            log_message('error', 'Hapus buku ' . $id . ': ' . $e->getMessage());
            return redirect()->to(base_url('admin/buku'))
                ->with('error', 'Buku belum berhasil dinonaktifkan.');
        }
    }
}

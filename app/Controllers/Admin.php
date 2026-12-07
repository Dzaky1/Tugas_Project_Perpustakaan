<?php

namespace App\Controllers;

use Throwable;
use App\Libraries\ProdiUsn;
use App\Libraries\FotoProfil;

class Admin extends BaseController
{
    public function dashboard()
    {
        if ($guard = $this->adminOnly()) return $guard;
        $db = \Config\Database::connect();
        $idFoto = $this->idAdminFoto();
        $fotoProfilAda = $idFoto > 0 && $this->mimeFotoProfil($this->pathFotoProfil($idFoto)) !== null;
        return view('admin/dashboard', [
            'fotoProfilAda' => $fotoProfilAda,
            'title' => 'Dashboard Admin',
            'universitas' => 'Universitas Sepuluh Nopember Papua',
            'username' => session('username'),
            'role' => session('role'),
            'total_buku' => $db->table('buku')->where('status', 'aktif')->countAllResults(),
            'total_fisik' => $db->table('eksemplar_buku e')
                ->join('buku b', 'b.id_buku = e.id_buku')
                ->where('b.status', 'aktif')->where('e.status_eksemplar !=', 'nonaktif')
                ->countAllResults(),
            'total_anggota' => $db->table('anggota')->where('status','aktif')->countAllResults(),
            'total_dipinjam' => $db->table('detail_peminjaman')->where('status_item', 'dipinjam')->countAllResults(),
        ]);
    }

    public function profil()
    {
        if ($guard = $this->adminOnly()) return $guard;
        $user = \Config\Database::connect()->table('users')
            ->select('username, role, status, last_login, created_at')
            ->where('id_user', (int) session('id_user'))->get()->getRowArray();
        return view('admin/profil/index', [
            'user' => $user,
            'fotoProfilAda' => $user && is_file($this->pathFotoProfil((int) session('id_user'))),
        ]);
    }

    // Foto berada di luar public/; identitas selalu dari akun yang sedang login.
    private function pathFotoProfil(int $id): string
    {
        return WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . 'profil' . DIRECTORY_SEPARATOR . $id . '.img';
    }

    private function idAdminFoto(): int
    {
        $id = (int) session('id_user');
        if ($id < 1 || ! \Config\Database::connect()->table('users')
            ->where('id_user', $id)->where('role', 'admin')->where('status', 'aktif')->countAllResults()) {
            return 0;
        }
        return $id;
    }

    private function redirectFotoProfil(string $key, string $message)
    {
        return redirect()->to(perpus_nav_url(base_url('admin/profil'), 'redirect'))->with($key, $message);
    }

    private function mimeFotoProfil(string $path): ?string
    {
        return FotoProfil::mime($path);
    }

    public function tampilFotoProfil()
    {
        if ($guard = $this->adminOnly()) return $guard;
        $id = $this->idAdminFoto();
        if ($id === 0) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        $path = $this->pathFotoProfil($id);
        if (! is_file($path) || ! is_readable($path) || ! ($mime = $this->mimeFotoProfil($path))) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $bytes = file_get_contents($path);
        if ($bytes === false) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        return $this->response->setContentType($mime)
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setHeader('Cache-Control', 'private, no-store, max-age=0')
            ->setBody($bytes);
    }

    public function simpanFotoProfil()
    {
        if ($guard = $this->adminOnly()) return $guard;
        $id = $this->idAdminFoto();
        if ($id === 0) return $this->redirectFotoProfil('error', 'Akun admin tidak aktif. Silakan login kembali.');
        $file = $this->request->getFile('foto_profil');
        if (! $file || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return $this->redirectFotoProfil('error', 'Pilih foto terlebih dahulu.');
        }
        if (! $file->isValid() || $file->hasMoved()) {
            $message = match ($file->getError()) {
                UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'Ukuran foto melebihi batas upload PHP. Pilih foto maksimal 2 MB.',
                UPLOAD_ERR_PARTIAL => 'Foto hanya terunggah sebagian. Silakan pilih ulang.',
                UPLOAD_ERR_NO_TMP_DIR => 'Folder sementara PHP belum tersedia. Periksa upload_tmp_dir.',
                UPLOAD_ERR_CANT_WRITE => 'PHP tidak dapat menulis file sementara. Periksa izin folder upload_tmp_dir.',
                default => 'Foto tidak berhasil diunggah. Silakan pilih foto kembali.',
            };
            return $this->redirectFotoProfil('error', $message);
        }
        if ($file->getSize() > FotoProfil::MAX_BYTES) {
            return $this->redirectFotoProfil('error', 'Ukuran foto terlalu besar. Pilih gambar maksimal 2 MB.');
        }
        try {
            FotoProfil::upload($file->getTempName(), $this->pathFotoProfil($id));
        } catch (\RuntimeException $e) {
            log_message('error', 'Simpan foto profil: ' . $e->getMessage());
            return $this->redirectFotoProfil('error', $e->getMessage());
        } catch (Throwable $e) {
            log_message('error', 'Simpan foto profil: ' . $e->getMessage());
            return $this->redirectFotoProfil('error', 'Foto gagal diproses. Periksa log pada writable/logs untuk detail atau coba foto lain.');
        }
        $this->catatAktivitas('Memperbarui foto profil', 'users', $id);
        return $this->redirectFotoProfil('success', 'Foto profil berhasil disimpan.');
    }

    public function hapusFotoProfil()
    {
        if ($guard = $this->adminOnly()) return $guard;
        $id = $this->idAdminFoto();
        if ($id === 0) return $this->redirectFotoProfil('error', 'Akun admin tidak aktif. Silakan login kembali.');
        $path = $this->pathFotoProfil($id);
        if (is_file($path)) {
            if (! FotoProfil::hapus($path)) return $this->redirectFotoProfil('error', 'Foto gagal dihapus. Periksa izin folder penyimpanan.');
            $this->catatAktivitas('Menghapus foto profil', 'users', $id);
        }
        return $this->redirectFotoProfil('success', 'Foto profil dihapus.');
    }

    public function gantiPassword()
    {
        if ($guard = $this->adminOnly()) return $guard;

        $url = perpus_nav_url(base_url('admin/profil'), 'redirect');
        $lama = $this->request->getPost('password_lama');
        $baru = $this->request->getPost('password_baru');
        $konfirmasi = $this->request->getPost('konfirmasi_password');

        if (! is_string($lama) || ! is_string($baru) || ! is_string($konfirmasi)
            || $lama === '' || $baru === '' || $konfirmasi === '') {
            return redirect()->to($url)->with('error', 'Semua kolom kata sandi wajib diisi.');
        }

        if ($baru !== $konfirmasi) {
            return redirect()->to($url)->with('error', 'Konfirmasi kata sandi baru tidak cocok.');
        }

        // Tidak ada batas minimum. PHP PASSWORD_DEFAULT (bcrypt)
        // hanya memproses 72 byte dan tidak menerima karakter NUL.
        if (strlen($baru) > 72 || str_contains($baru, "\0")) {
            return redirect()->to($url)->with('error', 'Kata sandi baru maksimal 72 byte dan tidak boleh mengandung karakter NUL.');
        }

        $db = \Config\Database::connect();
        $user = $db->table('users')
            ->where('id_user', (int) session('id_user'))
            ->where('role', 'admin')
            ->where('status', 'aktif')
            ->get()->getRowArray();

        if (! $user) {
            return redirect()->to($url)->with('error', 'Akun administrator tidak aktif atau tidak ditemukan.');
        }

        if (str_contains($lama, "\0") || ! password_verify($lama, $user['password_hash'])) {
            return redirect()->to($url)->with('error', 'Kata sandi saat ini tidak benar.');
        }

        try {
            $hash = password_hash($baru, PASSWORD_DEFAULT);
            if (! $db->table('users')->where('id_user', $user['id_user'])
                ->where('role', 'admin')->where('status', 'aktif')
                ->update(['password_hash' => $hash])) {
                return redirect()->to($url)->with('error', 'Kata sandi gagal disimpan. Silakan coba kembali.');
            }
        } catch (Throwable $e) {
            log_message('error', 'Penggantian kata sandi administrator gagal.');
            return redirect()->to($url)->with('error', 'Kata sandi gagal disimpan. Silakan coba kembali.');
        }

        $this->catatAktivitas('Mengganti kata sandi', 'users', $user['id_user']);
        return redirect()->to($url)->with('success', 'Kata sandi berhasil diganti.');
    }

    public function anggota()
    {
        if ($guard = $this->adminOnly()) return $guard;
        $db = \Config\Database::connect();
        $q = $this->request->getGet('q');
        $q = is_string($q) ? mb_substr(trim($q),0,150) : '';
        $builder = $db->table('anggota a')
                ->select('a.id_anggota, a.nim, a.nama_lengkap, a.email, a.status, p.nama_prodi')
                ->join('prodi p', 'p.id_prodi = a.id_prodi')
                ->orderBy('a.nama_lengkap', 'ASC');
        if ($q !== '') $builder->groupStart()->like('a.nim',$q)->orLike('a.nama_lengkap',$q)->groupEnd();
        return view('admin/anggota/index', [
            'anggota' => $builder->get()->getResultArray(), 'q' => $q,
            'prodi' => ProdiUsn::pilihan($db),
        ]);
    }

    public function layaniAnggota($id)
    {
        if ($guard = $this->adminOnly()) return $guard;
        $db = \Config\Database::connect();
        $id = (int)$id;
        $a = $db->table('anggota a')->select('a.*, p.nama_prodi')
            ->join('prodi p','p.id_prodi=a.id_prodi','left')->where('a.id_anggota',$id)->get()->getRowArray();
        if (!$a) return redirect()->to(perpus_nav_url(base_url('admin/anggota'),'redirect'))->with('error','Anggota tidak ditemukan. Cari anggota kembali.');
        $pinjaman = $db->table('detail_peminjaman dp')->select('dp.id_detail,dp.tanggal_jatuh_tempo,b.judul,e.barcode')
            ->join('peminjaman p','p.id_peminjaman=dp.id_peminjaman')->join('eksemplar_buku e','e.id_eksemplar=dp.id_eksemplar')
            ->join('buku b','b.id_buku=e.id_buku')->where('p.id_anggota',$id)->where('dp.status_item','dipinjam')
            ->orderBy('dp.tanggal_jatuh_tempo','ASC')->get()->getResultArray();
        $reservasi = $db->table('reservasi')->where('id_anggota',$id)->whereIn('status',['menunggu','siap_diambil'])->countAllResults();
        $tagihan = $db->table('v_total_denda vd')->selectSum('vd.sisa_denda','sisa')
            ->join('detail_peminjaman dp','dp.id_detail=vd.id_detail')->join('peminjaman p','p.id_peminjaman=dp.id_peminjaman')
            ->where('p.id_anggota',$id)->where('vd.status_denda','aktif')->get()->getRowArray();
        $today = (new \DateTimeImmutable('now',new \DateTimeZone('Asia/Jayapura')))->format('Y-m-d');
        $aktif = $a['status']==='aktif' && (empty($a['tanggal_berlaku_sampai']) || $a['tanggal_berlaku_sampai'] >= $today);
        return view('admin/anggota/layani',['title'=>'Pelayanan Anggota','anggota'=>$a,'pinjaman'=>$pinjaman,'reservasi'=>$reservasi,
            'tagihan'=>$tagihan['sisa'] ?? 0,'aktif'=>$aktif,'today'=>$today]);
    }

    public function simpanAnggota()
    {
        if ($guard = $this->adminOnly()) return $guard;
        if (! $this->validate([
            'nim' => 'required|max_length[30]',
            'nama_lengkap' => 'required|max_length[150]',
            'id_prodi' => 'required|is_natural_no_zero',
            'email' => 'permit_empty|valid_email|max_length[150]',
        ])) {
            return redirect()->to(perpus_nav_url(base_url('admin/anggota'), 'redirect'))->with('error', implode(' ', $this->validator->getErrors()));
        }
        $db = \Config\Database::connect();
        $prodi = (int) $this->request->getPost('id_prodi');
        if (! in_array($prodi, array_map('intval', array_column(ProdiUsn::pilihan($db), 'id_prodi')), true)) {
            return redirect()->to(perpus_nav_url(base_url('admin/anggota'), 'redirect'))->with('error', 'Program studi tidak tersedia.');
        }
        try {
            $ok = $db->table('anggota')->insert([
                'nim' => trim((string) $this->request->getPost('nim')),
                'nama_lengkap' => trim((string) $this->request->getPost('nama_lengkap')),
                'id_prodi' => $prodi,
                'email' => trim((string) $this->request->getPost('email')) ?: null,
                'status' => 'aktif',
            ]);
            if (! $ok) throw new \RuntimeException('Insert anggota gagal.');
            return redirect()->to(perpus_nav_url(base_url('admin/anggota'), 'redirect'))->with('success', 'Anggota berhasil terdaftar.');
        } catch (Throwable $e) {
            log_message('error', 'Simpan anggota: ' . $e->getMessage());
            return redirect()->to(perpus_nav_url(base_url('admin/anggota'), 'redirect'))->with('error', 'Anggota gagal disimpan. NIM/email mungkin sudah ada.');
        }
    }

    public function sirkulasi()
    {
        if ($guard = $this->adminOnly()) return $guard;
        $db = \Config\Database::connect();
        $idAnggota = $this->contextId('id_anggota');
        $query = $db->table('detail_peminjaman dp')
            ->select('dp.id_detail, dp.tanggal_jatuh_tempo, dp.tanggal_kembali, dp.status_item,
                p.kode_peminjaman, p.tanggal_pinjam, p.id_anggota, a.nim, a.nama_lengkap, b.judul, e.barcode')
            ->join('peminjaman p', 'p.id_peminjaman = dp.id_peminjaman')
            ->join('anggota a', 'a.id_anggota = p.id_anggota')
            ->join('eksemplar_buku e', 'e.id_eksemplar = dp.id_eksemplar')
            ->join('buku b', 'b.id_buku = e.id_buku');
        if ($idAnggota) $query->where('p.id_anggota', $idAnggota);
        $riwayat = $query->orderBy('dp.id_detail', 'DESC')->limit(100)->get()->getResultArray();
        $anggotaTerpilih = $idAnggota ? $db->table('anggota')->where('id_anggota',$idAnggota)->get()->getRowArray() : null;
        return view('admin/sirkulasi/index', ['riwayat' => $riwayat, 'idAnggota' => $idAnggota, 'anggotaTerpilih' => $anggotaTerpilih]);
    }

    public function laporan()
    {
        if ($guard = $this->adminOnly()) return $guard;
        $db = \Config\Database::connect();
        return view('admin/laporan/index', [
            'stok' => $db->table('buku b')
                ->select('b.judul, kb.nama_kategori')
                ->select("(SELECT COUNT(*) FROM eksemplar_buku e WHERE e.id_buku = b.id_buku
                    AND e.status_eksemplar <> 'nonaktif') AS stok_total", false)
                ->select("(SELECT COUNT(*) FROM eksemplar_buku e WHERE e.id_buku = b.id_buku
                    AND e.status_eksemplar = 'tersedia') AS stok_tersedia", false)
                ->select("(SELECT COUNT(*) FROM eksemplar_buku e WHERE e.id_buku = b.id_buku
                    AND e.status_eksemplar = 'dipinjam') AS stok_dipinjam", false)
                ->join('kategori_buku kb', 'kb.id_kategori_buku = b.id_kategori_buku')
                ->where('b.status', 'aktif')->orderBy('b.judul')->get()->getResultArray(),
            'populer' => $db->table('v_buku_populer')->orderBy('jumlah_peminjaman', 'DESC')->limit(10)->get()->getResultArray(),
            'terlambat' => $db->table('v_peminjaman_terlambat')->get()->getResultArray(),
            'kunjungan' => $db->table('v_statistik_kunjungan')->orderBy('tanggal', 'DESC')->limit(30)->get()->getResultArray(),
        ]);
    }

    public function pengaturan()
    {
        if ($guard = $this->adminOnly()) return $guard;
        $data = \Config\Database::connect()->table('pengaturan')
            ->where('id_pengaturan', 1)->get()->getRowArray();
        if (! $data) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        return view('admin/pengaturan/index', ['pengaturan' => $data]);
    }

    public function simpanPengaturan()
    {
        if ($guard = $this->adminOnly()) return $guard;
        if (! $this->validate([
            'nama_perpustakaan' => 'required|max_length[150]',
            'maksimal_buku_dipinjam' => 'required|is_natural_no_zero|less_than_equal_to[100]',
            'maksimal_hari_pinjam' => 'required|is_natural_no_zero|less_than_equal_to[365]',
            'maksimal_perpanjangan' => 'required|is_natural|less_than_equal_to[100]',
            'masa_berlaku_reservasi_hari' => 'required|is_natural_no_zero|less_than_equal_to[365]',
            'denda_per_hari' => 'required|numeric|greater_than_equal_to[0]',
            'blokir_jika_ada_denda' => 'required|in_list[0,1]',
        ])) return redirect()->to(perpus_nav_url(base_url('admin/pengaturan'), 'redirect'))
            ->with('error', implode(' ', $this->validator->getErrors()));
        $db = \Config\Database::connect();
        try {
            $db->table('pengaturan')->where('id_pengaturan', 1)->update([
                'nama_perpustakaan' => trim((string) $this->request->getPost('nama_perpustakaan')),
                'alamat' => trim((string) $this->request->getPost('alamat')) ?: null,
                'maksimal_buku_dipinjam' => (int) $this->request->getPost('maksimal_buku_dipinjam'),
                'maksimal_hari_pinjam' => (int) $this->request->getPost('maksimal_hari_pinjam'),
                'maksimal_perpanjangan' => (int) $this->request->getPost('maksimal_perpanjangan'),
                'masa_berlaku_reservasi_hari' => (int) $this->request->getPost('masa_berlaku_reservasi_hari'),
                'denda_per_hari' => (float) $this->request->getPost('denda_per_hari'),
                'blokir_jika_ada_denda' => (int) $this->request->getPost('blokir_jika_ada_denda'),
            ]);
            return redirect()->to(perpus_nav_url(base_url('admin/pengaturan'), 'redirect'))->with('success', 'Pengaturan berhasil disimpan.');
        } catch (Throwable $e) {
            log_message('error', 'Update pengaturan: ' . $e->getMessage());
            return redirect()->to(perpus_nav_url(base_url('admin/pengaturan'), 'redirect'))->with('error', 'Pengaturan gagal disimpan.');
        }
    }
}

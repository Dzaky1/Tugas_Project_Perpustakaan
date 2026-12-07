<?php

namespace App\Controllers;

use App\Libraries\DendaKeterlambatan;
use App\Libraries\DendaKerusakan;
use RuntimeException;
use Throwable;

/** Sirkulasi sederhana: satu eksemplar per transaksi; sesuai PK/FK database asli. */
class Sirkulasi extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    private function dataForm(): array
    {
        $idBuku = $this->contextId('id_buku');
        $eksemplar = $this->db->table('eksemplar_buku e')->select('e.id_eksemplar, e.barcode, b.judul')->join('buku b','b.id_buku=e.id_buku')->where('e.status_eksemplar','tersedia')->where('e.kondisi','baik')->where('b.status','aktif');
        if ($idBuku) $eksemplar->where('b.id_buku',$idBuku);
        return [
            'idAnggota' => $this->contextId('id_anggota'), 'idBuku' => $idBuku,
            'petugas' => $this->db->table('petugas')->where('status', 'aktif')
                ->orderBy('nama_petugas')->get()->getResultArray(),
            'anggota' => $this->db->table('anggota')->where('status', 'aktif')
                ->groupStart()->where('tanggal_berlaku_sampai',null)->orWhere('tanggal_berlaku_sampai >=',(new \DateTimeImmutable('now',new \DateTimeZone('Asia/Jayapura')))->format('Y-m-d'))->groupEnd()->orderBy('nama_lengkap')->get()->getResultArray(),
            'eksemplar' => $eksemplar->orderBy('b.judul')->limit(3000)->get()->getResultArray(),
        ];
    }

    private function tujuanSirkulasi(string $halaman = '', bool $form = false): string
    {
        $params = [];
        if ($id = $this->contextId('id_anggota')) $params['id_anggota'] = $id;
        if ($form && $halaman === '/pinjam' && ($id = $this->contextId('id_buku'))) $params['id_buku'] = $id;
        if ($form && $halaman === '/kembali' && ($id = $this->contextId('id_detail'))) $params['id_detail'] = $id;
        return base_url('admin/sirkulasi'.$halaman).($params ? '?'.http_build_query($params) : '');
    }

    private function tujuanSukses(int $idAnggota): string
    {
        $path = 'admin/anggota/layani/' . $idAnggota;
        $stack = perpus_nav_stack();
        // Jika pelayanan dimulai dari kartu anggota, kembali ke anggota yang sama.
        if ($stack && end($stack)['path'] === $path) {
            return perpus_nav_url(base_url($path), 'redirect');
        }
        return perpus_nav_url(base_url('admin/sirkulasi') . '?id_anggota=' . $idAnggota, 'redirect');
    }

    public function pinjam()
    {
        if ($guard = $this->adminOnly()) return $guard;
        return view('admin/sirkulasi/pinjam', ['title' => 'Peminjaman Buku'] + $this->dataForm());
    }

    public function simpanPinjam()
    {
        if ($guard = $this->adminOnly()) return $guard;
        if (! $this->validate([
            'id_anggota' => 'required|is_natural_no_zero',
            'id_petugas' => 'required|is_natural_no_zero',
            'id_eksemplar' => 'required|is_natural_no_zero',
        ])) {
            return redirect()->to(perpus_nav_url($this->tujuanSirkulasi('/pinjam',true), 'redirect'))
                ->with('error', implode(' ', $this->validator->getErrors()));
        }
        $idAnggota = (int) $this->request->getPost('id_anggota');
        $idPetugas = (int) $this->request->getPost('id_petugas');
        $idEksemplar = (int) $this->request->getPost('id_eksemplar');

        $transaksiDimulai = false;
        try {
            if (! $this->db->transBegin()) throw new RuntimeException('Transaksi tidak dapat dimulai.');
            $transaksiDimulai = true;
            $anggota = $this->db->query('SELECT id_anggota, status, tanggal_berlaku_sampai FROM anggota WHERE id_anggota = ? FOR UPDATE',
                [$idAnggota])->getRowArray();
            if (! $anggota || $anggota['status'] !== 'aktif' || (!empty($anggota['tanggal_berlaku_sampai']) && $anggota['tanggal_berlaku_sampai'] < (new \DateTimeImmutable('now', new \DateTimeZone('Asia/Jayapura')))->format('Y-m-d'))) throw new RuntimeException('Anggota tidak ditemukan atau tidak aktif.');
            if (! $this->db->table('petugas')->where('id_petugas', $idPetugas)->where('status', 'aktif')->countAllResults()) {
                throw new RuntimeException('Petugas tidak aktif atau tidak ditemukan.');
            }
            $copy = $this->db->query(
                'SELECT e.id_eksemplar, e.id_buku, e.status_eksemplar, e.kondisi, b.status AS status_buku
                 FROM eksemplar_buku e JOIN buku b ON b.id_buku = e.id_buku
                 WHERE e.id_eksemplar = ? FOR UPDATE', [$idEksemplar]
            )->getRowArray();
            if (! $copy || $copy['status_eksemplar'] !== 'tersedia' || $copy['kondisi'] !== 'baik' || $copy['status_buku'] !== 'aktif') {
                throw new RuntimeException('Eksemplar sudah tidak tersedia. Muat ulang halaman.');
            }
            // Dahulukan antrean reservasi, jangan melewati proses persiapan/pengambilan.
            if ($this->db->table('reservasi')->where('id_buku', $copy['id_buku'])
                ->where('status', 'menunggu')->countAllResults()) {
                throw new RuntimeException('Buku memiliki antrean reservasi. Siapkan reservasi terlebih dahulu melalui menu Reservasi Buku.');
            }
            $aturan = $this->db->table('pengaturan')->where('id_pengaturan', 1)->get()->getRowArray() ?: [];
            $maksBuku = (int) ($aturan['maksimal_buku_dipinjam'] ?? 3);
            $maksHari = (int) ($aturan['maksimal_hari_pinjam'] ?? 7);
            $aktif = $this->db->table('detail_peminjaman dp')
                ->join('peminjaman p', 'p.id_peminjaman = dp.id_peminjaman')
                ->where('p.id_anggota', $idAnggota)->where('dp.status_item', 'dipinjam')
                ->countAllResults();
            if ($aktif >= $maksBuku) throw new RuntimeException('Anggota telah mencapai batas maksimal pinjaman.');
            if ((int) ($aturan['blokir_jika_ada_denda'] ?? 1) === 1) {
                $utang = $this->db->table('v_total_denda vd')
                    ->join('detail_peminjaman dp', 'dp.id_detail = vd.id_detail')
                    ->join('peminjaman p', 'p.id_peminjaman = dp.id_peminjaman')
                    ->where('p.id_anggota', $idAnggota)->where('vd.status_denda', 'aktif')
                    ->where('vd.sisa_denda >', 0)->countAllResults();
                if ($utang) throw new RuntimeException('Anggota masih memiliki denda yang belum dibayar.');
            }
            $now = new \DateTimeImmutable('now', new \DateTimeZone('Asia/Jayapura'));
            $kode = 'PJM-' . $now->format('YmdHis') . '-' . strtoupper(bin2hex(random_bytes(4)));
            if (! $this->db->table('peminjaman')->insert([
                'kode_peminjaman' => $kode, 'id_anggota' => $idAnggota,
                'id_petugas_pinjam' => $idPetugas, 'tanggal_pinjam' => $now->format('Y-m-d H:i:s'),
                'status_transaksi' => 'aktif',
            ])) throw new RuntimeException('Gagal membuat transaksi.');
            $idPeminjaman = (int) $this->db->insertID();
            if (! $this->db->table('detail_peminjaman')->insert([
                'id_peminjaman' => $idPeminjaman,
                'id_eksemplar' => $idEksemplar,
                'tanggal_jatuh_tempo' => $now->modify('+' . $maksHari . ' days')->format('Y-m-d H:i:s'),
                'kondisi_saat_dipinjam' => $copy['kondisi'],
                'status_item' => 'dipinjam',
            ])) throw new RuntimeException('Gagal mencatat detail peminjaman.');
            if (! $this->db->table('eksemplar_buku')->where('id_eksemplar', $idEksemplar)
                ->update(['status_eksemplar' => 'dipinjam'])) throw new RuntimeException('Gagal mengubah status eksemplar.');
            if (! $this->db->transStatus() || ! $this->db->transCommit()) {
                throw new RuntimeException('Transaksi peminjaman tidak dapat disimpan.');
            }
            $transaksiDimulai = false;
            $this->catatAktivitas('Mencatat peminjaman', 'peminjaman', $idPeminjaman);
            return redirect()->to($this->tujuanSukses($idAnggota))->with('success', 'Buku berhasil dipinjam. Kode: ' . $kode);
        } catch (Throwable $e) {
            if ($transaksiDimulai) $this->db->transRollback();
            log_message('error', 'Peminjaman: ' . $e->getMessage());
            return redirect()->to(perpus_nav_url($this->tujuanSirkulasi('/pinjam',true), 'redirect'))
                ->with('error', $e instanceof RuntimeException ? $e->getMessage() : 'Gagal memproses pinjaman.');
        }
    }

    public function kembali()
    {
        if ($guard = $this->adminOnly()) return $guard;
        $idAnggota = $this->contextId('id_anggota');
        $idDetail = $this->contextId('id_detail');
        $query = $this->db->table('detail_peminjaman dp')
            ->select('dp.id_detail, e.barcode, b.judul, a.nama_lengkap, dp.tanggal_jatuh_tempo, dp.kondisi_saat_dipinjam, e.harga_perolehan, d.id_denda AS denda_lama, dr.id_denda AS denda_rusak_lama')
            ->join('denda d', "d.id_detail = dp.id_detail AND d.jenis_denda = 'keterlambatan'", 'left')
            ->join('denda dr', "dr.id_detail = dp.id_detail AND dr.jenis_denda = 'kerusakan'", 'left')
            ->join('peminjaman p', 'p.id_peminjaman = dp.id_peminjaman')
            ->join('anggota a', 'a.id_anggota = p.id_anggota')
            ->join('eksemplar_buku e', 'e.id_eksemplar = dp.id_eksemplar')
            ->join('buku b', 'b.id_buku = e.id_buku')
            ->where('dp.status_item', 'dipinjam')
            ->where('p.status_transaksi', 'aktif');
        if ($idAnggota) $query->where('p.id_anggota',$idAnggota);
        $aktif = $query->orderBy('dp.id_detail','DESC')->get()->getResultArray();
        $aturan = $this->db->table('pengaturan')->where('id_pengaturan',1)->get()->getRowArray() ?: [];
        $tarif = (string)($aturan['denda_per_hari'] ?? '1000');
        $now = new \DateTimeImmutable('now', new \DateTimeZone('Asia/Jayapura'));
        foreach ($aktif as &$item) {
            $item['estimasi_denda'] = !empty($item['denda_lama']) ? null : DendaKeterlambatan::hitung($item['tanggal_jatuh_tempo'], $tarif, $now);
        }
        unset($item);
        return view('admin/sirkulasi/kembali', [
            'title' => 'Pengembalian Buku',
            'idDetail' => $idDetail, 'idAnggota' => $idAnggota,
            'aktif' => $aktif, 'tarifDenda' => $tarif,
            'petugas' => $this->db->table('petugas')->where('status', 'aktif')
                ->orderBy('nama_petugas')->get()->getResultArray(),
        ]);
    }

    public function simpanKembali()
    {
        if ($guard = $this->adminOnly()) return $guard;
        if (! $this->validate([
            'id_detail' => 'required|is_natural_no_zero',
            'id_petugas' => 'required|is_natural_no_zero',
            'kondisi' => 'required|in_list[baik,rusak_ringan,rusak_berat]',
            'harga_acuan' => 'permit_empty|regex_match[/^\d{1,10}(?:\.\d{1,2})?$/]',
            'alasan_bebas_kerusakan' => 'permit_empty|max_length[200]',
        ])) return redirect()->to(perpus_nav_url($this->tujuanSirkulasi('/kembali',true), 'redirect'))
            ->with('error', implode(' ', $this->validator->getErrors()));

        $idDetail = (int) $this->request->getPost('id_detail');
        $idPetugas = (int) $this->request->getPost('id_petugas');
        $kondisi = (string) $this->request->getPost('kondisi');
        $transaksiDimulai = false;
        try {
            if (! $this->db->transBegin()) throw new RuntimeException('Transaksi tidak dapat dimulai.');
            $transaksiDimulai = true;
            if (! $this->db->table('petugas')->where('id_petugas', $idPetugas)->where('status', 'aktif')->countAllResults()) {
                throw new RuntimeException('Petugas tidak aktif.');
            }
            $detail = $this->db->query(
                'SELECT dp.id_detail, dp.id_peminjaman, dp.id_eksemplar,
                    dp.status_item, dp.tanggal_jatuh_tempo, dp.kondisi_saat_dipinjam, e.harga_perolehan, b.status AS status_buku, p.id_anggota
                 FROM detail_peminjaman dp JOIN peminjaman p ON p.id_peminjaman = dp.id_peminjaman
                 JOIN eksemplar_buku e ON e.id_eksemplar = dp.id_eksemplar
                 JOIN buku b ON b.id_buku = e.id_buku WHERE dp.id_detail = ? FOR UPDATE', [$idDetail]
            )->getRowArray();
            if (! $detail || $detail['status_item'] !== 'dipinjam') throw new RuntimeException('Pinjaman sudah selesai atau tidak ditemukan.');
            $dendaRusakLama = $this->db->table('denda')->where('id_detail', $idDetail)
                ->where('jenis_denda', 'kerusakan')->get()->getRowArray();
            $hasilRusak = $dendaRusakLama ? null : DendaKerusakan::hitung(
                $detail['kondisi_saat_dipinjam'], $kondisi,
                $detail['harga_perolehan'] === null ? null : (string)$detail['harga_perolehan'],
                (string)$this->request->getPost('harga_acuan'),
                (string)$this->request->getPost('alasan_bebas_kerusakan')
            );
            $now = new \DateTimeImmutable('now', new \DateTimeZone('Asia/Jayapura'));
            if (! $this->db->table('detail_peminjaman')->where('id_detail', $idDetail)->update([
                'tanggal_kembali' => $now->format('Y-m-d H:i:s'),
                'kondisi_saat_kembali' => $kondisi,
                'id_petugas_penyelesaian' => $idPetugas,
                'status_item' => 'dikembalikan',
            ])) throw new RuntimeException('Gagal mencatat pengembalian.');
            // Buku rusak tidak boleh langsung dipinjam kembali.
            $statusCopy = $detail['status_buku'] !== 'aktif' ? 'nonaktif'
                : ($kondisi === 'baik' ? 'tersedia' : 'perbaikan');
            if (! $this->db->table('eksemplar_buku')->where('id_eksemplar', $detail['id_eksemplar'])
                ->update(['status_eksemplar' => $statusCopy, 'kondisi' => $kondisi])) {
                throw new RuntimeException('Gagal memperbarui stok buku.');
            }
            $aturan = $this->db->table('pengaturan')->where('id_pengaturan', 1)->get()->getRowArray() ?: [];
            $hasilDenda = DendaKeterlambatan::hitung($detail['tanggal_jatuh_tempo'], (string)($aturan['denda_per_hari'] ?? '1000'), $now);
            // Kunci detail di atas dan UNIQUE(id_detail,jenis_denda) mencegah duplikasi.
            // Tagihan lama (termasuk pembayaran/penghapusan) tidak ditimpa.
            $dendaLama = $this->db->table('denda')->where('id_detail', $idDetail)
                ->where('jenis_denda', 'keterlambatan')->get()->getRowArray();
            if (!$dendaLama && $hasilDenda['sen'] > 0) {
                if (!$this->db->table('denda')->insert([
                    'id_detail' => $idDetail,
                    'jenis_denda' => 'keterlambatan',
                    'jumlah_hari_terlambat' => $hasilDenda['hari_terlambat'],
                    'tarif_satuan' => $hasilDenda['tarif'],
                    'jumlah_denda' => $hasilDenda['jumlah'],
                    'status_denda' => 'aktif',
                    'catatan' => 'Toleransi 3 hari kalender; ' . $hasilDenda['hari_dikenai'] . ' hari dikenai denda.',
                ])) throw new RuntimeException('Gagal mencatat denda. Pengembalian dibatalkan agar data tetap konsisten.');
            }
            // Jenis kerusakan terpisah dari keterlambatan; transaksi yang sama menjamin konsistensi.
            if ($hasilRusak !== null && ($hasilRusak['sen'] > 0 || str_starts_with($hasilRusak['catatan'], 'Bebas denda:'))) {
                $bebas = $hasilRusak['sen'] === 0;
                if (!$this->db->table('denda')->insert([
                    'id_detail' => $idDetail,
                    'jenis_denda' => 'kerusakan',
                    'jumlah_hari_terlambat' => 0,
                    'tarif_satuan' => $bebas ? null : $hasilRusak['harga'],
                    'jumlah_denda' => $hasilRusak['jumlah'],
                    'status_denda' => $bebas ? 'dihapuskan' : 'aktif',
                    'alasan_penghapusan' => $bebas ? $hasilRusak['catatan'] : null,
                    'catatan' => $hasilRusak['catatan'],
                ])) throw new RuntimeException('Gagal mencatat denda kerusakan. Pengembalian dibatalkan agar data konsisten.');
            }
            $sisa = $this->db->table('detail_peminjaman')->where('id_peminjaman', $detail['id_peminjaman'])
                ->where('status_item', 'dipinjam')->countAllResults();
            if ($sisa === 0) {
                $this->db->table('peminjaman')->where('id_peminjaman', $detail['id_peminjaman'])
                    ->update(['status_transaksi' => 'selesai']);
            }
            if (! $this->db->transStatus() || ! $this->db->transCommit()) {
                throw new RuntimeException('Transaksi pengembalian gagal.');
            }
            $transaksiDimulai = false;
            $pesan = 'Pengembalian berhasil, stok telah disesuaikan.';
            if ($dendaLama) {
                $pesan .= ' Tagihan keterlambatan sebelumnya dipertahankan.';
            } elseif ($hasilDenda['sen'] > 0) {
                $pesan .= ' Denda otomatis Rp' . number_format((float)$hasilDenda['jumlah'], 2, ',', '.')
                    . ' (' . $hasilDenda['hari_dikenai'] . ' hari setelah toleransi). Bayar melalui menu Pembayaran Denda.';
            } else {
                $pesan .= ' Tidak ada denda keterlambatan.';
            }
            if ($dendaRusakLama) {
                $pesan .= ' Tagihan kerusakan sebelumnya dipertahankan.';
            } elseif ($hasilRusak['sen'] > 0) {
                $pesan .= ' Denda kerusakan Rp' . number_format((float)$hasilRusak['jumlah'], 2, ',', '.')
                    . ' (' . $hasilRusak['persen'] . '% harga buku). Bayar melalui menu Pembayaran Denda.';
            } else {
                $pesan .= ' Tidak ada tambahan denda kerusakan.';
            }
            $this->catatAktivitas('Mencatat pengembalian', 'detail_peminjaman', $idDetail);
            return redirect()->to($this->tujuanSukses((int)$detail['id_anggota']))->with('success', $pesan);
        } catch (Throwable $e) {
            if ($transaksiDimulai) $this->db->transRollback();
            log_message('error', 'Pengembalian: ' . $e->getMessage());
            return redirect()->to(perpus_nav_url($this->tujuanSirkulasi('/kembali',true), 'redirect'))
                ->with('error', $e instanceof RuntimeException ? $e->getMessage() : 'Gagal mencatat pengembalian.');
        }
    }
}

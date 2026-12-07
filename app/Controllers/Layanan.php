<?php

namespace App\Controllers;

use App\Libraries\DendaKeterlambatan;
use App\Libraries\PembayaranDenda;
use RuntimeException;
use Throwable;

/** Layanan tambahan menggunakan tabel asli db_perpustakaan. */
class Layanan extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    private function now(): \DateTimeImmutable
    {
        return new \DateTimeImmutable('now', new \DateTimeZone('Asia/Jayapura'));
    }

    private function rows(string $sql, array $params = []): array
    {
        $query = $this->db->query($sql, $params);
        if ($query === false) throw new RuntimeException('Query database gagal.');
        return $query->getResultArray();
    }

    private function row(string $sql, array $params = []): ?array
    {
        return $this->rows($sql, $params)[0] ?? null;
    }

    private function write(string $table, array $data, array $where = []): void
    {
        $builder = $this->db->table($table);
        $ok = $where ? $builder->where($where)->update($data) : $builder->insert($data);
        if (!$ok) throw new RuntimeException('Gagal menyimpan data ' . $table . '.');
    }

    private function input(string $key): string
    {
        $value = $this->request->getPost($key);
        return is_string($value) ? trim($value) : '';
    }

    private function id(string $key): int
    {
        $value = $this->input($key);
        if (!ctype_digit($value) || (int) $value < 1) {
            $label = ['id_anggota'=>'anggota','id_buku'=>'buku','id_petugas'=>'petugas','id_reservasi'=>'pesanan buku','id_detail'=>'pinjaman','id_denda'=>'tagihan denda','id_eksemplar'=>'buku fisik','id_keperluan'=>'keperluan kunjungan','id_kunjungan'=>'kunjungan'][$key] ?? 'data';
            throw new RuntimeException('Pilih ' . $label . ' yang sesuai sebelum menyimpan.');
        }
        return (int) $value;
    }

    private function aturan(): array
    {
        $data = $this->row('SELECT * FROM pengaturan WHERE id_pengaturan = 1');
        if (!$data) throw new RuntimeException('Pengaturan perpustakaan belum tersedia.');
        return $data;
    }

    private function member(int $id): array
    {
        $a = $this->row('SELECT * FROM anggota WHERE id_anggota = ? FOR UPDATE', [$id]);
        if (!$a || $a['status'] !== 'aktif' || (!empty($a['tanggal_berlaku_sampai']) && $a['tanggal_berlaku_sampai'] < $this->now()->format('Y-m-d'))) {
            throw new RuntimeException('Keanggotaan tidak aktif atau sudah kedaluwarsa.');
        }
        return $a;
    }

    private function staff(): int
    {
        $value = $this->input('id_petugas');
        if (!ctype_digit($value) || (int) $value < 1) {
            if (!$this->staffList()) {
                throw new RuntimeException('Belum ada petugas aktif. Tambahkan petugas di Data Master Akademik & Petugas, lalu kembali ke transaksi ini.');
            }
            throw new RuntimeException('Pilih nama petugas yang melayani transaksi sebelum menyimpan.');
        }
        $id = (int) $value;
        if (!$this->row("SELECT id_petugas FROM petugas WHERE id_petugas = ? AND status = 'aktif'", [$id])) {
            throw new RuntimeException('Petugas yang dipilih tidak ditemukan atau sudah nonaktif. Pilih petugas aktif lainnya.');
        }
        return $id;
    }

    private function staffList(): array
    {
        return $this->rows("SELECT id_petugas, nama_petugas FROM petugas WHERE status='aktif' ORDER BY nama_petugas");
    }

    private function memberList(): array
    {
        return $this->rows("SELECT id_anggota, nim, nama_lengkap FROM anggota WHERE status='aktif' AND (tanggal_berlaku_sampai IS NULL OR tanggal_berlaku_sampai >= ?) ORDER BY nama_lengkap", [$this->now()->format('Y-m-d')]);
    }

    private function debt(int $id): bool
    {
        return (bool) $this->row("SELECT vd.id_denda FROM v_total_denda vd JOIN detail_peminjaman dp ON dp.id_detail=vd.id_detail JOIN peminjaman p ON p.id_peminjaman=dp.id_peminjaman WHERE p.id_anggota=? AND vd.status_denda='aktif' AND vd.sisa_denda>0 LIMIT 1", [$id]);
    }

    private function audit(string $activity, string $table, int $id): void
    {
        $this->write('log_aktivitas', [
            'id_user' => (int) session('id_user'), 'aktivitas' => $activity,
            'nama_tabel' => $table, 'id_record' => (string) $id,
            'ip_address' => $this->request->getIPAddress(),
            'user_agent' => mb_substr((string) $this->request->getUserAgent(), 0, 500),
        ]);
    }

    private function action(string $page, callable $fn)
    {
        if ($guard = $this->adminOnly()) return $guard;
        $context = [];
        foreach (['id_anggota','id_buku'] as $key) { if ($id = $this->contextId($key)) $context[$key] = $id; }
        $target = base_url('admin/layanan/' . $page) . ($context ? '?' . http_build_query($context) : '');
        $started = false;
        try {
            if (!$this->db->transBegin()) throw new RuntimeException('Transaksi tidak dapat dimulai.');
            $started = true;
            $message = $fn();
            if (!$this->db->transStatus() || !$this->db->transCommit()) throw new RuntimeException('Transaksi gagal disimpan.');
            $started = false;
            return redirect()->to(perpus_nav_url($target, 'redirect'))->with('success', $message);
        } catch (Throwable $e) {
            if ($started) $this->db->transRollback();
            log_message('error', 'Layanan perpustakaan: ' . $e->getMessage());
            return redirect()->to(perpus_nav_url($target, 'redirect'))->with('error', $e instanceof RuntimeException ? $e->getMessage() : 'Gagal memproses data. Periksa log server.');
        }
    }

    public function reservasi()
    {
        if ($guard = $this->adminOnly()) return $guard;
        $a=$this->contextId('id_anggota'); $b=$this->contextId('id_buku');
        return view('admin/layanan/reservasi', ['title'=>'Reservasi Buku', 'anggota'=>$this->memberList(), 'petugas'=>$this->staffList(), 'idAnggota'=>$a, 'idBuku'=>$b,
            'buku'=>$this->rows("SELECT id_buku, judul FROM buku WHERE status='aktif' ORDER BY judul"),
            'data'=>$this->rows("SELECT r.*, a.nama_lengkap, a.nim, b.judul, e.barcode FROM reservasi r JOIN anggota a ON a.id_anggota=r.id_anggota JOIN buku b ON b.id_buku=r.id_buku LEFT JOIN eksemplar_buku e ON e.id_eksemplar=r.id_eksemplar WHERE (?=0 OR r.id_anggota=?) AND (?=0 OR r.id_buku=?) ORDER BY CASE WHEN r.status IN ('menunggu','siap_diambil') THEN 0 ELSE 1 END, r.id_reservasi DESC",[$a,$a,$b,$b]), 'now'=>$this->now()->format('Y-m-d H:i:s')]);
    }

    public function buatReservasi()
    {
        return $this->action('reservasi', function () {
            $a=$this->id('id_anggota'); $b=$this->id('id_buku'); $this->member($a);
            if (!$this->row("SELECT id_buku FROM buku WHERE id_buku=? AND status='aktif' FOR UPDATE", [$b])) throw new RuntimeException('Buku tidak aktif.');
            if ($this->row("SELECT id_reservasi FROM reservasi WHERE id_anggota=? AND id_buku=? AND status IN ('menunggu','siap_diambil')", [$a,$b])) throw new RuntimeException('Anggota sudah memiliki reservasi aktif untuk buku ini.');
            $this->write('reservasi',['id_anggota'=>$a,'id_buku'=>$b,'tanggal_reservasi'=>$this->now()->format('Y-m-d H:i:s'),'status'=>'menunggu']);
            $this->audit('Membuat reservasi','reservasi',(int)$this->db->insertID());
            return 'Reservasi masuk antrean. Siapkan eksemplar jika tersedia.';
        });
    }

    public function prosesReservasi()
    {
        return $this->action('reservasi', function () {
            $id=$this->id('id_reservasi'); $aksi=$this->input('aksi');
            $r=$this->row('SELECT * FROM reservasi WHERE id_reservasi=? FOR UPDATE',[$id]);
            if (!$r || !in_array($r['status'],['menunggu','siap_diambil'],true)) throw new RuntimeException('Reservasi sudah selesai atau tidak ditemukan.');
            $now=$this->now(); $time=$now->format('Y-m-d H:i:s');
            $expired=$r['status']==='siap_diambil' && $r['tanggal_kedaluwarsa'] && $r['tanggal_kedaluwarsa'] <= $time;
            if ($aksi==='batal' || $aksi==='kedaluwarsa') {
                if ($aksi==='kedaluwarsa' && !$expired) throw new RuntimeException('Reservasi belum kedaluwarsa.');
                if ($r['id_eksemplar']) {
                    $e=$this->row('SELECT e.*, b.status AS status_buku FROM eksemplar_buku e JOIN buku b ON b.id_buku=e.id_buku WHERE e.id_eksemplar=? FOR UPDATE',[$r['id_eksemplar']]);
                    if (!$e || $e['status_eksemplar']!=='dipesan') throw new RuntimeException('Status eksemplar reservasi tidak konsisten.');
                    $this->write('eksemplar_buku',['status_eksemplar'=>$e['status_buku']!=='aktif'?'nonaktif':($e['kondisi']==='baik'?'tersedia':'perbaikan')],['id_eksemplar'=>$r['id_eksemplar']]);
                }
                $this->write('reservasi',['status'=>$aksi==='batal'?'dibatalkan':'kedaluwarsa'],['id_reservasi'=>$id]);
                $this->audit('Menutup reservasi: '.$aksi,'reservasi',$id);
                return 'Reservasi ditutup. Eksemplar yang ditahan telah dilepas.';
            }
            $this->member((int)$r['id_anggota']); $aturan=$this->aturan();
            if ($aksi==='siapkan') {
                if ($r['status']!=='menunggu') throw new RuntimeException('Reservasi sudah disiapkan.');
                if (!$this->row("SELECT id_buku FROM buku WHERE id_buku=? AND status='aktif' FOR UPDATE",[$r['id_buku']])) throw new RuntimeException('Buku tidak aktif.');
                $first=$this->row("SELECT id_reservasi FROM reservasi WHERE id_buku=? AND status='menunggu' ORDER BY tanggal_reservasi,id_reservasi LIMIT 1",[$r['id_buku']]);
                if ((int)($first['id_reservasi']??0)!==$id) throw new RuntimeException('Siapkan reservasi paling awal untuk judul ini terlebih dahulu.');
                $e=$this->row("SELECT id_eksemplar FROM eksemplar_buku WHERE id_buku=? AND status_eksemplar='tersedia' AND kondisi='baik' ORDER BY id_eksemplar LIMIT 1 FOR UPDATE",[$r['id_buku']]);
                if (!$e) throw new RuntimeException('Belum ada eksemplar tersedia.');
                $this->write('eksemplar_buku',['status_eksemplar'=>'dipesan'],['id_eksemplar'=>$e['id_eksemplar']]);
                $this->write('reservasi',['id_eksemplar'=>$e['id_eksemplar'],'status'=>'siap_diambil','tanggal_kedaluwarsa'=>$now->modify('+'.(int)$aturan['masa_berlaku_reservasi_hari'].' days')->format('Y-m-d H:i:s')],['id_reservasi'=>$id]);
                $this->audit('Menyiapkan eksemplar reservasi','reservasi',$id);
                return 'Buku siap diambil. Stok tersedia telah dikurangi.';
            }
            if ($aksi!=='ambil' || $r['status']!=='siap_diambil' || $expired) throw new RuntimeException('Reservasi belum siap atau sudah kedaluwarsa.');
            $staff=$this->staff();
            $e=$this->row('SELECT e.*, b.status AS status_buku FROM eksemplar_buku e JOIN buku b ON b.id_buku=e.id_buku WHERE e.id_eksemplar=? FOR UPDATE',[$r['id_eksemplar']]);
            if (!$e || $e['status_eksemplar']!=='dipesan' || $e['kondisi']!=='baik' || $e['status_buku']!=='aktif' || (int)$e['id_buku']!==(int)$r['id_buku']) throw new RuntimeException('Eksemplar reservasi tidak tersedia.');
            $count=$this->row("SELECT COUNT(*) AS n FROM detail_peminjaman dp JOIN peminjaman p ON p.id_peminjaman=dp.id_peminjaman WHERE p.id_anggota=? AND dp.status_item='dipinjam'",[$r['id_anggota']]);
            if ((int)$count['n'] >= (int)$aturan['maksimal_buku_dipinjam']) throw new RuntimeException('Batas pinjaman telah tercapai.');
            if ((int)$aturan['blokir_jika_ada_denda'] && $this->debt((int)$r['id_anggota'])) throw new RuntimeException('Anggota masih memiliki denda aktif.');
            $kode='PJM-'.$now->format('YmdHis').'-'.strtoupper(bin2hex(random_bytes(4)));
            $this->write('peminjaman',['kode_peminjaman'=>$kode,'id_anggota'=>$r['id_anggota'],'id_petugas_pinjam'=>$staff,'tanggal_pinjam'=>$time,'status_transaksi'=>'aktif']);
            $loan=(int)$this->db->insertID();
            $this->write('detail_peminjaman',['id_peminjaman'=>$loan,'id_eksemplar'=>$e['id_eksemplar'],'tanggal_jatuh_tempo'=>$now->modify('+'.(int)$aturan['maksimal_hari_pinjam'].' days')->format('Y-m-d H:i:s'),'kondisi_saat_dipinjam'=>$e['kondisi'],'status_item'=>'dipinjam']);
            $this->write('eksemplar_buku',['status_eksemplar'=>'dipinjam'],['id_eksemplar'=>$e['id_eksemplar']]);
            $this->write('reservasi',['status'=>'diambil'],['id_reservasi'=>$id]);
            $this->audit('Mengambil reservasi, pinjaman '.$kode,'reservasi',$id);
            return 'Buku dipinjam. Kode: '.$kode;
        });
    }

    public function perpanjangan()
    {
        if ($guard = $this->adminOnly()) return $guard;
        $a=$this->contextId('id_anggota'); $d=$this->contextId('id_detail');
        return view('admin/layanan/perpanjangan',['title'=>'Perpanjangan Peminjaman','petugas'=>$this->staffList(),'aturan'=>$this->aturan(), 'idAnggota'=>$a, 'idDetail'=>$d,
            'data'=>$this->rows("SELECT dp.id_detail,dp.tanggal_jatuh_tempo,dp.jumlah_perpanjangan,a.nama_lengkap,b.judul,e.barcode FROM detail_peminjaman dp JOIN peminjaman p ON p.id_peminjaman=dp.id_peminjaman JOIN anggota a ON a.id_anggota=p.id_anggota JOIN eksemplar_buku e ON e.id_eksemplar=dp.id_eksemplar JOIN buku b ON b.id_buku=e.id_buku WHERE dp.status_item='dipinjam' AND p.status_transaksi='aktif' AND (?=0 OR p.id_anggota=?) ORDER BY dp.tanggal_jatuh_tempo",[$a,$a]),
            'riwayat'=>$this->rows('SELECT x.*, b.judul,a.nama_lengkap,pt.nama_petugas FROM perpanjangan_peminjaman x JOIN detail_peminjaman dp ON dp.id_detail=x.id_detail JOIN peminjaman p ON p.id_peminjaman=dp.id_peminjaman JOIN anggota a ON a.id_anggota=p.id_anggota JOIN eksemplar_buku e ON e.id_eksemplar=dp.id_eksemplar JOIN buku b ON b.id_buku=e.id_buku JOIN petugas pt ON pt.id_petugas=x.id_petugas WHERE (?=0 OR p.id_anggota=?) ORDER BY x.id_perpanjangan DESC LIMIT 100',[$a,$a])]);
    }

    public function simpanPerpanjangan()
    {
        return $this->action('perpanjangan', function () {
            $id=$this->id('id_detail'); $staff=$this->staff(); $aturan=$this->aturan();
            $d=$this->row('SELECT dp.*,p.id_anggota,p.status_transaksi,e.id_buku,e.status_eksemplar,b.status AS status_buku FROM detail_peminjaman dp JOIN peminjaman p ON p.id_peminjaman=dp.id_peminjaman JOIN eksemplar_buku e ON e.id_eksemplar=dp.id_eksemplar JOIN buku b ON b.id_buku=e.id_buku WHERE dp.id_detail=? FOR UPDATE',[$id]);
            if (!$d || $d['status_item']!=='dipinjam' || $d['status_transaksi']!=='aktif' || $d['status_eksemplar']!=='dipinjam' || $d['status_buku']!=='aktif') throw new RuntimeException('Pinjaman tidak aktif.');
            $this->member((int)$d['id_anggota']);
            if ($d['tanggal_jatuh_tempo'] < $this->now()->format('Y-m-d H:i:s')) throw new RuntimeException('Pinjaman terlambat tidak dapat diperpanjang.');
            if ((int)$d['jumlah_perpanjangan'] >= (int)$aturan['maksimal_perpanjangan']) throw new RuntimeException('Batas perpanjangan telah tercapai.');
            if ((int)$aturan['blokir_jika_ada_denda'] && $this->debt((int)$d['id_anggota'])) throw new RuntimeException('Anggota masih memiliki denda aktif.');
            if ($this->row("SELECT id_reservasi FROM reservasi WHERE id_buku=? AND id_anggota<>? AND status IN ('menunggu','siap_diambil') LIMIT 1",[$d['id_buku'],$d['id_anggota']])) throw new RuntimeException('Buku sedang dipesan anggota lain.');
            $baru=(new \DateTimeImmutable($d['tanggal_jatuh_tempo'],new \DateTimeZone('Asia/Jayapura')))->modify('+'.(int)$aturan['maksimal_hari_pinjam'].' days')->format('Y-m-d H:i:s');
            $this->write('perpanjangan_peminjaman',['id_detail'=>$id,'id_petugas'=>$staff,'jatuh_tempo_lama'=>$d['tanggal_jatuh_tempo'],'jatuh_tempo_baru'=>$baru,'tanggal_perpanjangan'=>$this->now()->format('Y-m-d H:i:s')]);
            $this->write('detail_peminjaman',['tanggal_jatuh_tempo'=>$baru,'jumlah_perpanjangan'=>(int)$d['jumlah_perpanjangan']+1],['id_detail'=>$id]);
            $this->audit('Memperpanjang peminjaman','detail_peminjaman',$id);
            return 'Jatuh tempo diperbarui menjadi '.$baru.'.';
        });
    }

    public function denda()
    {
        if ($guard = $this->adminOnly()) return $guard;
        $a=$this->contextId('id_anggota'); $d=$this->contextId('id_denda');
        $tarif = (string)$this->aturan()['denda_per_hari'];
        $now = $this->now();
        $estimasi = $this->rows("SELECT dp.id_detail,dp.tanggal_jatuh_tempo,p.id_anggota,a.nama_lengkap,b.judul,e.barcode FROM detail_peminjaman dp JOIN peminjaman p ON p.id_peminjaman=dp.id_peminjaman JOIN anggota a ON a.id_anggota=p.id_anggota JOIN eksemplar_buku e ON e.id_eksemplar=dp.id_eksemplar JOIN buku b ON b.id_buku=e.id_buku WHERE dp.status_item='dipinjam' AND p.status_transaksi='aktif' AND dp.tanggal_jatuh_tempo < ? AND (?=0 OR p.id_anggota=?) AND NOT EXISTS (SELECT 1 FROM denda d WHERE d.id_detail=dp.id_detail AND d.jenis_denda='keterlambatan') ORDER BY dp.tanggal_jatuh_tempo,dp.id_detail",[$now->format('Y-m-d 00:00:00'),$a,$a]);
        foreach ($estimasi as &$item) {
            $item['estimasi'] = DendaKeterlambatan::hitung($item['tanggal_jatuh_tempo'], $tarif, $now);
        }
        unset($item);
        return view('admin/layanan/denda',['title'=>'Pembayaran Denda','estimasi'=>$estimasi,'tarifDenda'=>$tarif,'petugas'=>$this->staffList(), 'idAnggota'=>$a, 'idDenda'=>$d,
            'data'=>$this->rows('SELECT vd.*,p.id_anggota,a.nama_lengkap,b.judul FROM v_total_denda vd JOIN detail_peminjaman dp ON dp.id_detail=vd.id_detail JOIN peminjaman p ON p.id_peminjaman=dp.id_peminjaman JOIN anggota a ON a.id_anggota=p.id_anggota JOIN eksemplar_buku e ON e.id_eksemplar=dp.id_eksemplar JOIN buku b ON b.id_buku=e.id_buku WHERE (?=0 OR p.id_anggota=?) ORDER BY vd.id_denda DESC',[$a,$a]),
            'riwayat'=>$this->rows('SELECT pd.*,pt.nama_petugas FROM pembayaran_denda pd JOIN petugas pt ON pt.id_petugas=pd.id_petugas JOIN denda d ON d.id_denda=pd.id_denda JOIN detail_peminjaman dp ON dp.id_detail=d.id_detail JOIN peminjaman p ON p.id_peminjaman=dp.id_peminjaman WHERE (?=0 OR p.id_anggota=?) ORDER BY pd.id_pembayaran DESC LIMIT 100',[$a,$a])]);
    }

    private function cents(string $number): int
    {
        if (!preg_match('/^\d{1,10}(?:\.\d{1,2})?$/D',$number)) throw new RuntimeException('Nominal tidak valid. Gunakan angka tanpa pemisah ribuan.');
        $parts=explode('.',$number); return (int)$parts[0]*100+(int)str_pad($parts[1]??'',2,'0');
    }

    public function bayarDenda()
    {
        return $this->action('denda', function () {
            $id = $this->id('id_denda');
            $staff = $this->staff();
            $diterima = $this->cents($this->input('jumlah_bayar'));
            $metode = $this->input('metode_pembayaran');
            // Lock tagihan sampai pembayaran dan audit selesai dalam transaksi.
            $d = $this->row('SELECT * FROM denda WHERE id_denda=? FOR UPDATE', [$id]);
            if (!$d || $d['status_denda'] !== 'aktif') throw new RuntimeException('Tagihan tidak aktif atau tidak ditemukan.');
            $sum = $this->row('SELECT COALESCE(SUM(jumlah_bayar),0) AS total FROM pembayaran_denda WHERE id_denda=?', [$id]);
            $sisa = $this->cents((string) $d['jumlah_denda']) - $this->cents((string) $sum['total']);
            $hasil = PembayaranDenda::hitung($sisa, $diterima, $metode);
            $note = $this->input('catatan');
            if ($metode === 'tunai') {
                if (mb_strlen($note) > 150) throw new RuntimeException('Catatan pembayaran tunai maksimal 150 karakter.');
                $ringkasan = 'Tunai diterima: ' . PembayaranDenda::rupiah($diterima)
                    . '; Kembalian: ' . PembayaranDenda::rupiah($hasil['kembalian']);
                $note = $ringkasan . ($note !== '' ? ' | ' . $note : '');
            }
            if (mb_strlen($note) > 255) throw new RuntimeException('Catatan maksimal 255 karakter.');
            $this->write('pembayaran_denda', [
                'id_denda' => $id, 'id_petugas' => $staff,
                'jumlah_bayar' => PembayaranDenda::desimal($hasil['dibayar']),
                'metode_pembayaran' => $metode, 'tanggal_bayar' => $this->now()->format('Y-m-d H:i:s'),
                'catatan' => $note ?: null,
            ]);
            $this->audit('Mencatat pembayaran denda', 'pembayaran_denda', (int) $this->db->insertID());
            $pesan = 'Pembayaran berhasil dicatat: ' . PembayaranDenda::rupiah($hasil['dibayar']) . '.';
            if ($metode === 'tunai') {
                $pesan .= ' Uang diterima: ' . PembayaranDenda::rupiah($diterima)
                    . '. Kembalikan kepada anggota: ' . PembayaranDenda::rupiah($hasil['kembalian']) . '.';
            }
            return $pesan . ($hasil['sisa'] === 0 ? ' Tagihan lunas.' : ' Sisa tagihan: ' . PembayaranDenda::rupiah($hasil['sisa']) . '.');
        });
    }

    public function kunjungan()
    {
        if ($guard = $this->adminOnly()) return $guard;
        $a=$this->contextId('id_anggota');
        return view('admin/layanan/kunjungan',['title'=>'Buku Tamu Digital','idAnggota'=>$a,'anggota'=>$this->memberList(),'keperluan'=>$this->rows("SELECT * FROM keperluan_kunjungan WHERE status='aktif' ORDER BY nama_keperluan"),'data'=>$this->rows('SELECT k.*,a.nama_lengkap,a.nim,kk.nama_keperluan FROM kunjungan k LEFT JOIN anggota a ON a.id_anggota=k.id_anggota JOIN keperluan_kunjungan kk ON kk.id_keperluan=k.id_keperluan WHERE (?=0 OR k.id_anggota=?) ORDER BY k.waktu_keluar IS NOT NULL,k.id_kunjungan DESC',[$a,$a])]);
    }

    public function masukKunjungan()
    {
        return $this->action('kunjungan', function () {
            $mode=$this->input('jenis'); $k=$this->id('id_keperluan'); $id=null; $nama=null; $identitas=null;
            if (!$this->row("SELECT id_keperluan FROM keperluan_kunjungan WHERE id_keperluan=? AND status='aktif'",[$k])) throw new RuntimeException('Keperluan tidak tersedia.');
            if ($mode==='anggota') {
                $id=$this->id('id_anggota'); $this->member($id);
                if ($this->row('SELECT id_kunjungan FROM kunjungan WHERE id_anggota=? AND waktu_keluar IS NULL LIMIT 1',[$id])) throw new RuntimeException('Anggota masih memiliki kunjungan aktif.');
            } elseif ($mode==='tamu') {
                $nama=$this->input('nama_tamu'); $identitas=$this->input('identitas_tamu');
                if ($nama==='' || mb_strlen($nama)>150 || mb_strlen($identitas)>100) throw new RuntimeException('Nama tamu wajib diisi (maksimal 150 karakter).');
            } else throw new RuntimeException('Jenis pengunjung tidak valid.');
            $this->write('kunjungan',['id_anggota'=>$id,'nama_tamu'=>$nama,'identitas_tamu'=>$identitas?:null,'id_keperluan'=>$k,'waktu_masuk'=>$this->now()->format('Y-m-d H:i:s')]);
            $this->audit('Mencatat kunjungan masuk','kunjungan',(int)$this->db->insertID());
            return 'Kunjungan masuk berhasil dicatat.';
        });
    }

    public function keluarKunjungan()
    {
        return $this->action('kunjungan',function () {
            $id=$this->id('id_kunjungan'); $k=$this->row('SELECT * FROM kunjungan WHERE id_kunjungan=? FOR UPDATE',[$id]);
            if (!$k || $k['waktu_keluar']!==null) throw new RuntimeException('Kunjungan sudah selesai atau tidak ditemukan.');
            $this->write('kunjungan',['waktu_keluar'=>$this->now()->format('Y-m-d H:i:s')],['id_kunjungan'=>$id]);
            $this->audit('Mencatat kunjungan keluar','kunjungan',$id); return 'Waktu keluar berhasil dicatat.';
        });
    }

    public function log()
    {
        if ($guard = $this->adminOnly()) return $guard;
        return view('admin/layanan/log',['title'=>'Riwayat Aktivitas','data'=>$this->rows('SELECT l.*,u.username FROM log_aktivitas l LEFT JOIN users u ON u.id_user=l.id_user ORDER BY l.id_log DESC LIMIT 200')]);
    }

    public function pemeliharaan()
    {
        if ($guard = $this->adminOnly()) return $guard;
        $b=$this->contextId('id_buku'); $e=$this->contextId('id_eksemplar');
        return view('admin/layanan/pemeliharaan', ['title'=>'Pemeliharaan Eksemplar', 'idBuku'=>$b, 'idEksemplar'=>$e, 'data'=>$this->rows("SELECT e.id_eksemplar,e.barcode,e.kondisi,e.status_eksemplar,b.judul,r.kode_rak FROM eksemplar_buku e JOIN buku b ON b.id_buku=e.id_buku LEFT JOIN rak r ON r.id_rak=e.id_rak WHERE b.status='aktif' AND e.status_eksemplar IN ('tersedia','perbaikan') AND (?=0 OR e.id_buku=?) ORDER BY e.status_eksemplar,b.judul,e.id_eksemplar",[$b,$b])]);
    }

    public function simpanPemeliharaan()
    {
        return $this->action('pemeliharaan', function () {
            $id=$this->id('id_eksemplar'); $kondisi=$this->input('kondisi');
            if (!in_array($kondisi,['baik','rusak_ringan','rusak_berat'],true)) throw new RuntimeException('Kondisi tidak valid.');
            $e=$this->row('SELECT e.*,b.status AS status_buku FROM eksemplar_buku e JOIN buku b ON b.id_buku=e.id_buku WHERE e.id_eksemplar=? FOR UPDATE',[$id]);
            if (!$e || $e['status_buku']!=='aktif' || !in_array($e['status_eksemplar'],['tersedia','perbaikan'],true)) throw new RuntimeException('Eksemplar dipinjam, dipesan, atau tidak aktif; tidak dapat diubah di sini.');
            $status=$kondisi==='baik'?'tersedia':'perbaikan';
            $this->write('eksemplar_buku',['kondisi'=>$kondisi,'status_eksemplar'=>$status],['id_eksemplar'=>$id]);
            $this->audit('Pemeliharaan eksemplar: '.$kondisi,'eksemplar_buku',$id);
            return $status==='tersedia'?'Eksemplar kembali tersedia untuk dipinjam.':'Eksemplar masuk perbaikan dan tidak dapat dipinjam.';
        });
    }

}

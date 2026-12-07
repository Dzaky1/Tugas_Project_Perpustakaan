<?= $this->extend('admin/layout'); ?>
<?= $this->section('content'); ?>
<?= $this->include('admin/_module_theme'); ?>
<div class="usn-module">
<?php $id=(int)$anggota['id_anggota']; $link=static fn($path,$extra=[])=>esc(perpus_nav_url(base_url($path).'?'.http_build_query(['id_anggota'=>$id]+$extra)),'attr'); ?>
<div class="container-xl"><?= perpus_nav_button('btn btn-outline-secondary mb-3'); ?>
<header class="usn-module-hero mb-4">
    <div class="usn-hero-copy"><span class="usn-hero-kicker">KEANGGOTAAN</span>
        <h1>Pelayanan Anggota</h1><p>Kelola aktivitas dan kebutuhan layanan anggota.</p></div>
    <div class="usn-hero-mark" aria-hidden="true"><svg viewBox="0 0 24 24" width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"><path d="M3 5c3-1 6-1 9 1 3-2 6-2 9-1v14c-3-1-6-1-9 1-3-2-6-2-9-1zM12 6v14M6 9h3m6 0h3M6 13h3m6 0h3"/></svg></div>
</header>

<?php foreach (['error'=>'danger','success'=>'success'] as $key=>$color): if ($msg=session()->getFlashdata($key)): ?><div class="alert alert-<?= $color; ?>" role="status"><?= esc($msg); ?></div><?php endif; endforeach; ?>
<div class="card mb-4"><div class="card-body"><h2><?= esc($anggota['nama_lengkap']); ?></h2><p class="mb-2 text-secondary">NIM <?= esc($anggota['nim']); ?> · <?= esc($anggota['nama_prodi'] ?? 'Program studi belum tersedia'); ?></p><span class="badge bg-<?= $aktif?'success':'warning'; ?>-lt"><?= $aktif?'Keanggotaan aktif':'Keanggotaan tidak aktif / kedaluwarsa'; ?></span></div></div>
<div class="row g-3 mb-4"><?php foreach (['Buku sedang dipinjam'=>count($pinjaman),'Pesanan aktif'=>$reservasi,'Sisa tagihan final'=>'Rp'.number_format((float)$tagihan,2,',','.')] as $label=>$nilai): ?><div class="col-md-4"><div class="card h-100"><div class="card-body"><p class="text-secondary mb-1"><?= esc($label); ?></p><h2 class="mb-0"><?= esc((string)$nilai); ?></h2></div></div></div><?php endforeach; ?></div>
<div class="card mb-4"><div class="card-header"><h3>1. Apa yang ingin dilakukan anggota?</h3></div><div class="card-body"><div class="row g-3">
<?php foreach ([['Catat Peminjaman','Anggota ingin membawa pulang buku yang tersedia.','admin/sirkulasi/pinjam',$aktif],['Pesankan Buku','Anggota ingin memesan atau mengambil buku yang dipesan.','admin/layanan/reservasi',$aktif || $reservasi>0],['Lihat & Bayar Denda','Cek tagihan keterlambatan, kerusakan, pembayaran dan kembalian tunai.','admin/layanan/denda',true],['Catat Kunjungan','Catat kunjungan anggota ke perpustakaan.','admin/layanan/kunjungan',$aktif],['Lihat Riwayat Pinjaman','Lihat seluruh riwayat pinjaman anggota ini.','admin/sirkulasi',true]] as [$label,$desc,$path,$enabled]): ?>
<div class="col-md-6"><div class="border rounded p-3 h-100"><h4><?= esc($label); ?></h4><p class="text-secondary"><?= esc($desc); ?></p><?php if ($enabled): ?><a class="btn <?= $path==='admin/sirkulasi/pinjam'?'btn-maroon':'btn-outline-secondary'; ?>" href="<?= $link($path); ?>"><?= esc($label); ?></a><?php else: ?><span class="text-secondary">Keanggotaan harus aktif.</span><?php endif; ?></div></div><?php endforeach; ?>
</div></div></div>
<div class="card"><div class="card-header"><h3>2. Buku yang sedang dipinjam</h3></div><div class="card-body"><p class="text-secondary">Pilih tindakan pada buku yang ingin dikembalikan atau diperpanjang. Denda dihitung otomatis ketika buku dikembalikan.</p></div><div class="table-responsive"><table class="table table-striped"><thead><tr><th>Judul / Barcode</th><th>Jatuh Tempo</th><th>Status</th><th>Tindakan</th></tr></thead><tbody>
<?php foreach ($pinjaman as $r): ?><tr><td><?= esc($r['judul']); ?><div class="text-secondary small"><?= esc($r['barcode']); ?></div></td><td><?= esc(substr($r['tanggal_jatuh_tempo'],0,10)); ?></td><td><?= substr($r['tanggal_jatuh_tempo'],0,10)<$today?'Terlambat':'Dipinjam'; ?></td><td><div class="d-flex flex-wrap gap-2"><a class="btn btn-sm btn-maroon" href="<?= $link('admin/sirkulasi/kembali',['id_detail'=>(int)$r['id_detail']]); ?>">Catat Pengembalian</a><?php if ($aktif): ?><a class="btn btn-sm btn-outline-secondary" href="<?= $link('admin/layanan/perpanjangan',['id_detail'=>(int)$r['id_detail']]); ?>">Perpanjang Masa Pinjam</a><?php endif; ?></div></td></tr><?php endforeach; ?>
<?php if (!$pinjaman): ?><tr><td colspan="4">Tidak ada buku yang sedang dipinjam.</td></tr><?php endif; ?></tbody></table></div></div>
</div>
</div><!-- /.usn-module -->
<?= $this->endSection(); ?>

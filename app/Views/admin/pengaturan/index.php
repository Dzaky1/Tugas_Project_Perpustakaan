<?= $this->extend('admin/layout'); ?>
<?= $this->section('page_head'); ?>
<style>body{background:#f1f5f9}.btn-maroon{background:#8B0000;color:white}</style>
<?= $this->endSection(); ?>
<?= $this->section('content'); ?>
<?= $this->include('admin/_module_theme'); ?>
<div class="usn-module">
<div class="container" style="max-width:850px"><?= perpus_nav_button('btn btn-outline-secondary mb-3'); ?><header class="usn-module-hero mb-4">
    <div class="usn-hero-copy"><span class="usn-hero-kicker">ADMINISTRASI</span>
        <h1>Pengaturan Perpustakaan</h1><p>Atur identitas, batas peminjaman, reservasi, dan ketentuan denda.</p></div>
    <div class="usn-hero-mark" aria-hidden="true"><svg viewBox="0 0 24 24" width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"><path d="M3 5c3-1 6-1 9 1 3-2 6-2 9-1v14c-3-1-6-1-9 1-3-2-6-2-9-1zM12 6v14M6 9h3m6 0h3M6 13h3m6 0h3"/></svg></div>
</header>
<?php if (perpus_nav_has_shortcuts(['admin/sirkulasi','admin/layanan/perpanjangan','admin/layanan/reservasi'])): ?><div class="d-flex flex-wrap gap-2 mb-3 d-print-none"><?php if (perpus_nav_show_shortcut('admin/sirkulasi')): ?><a class="btn btn-sm btn-outline-secondary" href="<?= esc(perpus_nav_url(base_url('admin/sirkulasi')), 'attr'); ?>">Lihat Transaksi Pinjaman</a><?php endif; ?><?php if (perpus_nav_show_shortcut('admin/layanan/perpanjangan')): ?><a class="btn btn-sm btn-outline-secondary" href="<?= esc(perpus_nav_url(base_url('admin/layanan/perpanjangan')), 'attr'); ?>">Perpanjang Masa Pinjam</a><?php endif; ?><?php if (perpus_nav_show_shortcut('admin/layanan/reservasi')): ?><a class="btn btn-sm btn-outline-secondary" href="<?= esc(perpus_nav_url(base_url('admin/layanan/reservasi')), 'attr'); ?>">Pesankan Buku</a><?php endif; ?></div><?php endif; ?>
<?php foreach (['success'=>'success','error'=>'danger'] as $k=>$v): if ($m=session()->getFlashdata($k)): ?><div class="alert alert-<?= $v; ?>"><?= esc($m); ?></div><?php endif; endforeach; ?>
<div class="card"><div class="card-body"><form action="<?= esc(perpus_nav_url(base_url('admin/pengaturan/simpan'), 'form'), 'attr'); ?>" method="post"><?= csrf_field(); ?>
<div class="mb-3"><label class="form-label">Nama Perpustakaan</label><input name="nama_perpustakaan" maxlength="150" class="form-control" value="<?= esc($pengaturan['nama_perpustakaan']); ?>" required></div>
<div class="mb-3"><label class="form-label">Alamat</label><textarea name="alamat" class="form-control"><?= esc($pengaturan['alamat'] ?? ''); ?></textarea></div>
<div class="row g-3"><div class="col-md-6"><label class="form-label">Maksimal Buku Dipinjam</label><input type="number" min="1" max="100" name="maksimal_buku_dipinjam" class="form-control" required value="<?= (int) $pengaturan['maksimal_buku_dipinjam']; ?>"></div>
<div class="col-md-6"><label class="form-label">Maksimal Hari Pinjam</label><input type="number" min="1" max="365" name="maksimal_hari_pinjam" class="form-control" required value="<?= (int) $pengaturan['maksimal_hari_pinjam']; ?>"></div>
<div class="col-md-6"><label class="form-label">Maksimal Perpanjangan</label><input type="number" min="0" max="100" name="maksimal_perpanjangan" class="form-control" required value="<?= (int) $pengaturan['maksimal_perpanjangan']; ?>"></div>
<div class="col-md-6"><label class="form-label">Masa Berlaku Reservasi (hari)</label><input type="number" min="1" max="365" name="masa_berlaku_reservasi_hari" class="form-control" required value="<?= (int) $pengaturan['masa_berlaku_reservasi_hari']; ?>"></div>
<div class="col-md-6"><label class="form-label">Denda per Hari (Rp)</label><input type="number" min="0" step="0.01" name="denda_per_hari" max="9999999999.99" class="form-control" required value="<?= esc($pengaturan['denda_per_hari']); ?>"></div>
<div class="col-md-6"><label class="form-label">Blokir Jika Ada Denda</label><select name="blokir_jika_ada_denda" class="form-select"><option value="1" <?= (int) $pengaturan['blokir_jika_ada_denda'] === 1 ? 'selected':''; ?>>Ya</option><option value="0" <?= (int) $pengaturan['blokir_jika_ada_denda'] === 0 ? 'selected':''; ?>>Tidak</option></select></div></div>
<p class="text-secondary mt-3">Denda keterlambatan: toleransi 3 hari kalender, tarif per hari mulai hari ke-4. Tarif saat ini berlaku untuk tagihan yang belum dibukukan (termasuk pinjaman aktif); tagihan lama tidak diubah. Tarif 0 berarti bebas denda.</p><button class="btn btn-maroon mt-2" type="submit">Simpan Pengaturan</button></form></div></div></div>

</div><!-- /.usn-module -->
<?= $this->endSection(); ?>

<?= $this->extend('admin/layout'); ?>
<?= $this->section('page_head'); ?>
<style>body{background:#f1f5f9}.btn-maroon{background:#8B0000;color:white}</style>
<?= $this->endSection(); ?>
<?= $this->section('content'); ?>
<?= $this->include('admin/_module_theme'); ?>
<div class="usn-module">
<div class="container-xl">
<?= perpus_nav_button('btn btn-outline-secondary mb-3'); ?><header class="usn-module-hero mb-4">
    <div class="usn-hero-copy"><span class="usn-hero-kicker">DATA MASTER</span>
        <h1>Data Master Akademik &amp; Petugas</h1><p>Kelola fakultas, program studi, dan petugas perpustakaan.</p></div>
    <div class="usn-hero-mark" aria-hidden="true"><svg viewBox="0 0 24 24" width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"><path d="M3 5c3-1 6-1 9 1 3-2 6-2 9-1v14c-3-1-6-1-9 1-3-2-6-2-9-1zM12 6v14M6 9h3m6 0h3M6 13h3m6 0h3"/></svg></div>
</header>
<div class="row g-3 mb-4 usn-stats" aria-label="Ringkasan data yang ditampilkan">
<div class="col-sm-6 col-lg-4"><div class="usn-stat usn-stat-1"><span class="usn-stat-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="23" height="23" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19V5m0 14h16M8 15v-4m4 4V7m4 8v-6"/></svg></span><div><div class="usn-stat-label">Fakultas terdata</div><strong><?= number_format(count($fakultas), 0, ',', '.'); ?></strong></div></div></div>
<div class="col-sm-6 col-lg-4"><div class="usn-stat usn-stat-2"><span class="usn-stat-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="23" height="23" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19V5m0 14h16M8 15v-4m4 4V7m4 8v-6"/></svg></span><div><div class="usn-stat-label">Program studi terdata</div><strong><?= number_format(count($prodi), 0, ',', '.'); ?></strong></div></div></div>
<div class="col-sm-6 col-lg-4"><div class="usn-stat usn-stat-3"><span class="usn-stat-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="23" height="23" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19V5m0 14h16M8 15v-4m4 4V7m4 8v-6"/></svg></span><div><div class="usn-stat-label">Petugas terdata</div><strong><?= number_format(count($petugas), 0, ',', '.'); ?></strong></div></div></div>
</div><?php if (perpus_nav_has_shortcuts(['admin/anggota','admin/sirkulasi/pinjam','admin/layanan/denda'])): ?><div class="d-flex flex-wrap gap-2 mb-3 d-print-none"><?php if (perpus_nav_show_shortcut('admin/anggota')): ?><a class="btn btn-sm btn-maroon" href="<?= esc(perpus_nav_url(base_url('admin/anggota')), 'attr'); ?>">Lihat Data Anggota</a><?php endif; ?><?php if (perpus_nav_show_shortcut('admin/sirkulasi/pinjam')): ?><a class="btn btn-sm btn-outline-secondary" href="<?= esc(perpus_nav_url(base_url('admin/sirkulasi/pinjam')), 'attr'); ?>">Catat Peminjaman</a><?php endif; ?><?php if (perpus_nav_show_shortcut('admin/layanan/denda')): ?><a class="btn btn-sm btn-outline-secondary" href="<?= esc(perpus_nav_url(base_url('admin/layanan/denda')), 'attr'); ?>">Lihat &amp; Bayar Denda</a><?php endif; ?></div><?php endif; ?>
<?php foreach (['success'=>'success', 'error'=>'danger'] as $k=>$v): if ($m=session()->getFlashdata($k)): ?><div class="alert alert-<?= $v; ?>"><?= esc($m); ?></div><?php endif; endforeach; ?>
<div class="row g-3 mb-4"><div class="col-lg-4"><div class="card h-100"><div class="card-header"><h3>Tambah Fakultas</h3></div><div class="card-body"><form method="post" action="<?= esc(perpus_nav_url(base_url('admin/master/fakultas'), 'form'), 'attr'); ?>"><?= csrf_field(); ?>
<div class="mb-2"><label class="form-label">Kode Fakultas</label><input name="kode_fakultas" class="form-control" maxlength="20" required></div>
<div class="mb-3"><label class="form-label">Nama Fakultas</label><input name="nama_fakultas" class="form-control" maxlength="150" required></div>
<button type="submit" class="btn btn-maroon">Simpan Fakultas</button></form></div></div></div>
<div class="col-lg-4"><div class="card h-100"><div class="card-header"><h3>Tambah Prodi</h3></div><div class="card-body"><form method="post" action="<?= esc(perpus_nav_url(base_url('admin/master/prodi'), 'form'), 'attr'); ?>"><?= csrf_field(); ?>
<div class="mb-2"><label class="form-label">Fakultas</label><select name="id_fakultas" class="form-select" required><option value="">Pilih Fakultas</option><?php foreach ($fakultas as $f): if ($f['status'] === 'aktif'): ?><option value="<?= $f['id_fakultas']; ?>"><?= esc($f['nama_fakultas']); ?></option><?php endif; endforeach; ?></select></div>
<div class="mb-2"><label class="form-label">Kode Prodi</label><input name="kode_prodi" class="form-control" maxlength="20" required></div>
<div class="mb-2"><label class="form-label">Nama Prodi</label><input name="nama_prodi" class="form-control" maxlength="150" required></div>
<div class="mb-3"><label class="form-label">Jenjang</label><input name="jenjang" class="form-control" maxlength="20" placeholder="S1 / D3"></div>
<button type="submit" class="btn btn-maroon">Simpan Prodi</button></form></div></div></div>
<div class="col-lg-4"><div class="card h-100"><div class="card-header"><h3>Tambah Petugas</h3></div><div class="card-body"><form method="post" action="<?= esc(perpus_nav_url(base_url('admin/master/petugas'), 'form'), 'attr'); ?>"><?= csrf_field(); ?>
<div class="mb-2"><label class="form-label">Kode Petugas</label><input name="kode_petugas" class="form-control" maxlength="30" required></div>
<div class="mb-2"><label class="form-label">Nama Petugas</label><input name="nama_petugas" class="form-control" maxlength="150" required></div>
<div class="mb-2"><label class="form-label">Jabatan</label><input name="jabatan" class="form-control" maxlength="100" required></div>
<div class="mb-3"><label class="form-label">Email (opsional)</label><input name="email" type="email" class="form-control"></div>
<button type="submit" class="btn btn-maroon">Simpan Petugas</button></form></div></div></div></div>
<div class="row g-3"><div class="col-lg-4"><div class="card"><div class="card-header">Fakultas</div><div class="table-responsive"><table class="table"><tbody><?php foreach ($fakultas as $f): ?><tr><td><?= esc($f['kode_fakultas']); ?></td><td><?= esc($f['nama_fakultas']); ?></td></tr><?php endforeach; ?></tbody></table></div></div></div>
<div class="col-lg-4"><div class="card"><div class="card-header">Program Studi</div><div class="table-responsive"><table class="table"><tbody><?php foreach ($prodi as $p): ?><tr><td><?= esc($p['kode_prodi']); ?></td><td><?= esc($p['nama_prodi']); ?></td><td><?= esc($p['nama_fakultas']); ?></td></tr><?php endforeach; ?></tbody></table></div></div></div>
<div class="col-lg-4"><div class="card"><div class="card-header">Petugas</div><div class="table-responsive"><table class="table"><tbody><?php foreach ($petugas as $p): ?><tr><td><?= esc($p['kode_petugas']); ?></td><td><?= esc($p['nama_petugas']); ?></td></tr><?php endforeach; ?></tbody></table></div></div></div></div>
<?php if (perpus_nav_has_shortcuts(['admin/anggota','admin/sirkulasi'])): ?><div class="mt-4 d-flex gap-2"><?php if (perpus_nav_show_shortcut('admin/anggota')): ?><a class="btn btn-outline-secondary" href="<?= esc(perpus_nav_url(base_url('admin/anggota')), 'attr'); ?>">Kelola Data Anggota</a><?php endif; ?><?php if (perpus_nav_show_shortcut('admin/sirkulasi')): ?><a class="btn btn-outline-secondary" href="<?= esc(perpus_nav_url(base_url('admin/sirkulasi')), 'attr'); ?>">Lihat Transaksi Pinjaman</a><?php endif; ?></div><?php endif; ?>
</div>

</div><!-- /.usn-module -->
<?= $this->endSection(); ?>

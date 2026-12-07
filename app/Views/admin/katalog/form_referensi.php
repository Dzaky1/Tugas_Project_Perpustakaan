<?= $this->extend('admin/layout'); ?>
<?= $this->section('page_head'); ?>
<style>body{background:#f1f5f9;font-family:'Plus Jakarta Sans',Arial,sans-serif}.btn-maroon{background:#8B0000;color:#fff}.btn-maroon:hover{background:#600;color:#fff}</style>
<?= $this->endSection(); ?>
<?= $this->section('content'); ?>
<?= $this->include('admin/_module_theme'); ?>
<div class="usn-module">
<div class="container" style="max-width:700px"><?= perpus_nav_button(); ?><header class="usn-module-hero mb-4">
    <div class="usn-hero-copy"><span class="usn-hero-kicker">KATALOG</span>
        <h1>Data Referensi</h1><p>Perbarui informasi referensi katalog perpustakaan.</p></div>
    <div class="usn-hero-mark" aria-hidden="true"><svg viewBox="0 0 24 24" width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"><path d="M3 5c3-1 6-1 9 1 3-2 6-2 9-1v14c-3-1-6-1-9 1-3-2-6-2-9-1zM12 6v14M6 9h3m6 0h3M6 13h3m6 0h3"/></svg></div>
</header>
<div class="card shadow-sm rounded-3"><div class="card-header"><h2 class="m-0"><?= esc($title); ?></h2></div><div class="card-body">
<?php if (session()->getFlashdata('error')): ?><div class="alert alert-danger"><?= esc(session()->getFlashdata('error')); ?></div><?php endif; ?>
<form action="<?= esc(perpus_nav_url($action, 'form'), 'attr'); ?>" method="post"><?= csrf_field(); ?>
<?php if ($jenis === 'kategori'): ?>
<div class="mb-3"><label class="form-label">Nama Kategori *</label><input class="form-control" required maxlength="100" name="nama_kategori" value="<?= esc($data['nama_kategori']); ?>"></div>
<div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="deskripsi" maxlength="255" class="form-control"><?= esc($data['deskripsi'] ?? ''); ?></textarea></div>
<?php else: ?>
<div class="mb-3"><label class="form-label">Kode Rak *</label><input class="form-control" required maxlength="30" name="kode_rak" value="<?= esc($data['kode_rak']); ?>"></div>
<div class="mb-3"><label class="form-label">Nama Rak</label><input class="form-control" maxlength="100" name="nama_rak" value="<?= esc($data['nama_rak'] ?? ''); ?>"></div>
<div class="mb-3"><label class="form-label">Lokasi</label><input class="form-control" maxlength="150" name="lokasi" value="<?= esc($data['lokasi'] ?? ''); ?>"></div>
<?php endif; ?>
<div class="mb-3"><label class="form-label">Status</label><select class="form-select" name="status"><option value="aktif" <?= $data['status'] === 'aktif' ? 'selected' : ''; ?>>Aktif</option><option value="nonaktif" <?= $data['status'] === 'nonaktif' ? 'selected' : ''; ?>>Nonaktif</option></select></div>
<div class="d-flex gap-2 justify-content-end"><button class="btn btn-maroon" type="submit">Simpan Perubahan</button></div>
</form></div></div></div>

</div><!-- /.usn-module -->
<?= $this->endSection(); ?>

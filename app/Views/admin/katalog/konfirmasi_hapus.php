<?= $this->extend('admin/layout'); ?>
<?= $this->section('page_head'); ?>
<style>body{background:#f1f5f9;font-family:'Plus Jakarta Sans',Arial,sans-serif}.btn-maroon{background:#8B0000;color:#fff}.btn-maroon:hover{background:#600;color:#fff}</style>
<?= $this->endSection(); ?>
<?= $this->section('content'); ?>
<?= $this->include('admin/_module_theme'); ?>
<div class="usn-module">
<div class="container" style="max-width:650px"><?= perpus_nav_button(); ?><header class="usn-module-hero mb-4">
    <div class="usn-hero-copy"><span class="usn-hero-kicker">KATALOG</span>
        <h1>Konfirmasi Tindakan</h1><p>Periksa informasi sebelum melanjutkan perubahan status.</p></div>
    <div class="usn-hero-mark" aria-hidden="true"><svg viewBox="0 0 24 24" width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"><path d="M3 5c3-1 6-1 9 1 3-2 6-2 9-1v14c-3-1-6-1-9 1-3-2-6-2-9-1zM12 6v14M6 9h3m6 0h3M6 13h3m6 0h3"/></svg></div>
</header>
<div class="card shadow-sm rounded-3">
<div class="card-header"><h2 class="m-0"><?= esc($title ?? 'Konfirmasi'); ?></h2></div>
<div class="card-body"><p>Anda akan mengubah status: <strong><?= esc($nama ?? ''); ?></strong>.</p>
<p class="text-secondary"><?= esc($keterangan ?? ''); ?></p>
<form action="<?= esc(perpus_nav_url($action, 'form'), 'attr'); ?>" method="post"><?= csrf_field(); ?>
<div class="d-flex gap-2 justify-content-end"><?= perpus_nav_button('btn btn-outline-secondary', true); ?>
<button class="btn btn-maroon" type="submit">Ya, Lanjutkan</button></div></form></div></div></div>

</div><!-- /.usn-module -->
<?= $this->endSection(); ?>

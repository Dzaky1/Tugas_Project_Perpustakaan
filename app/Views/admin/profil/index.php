<?= $this->extend('admin/layout'); ?>
<?= $this->section('page_head'); ?>
<style>body{background:#f1f5f9}.btn-maroon{background:#8B0000;color:white}</style>
<?= $this->endSection(); ?>
<?= $this->section('content'); ?>
<?= $this->include('admin/_module_theme'); ?>
<div class="usn-module">
<div class="container" style="max-width:700px"><?= perpus_nav_button('btn btn-outline-secondary mb-3'); ?><header class="usn-module-hero mb-4">
    <div class="usn-hero-copy"><span class="usn-hero-kicker">AKUN ADMINISTRATOR</span>
        <h1>Profil Administrator</h1><p>Kelola informasi akun, foto profil, dan keamanan kata sandi.</p></div>
    <div class="usn-hero-mark" aria-hidden="true"><svg viewBox="0 0 24 24" width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"><path d="M3 5c3-1 6-1 9 1 3-2 6-2 9-1v14c-3-1-6-1-9 1-3-2-6-2-9-1zM12 6v14M6 9h3m6 0h3M6 13h3m6 0h3"/></svg></div>
</header>
<div class="card"><div class="card-header"><h2>Profil Administrator</h2><?php if (perpus_nav_has_shortcuts(['admin/layanan/log'])): ?><div class="d-flex flex-wrap gap-2 mb-3 d-print-none"><?php if (perpus_nav_show_shortcut('admin/layanan/log')): ?><a class="btn btn-sm btn-outline-secondary" href="<?= esc(perpus_nav_url(base_url('admin/layanan/log')), 'attr'); ?>">Riwayat Aktivitas</a><?php endif; ?></div><?php endif; ?></div><div class="card-body">
<?php foreach (['success'=>'success','error'=>'danger'] as $k=>$v): if ($m=session()->getFlashdata($k)): ?><div class="alert alert-<?= $v; ?>"><?= esc($m); ?></div><?php endif; endforeach; ?>
<div class="d-flex flex-column flex-sm-row align-items-center align-items-sm-start gap-3 mb-4">
    <?php if (!empty($fotoProfilAda)): ?>
        <img src="<?= esc(base_url('admin/profil/foto'), 'attr'); ?>" alt="Foto profil administrator" width="112" height="112" class="rounded-circle border" style="object-fit:cover;flex-shrink:0;">
    <?php else: ?>
        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:112px;height:112px;flex-shrink:0;background:#f8e9e9;color:#8B0000;" role="img" aria-label="Ikon profil bawaan">
            <svg width="54" height="54" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21v-2a8 8 0 0 1 16 0v2"/></svg>
        </div>
    <?php endif; ?>
    <div class="flex-fill w-100">
        <h3 class="mb-2">Foto Profil</h3>
        <form method="post" enctype="multipart/form-data" action="<?= esc(perpus_nav_url(base_url('admin/profil/foto'), 'form'), 'attr'); ?>">
            <?= csrf_field(); ?>
            <label class="form-label" for="foto_profil">Pilih foto dari perangkat</label>
            <input type="file" id="foto_profil" name="foto_profil" class="form-control" accept="image/jpeg,image/png,image/webp" aria-describedby="foto_bantuan" required>
            <div id="foto_bantuan" class="form-hint mb-3">JPG, JPEG, PNG, atau WebP. Maksimal 2 MB.</div>
            <button class="btn btn-maroon" type="submit"><?= !empty($fotoProfilAda) ? 'Ganti Foto Profil' : 'Simpan Foto Profil'; ?></button>
        </form>
        <?php if (!empty($fotoProfilAda)): ?>
            <form method="post" class="mt-2" action="<?= esc(perpus_nav_url(base_url('admin/profil/foto/hapus'), 'form'), 'attr'); ?>" data-usn-confirm="Hapus foto profil dan kembali ke ikon bawaan?" onsubmit="return confirm('Hapus foto profil dan kembali ke ikon bawaan?');">
                <?= csrf_field(); ?>
                <button class="btn btn-outline-danger" type="submit">Hapus Foto Profil</button>
            </form>
        <?php endif; ?>
    </div>
</div>
<hr>
<p><strong>Username:</strong> <?= esc($user['username'] ?? '-'); ?></p><p><strong>Peran:</strong> <?= esc($user['role'] ?? '-'); ?></p><p><strong>Status:</strong> <?= esc($user['status'] ?? '-'); ?></p>
<h3>Ganti Kata Sandi</h3><form method="post" action="<?= esc(perpus_nav_url(base_url('admin/profil/ganti-password'), 'form'), 'attr'); ?>"><?= csrf_field(); ?>
<div class="mb-2"><label class="form-label" for="password_lama">Kata Sandi Saat Ini</label><input type="password" id="password_lama" name="password_lama" class="form-control" autocomplete="current-password" required></div>
<div class="mb-2"><label class="form-label" for="password_baru">Kata Sandi Baru</label><input type="password" id="password_baru" name="password_baru" class="form-control" autocomplete="new-password" required aria-describedby="password_bantuan"><div id="password_bantuan" class="form-hint">Pilih kata sandi sesuai keinginan. Untuk keamanan akun, disarankan menggunakan minimal 12 karakter yang sulit ditebak.</div></div>
<div class="mb-3"><label class="form-label" for="konfirmasi_password">Ulangi Kata Sandi Baru</label><input type="password" id="konfirmasi_password" name="konfirmasi_password" class="form-control" autocomplete="new-password" required></div>
<button class="btn btn-maroon" type="submit">Perbarui Kata Sandi</button></form></div></div></div>

</div><!-- /.usn-module -->
<?= $this->endSection(); ?>


<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<?= $this->include('admin/_module_theme'); ?>
<div class="usn-module">
<div class="container-xl"><?= perpus_nav_button('btn btn-outline-secondary mb-3'); ?><header class="usn-module-hero mb-4">
    <div class="usn-hero-copy"><span class="usn-hero-kicker">ADMINISTRASI</span>
        <h1>Riwayat Aktivitas</h1><p>Pantau catatan tindakan pengguna dalam sistem.</p></div>
    <div class="usn-hero-mark" aria-hidden="true"><svg viewBox="0 0 24 24" width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"><path d="M3 5c3-1 6-1 9 1 3-2 6-2 9-1v14c-3-1-6-1-9 1-3-2-6-2-9-1zM12 6v14M6 9h3m6 0h3M6 13h3m6 0h3"/></svg></div>
</header>
<div class="alert alert-info mb-3" role="note"><strong>Gunakan halaman ini untuk melihat</strong> siapa yang melakukan tindakan, kapan tindakan dilakukan, dan data yang terkait. Tidak ada transaksi yang perlu diinput di sini.</div><?php if (perpus_nav_has_shortcuts(['admin/profil','admin/laporan'])): ?><div class="d-flex flex-wrap gap-2 mb-3 d-print-none"><?php if (perpus_nav_show_shortcut('admin/profil')): ?><a class="btn btn-sm btn-outline-secondary" href="<?= esc(perpus_nav_url(base_url('admin/profil')), 'attr'); ?>">Profil Administrator</a><?php endif; ?><?php if (perpus_nav_show_shortcut('admin/laporan')): ?><a class="btn btn-sm btn-outline-secondary" href="<?= esc(perpus_nav_url(base_url('admin/laporan')), 'attr'); ?>">Laporan Sistem</a><?php endif; ?></div><?php endif; ?><div class="card"><div class="card-header"><h3>200 Aktivitas Terbaru</h3></div><div class="table-responsive"><table class="table table-striped"><thead><tr><th>Waktu</th><th>Pengguna</th><th>Aktivitas</th><th>Tabel</th><th>ID Record</th></tr></thead><tbody><?php foreach($data as $d): ?><tr><td><?= esc($d['created_at']) ?></td><td><?= esc($d['username']??'—') ?></td><td><?= esc($d['aktivitas']) ?></td><td><?= esc($d['nama_tabel']??'—') ?></td><td><?= esc($d['id_record']??'—') ?></td></tr><?php endforeach ?><?php if(!$data): ?><tr><td colspan="5">Belum ada aktivitas tercatat.</td></tr><?php endif ?></tbody></table></div></div></div>

</div><!-- /.usn-module -->
<?= $this->endSection() ?>

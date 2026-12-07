<?= $this->extend('admin/layout'); ?>
<?= $this->section('content'); ?>
<?= $this->include('admin/_module_theme'); ?>
<div class="usn-module">
<div class="container-xl">
<?= perpus_nav_button('btn btn-outline-secondary mb-3'); ?>
<header class="usn-module-hero mb-4">
    <div class="usn-hero-copy"><span class="usn-hero-kicker">KEANGGOTAAN</span>
        <h1>Data Keanggotaan</h1><p>Cari, daftarkan, dan layani anggota perpustakaan.</p></div>
    <div class="usn-hero-mark" aria-hidden="true"><svg viewBox="0 0 24 24" width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"><path d="M3 5c3-1 6-1 9 1 3-2 6-2 9-1v14c-3-1-6-1-9 1-3-2-6-2-9-1zM12 6v14M6 9h3m6 0h3M6 13h3m6 0h3"/></svg></div>
</header>
<div class="row g-3 mb-4 usn-stats" aria-label="Ringkasan data yang ditampilkan">
<div class="col-sm-6 col-lg-4"><div class="usn-stat usn-stat-1"><span class="usn-stat-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="23" height="23" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19V5m0 14h16M8 15v-4m4 4V7m4 8v-6"/></svg></span><div><div class="usn-stat-label">Anggota ditampilkan</div><strong><?= number_format(count($anggota), 0, ',', '.'); ?></strong></div></div></div>
<div class="col-sm-6 col-lg-4"><div class="usn-stat usn-stat-2"><span class="usn-stat-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="23" height="23" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19V5m0 14h16M8 15v-4m4 4V7m4 8v-6"/></svg></span><div><div class="usn-stat-label">Anggota berstatus aktif</div><strong><?= number_format(count(array_filter($anggota, static fn($a) => ($a['status'] ?? '') === 'aktif')), 0, ',', '.'); ?></strong></div></div></div>
<div class="col-sm-6 col-lg-4"><div class="usn-stat usn-stat-3"><span class="usn-stat-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="23" height="23" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19V5m0 14h16M8 15v-4m4 4V7m4 8v-6"/></svg></span><div><div class="usn-stat-label">Program studi pilihan</div><strong><?= number_format(count($prodi), 0, ',', '.'); ?></strong></div></div></div>
</div>
<p class="text-secondary">Cari anggota berdasarkan NIM atau nama, lalu pilih Layani Anggota. Jika belum terdaftar, tambahkan anggota baru.</p>
<?php foreach (['error'=>'danger','success'=>'success'] as $tipe=>$warna): if ($s=session()->getFlashdata($tipe)): ?><div class="alert alert-<?= $warna; ?>" role="status"><?= esc($s); ?></div><?php endif; endforeach; ?>
<div class="card mb-4"><div class="card-body">
<form method="get" action="<?= esc(base_url('admin/anggota'),'attr'); ?>" role="search">
<?php if (perpus_nav_stack()): ?><input type="hidden" name="asal" value="<?= esc(json_encode(perpus_nav_stack()),'attr'); ?>"><?php endif; ?>
<label class="form-label" for="cari-anggota">Cari anggota</label><div class="d-flex flex-wrap gap-2"><input id="cari-anggota" type="search" name="q" class="form-control flex-fill" style="width:auto" maxlength="150" value="<?= esc($q,'attr'); ?>" placeholder="Ketik NIM atau nama anggota"><button class="btn btn-maroon" type="submit">Cari Anggota</button><?php if ($q!==''): ?><a class="btn btn-outline-secondary" href="<?= esc(perpus_nav_url(base_url('admin/anggota')),'attr'); ?>">Lihat Semua</a><?php endif; ?></div></form>
</div></div>
<div class="card mb-4"><details <?= (!$anggota || session()->getFlashdata('error')) ? 'open' : ''; ?>><summary class="card-header"><h3 class="d-inline">+ Daftarkan Anggota Baru</h3></summary><div class="card-body">
<form method="post" action="<?= esc(perpus_nav_url(base_url('admin/anggota/simpan'),'form'),'attr'); ?>"><?= csrf_field(); ?><div class="row g-3">
<div class="col-md-3"><label class="form-label" for="nim">NIM *</label><input id="nim" class="form-control" name="nim" maxlength="30" required></div>
<div class="col-md-3"><label class="form-label" for="nama">Nama Lengkap *</label><input id="nama" class="form-control" name="nama_lengkap" required maxlength="150"></div>
<div class="col-md-3"><label class="form-label" for="prodi">Program Studi (Jurusan) *</label><select id="prodi" class="form-select" name="id_prodi" required><option value="">Pilih Program Studi USN Papua</option><?php foreach ($prodi as $p): ?><option value="<?= (int)$p['id_prodi']; ?>"><?= esc($p['nama_prodi']); ?></option><?php endforeach; ?></select><?php if (count($prodi)<5): ?><small class="text-danger">Pilihan jurusan belum lengkap. Hubungi pengelola sistem untuk sinkronisasi data.</small><?php endif; ?></div>
<div class="col-md-3"><label class="form-label" for="email">Email (opsional)</label><input id="email" type="email" name="email" maxlength="150" class="form-control"></div>
<div class="col-12"><button type="submit" class="btn btn-maroon" <?= !$prodi?'disabled':''; ?>>Simpan Anggota Baru</button></div></div></form></div></details></div>
<div class="card"><div class="card-header"><h3>Daftar Anggota (<?= count($anggota); ?>)</h3></div><div class="table-responsive"><table class="table table-striped"><thead><tr><th>NIM</th><th>Nama</th><th>Program Studi</th><th>Status</th><th>Tindakan</th></tr></thead><tbody>
<?php foreach ($anggota as $a): ?><tr><td><?= esc($a['nim']); ?></td><td><?= esc($a['nama_lengkap']); ?></td><td><?= esc($a['nama_prodi']); ?></td><td><?= esc(ucfirst($a['status'])); ?></td><td><a class="btn btn-maroon btn-sm" href="<?= esc(perpus_nav_url(base_url('admin/anggota/layani/'.(int)$a['id_anggota'])),'attr'); ?>">Layani Anggota</a></td></tr><?php endforeach; ?>
<?php if (!$anggota): ?><tr><td colspan="5"><?= $q!==''?'Anggota tidak ditemukan. Coba NIM atau nama lain.':'Belum ada anggota. Gunakan form pendaftaran di atas.'; ?></td></tr><?php endif; ?></tbody></table></div></div>
</div>
</div><!-- /.usn-module -->
<?= $this->endSection(); ?>

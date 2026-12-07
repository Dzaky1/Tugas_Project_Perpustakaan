<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<?= $this->include('admin/_module_theme'); ?>
<div class="usn-module">
<?php $konteks=[]; if(!empty($idAnggota)) $konteks['id_anggota']=(int)$idAnggota; if(!empty($idBuku)) $konteks['id_buku']=(int)$idBuku; $qs=$konteks ? '?'.http_build_query($konteks) : ''; ?>

<?php $rupiah=static fn($n)=>'Rp'.number_format((float)$n,2,',','.'); ?>
<div class="container-xl"><?= perpus_nav_button('btn btn-outline-secondary mb-3'); ?><header class="usn-module-hero mb-4">
    <div class="usn-hero-copy"><span class="usn-hero-kicker">LAYANAN PERPUSTAKAAN</span>
        <h1>Pembayaran Denda</h1><p>Kelola tagihan, pembayaran, dan riwayat denda anggota.</p></div>
    <div class="usn-hero-mark" aria-hidden="true"><svg viewBox="0 0 24 24" width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"><path d="M3 5c3-1 6-1 9 1 3-2 6-2 9-1v14c-3-1-6-1-9 1-3-2-6-2-9-1zM12 6v14M6 9h3m6 0h3M6 13h3m6 0h3"/></svg></div>
</header>
<div class="row g-3 mb-4 usn-stats" aria-label="Ringkasan data yang ditampilkan">
<div class="col-sm-6 col-lg-4"><div class="usn-stat usn-stat-1"><span class="usn-stat-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="23" height="23" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19V5m0 14h16M8 15v-4m4 4V7m4 8v-6"/></svg></span><div><div class="usn-stat-label">Estimasi denda berjalan</div><strong><?= number_format(count($estimasi), 0, ',', '.'); ?></strong></div></div></div>
<div class="col-sm-6 col-lg-4"><div class="usn-stat usn-stat-2"><span class="usn-stat-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="23" height="23" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19V5m0 14h16M8 15v-4m4 4V7m4 8v-6"/></svg></span><div><div class="usn-stat-label">Tagihan dalam daftar</div><strong><?= number_format(count($data), 0, ',', '.'); ?></strong></div></div></div>
<div class="col-sm-6 col-lg-4"><div class="usn-stat usn-stat-3"><span class="usn-stat-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="23" height="23" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19V5m0 14h16M8 15v-4m4 4V7m4 8v-6"/></svg></span><div><div class="usn-stat-label">Pembayaran terdata</div><strong><?= number_format(count($riwayat), 0, ',', '.'); ?></strong></div></div></div>
</div><div class="alert alert-info mb-3" role="note"><strong>Alur pembayaran:</strong> Pilih tagihan pada daftar, pilih metode pembayaran, masukkan uang yang diterima, lalu pilih petugas dan simpan. Untuk tunai, kembalian dihitung otomatis.</div><?= $this->include('admin/layanan/_pesan') ?><?php if (perpus_nav_has_shortcuts(['admin/anggota','admin/sirkulasi','admin/laporan'])): ?><div class="d-flex flex-wrap gap-2 mb-3 d-print-none"><?php if (perpus_nav_show_shortcut('admin/anggota')): ?><a class="btn btn-sm btn-outline-secondary" href="<?= esc(perpus_nav_url(base_url('admin/anggota')), 'attr'); ?>">Lihat Data Anggota</a><?php endif; ?><?php if (perpus_nav_show_shortcut('admin/sirkulasi')): ?><a class="btn btn-sm btn-outline-secondary" href="<?= esc(perpus_nav_url(base_url('admin/sirkulasi') . (!empty($idAnggota) ? '?id_anggota='.(int)$idAnggota : '')), 'attr'); ?>">Lihat Riwayat Pinjaman</a><?php endif; ?><?php if (perpus_nav_show_shortcut('admin/laporan')): ?><a class="btn btn-sm btn-outline-secondary" href="<?= esc(perpus_nav_url(base_url('admin/laporan')), 'attr'); ?>">Lihat Laporan</a><?php endif; ?></div><?php endif; ?><?php if ($qs): ?><div class="alert alert-info">Menampilkan konteks data terpilih. <a class="btn btn-sm btn-outline-secondary" href="<?= esc(perpus_nav_url(base_url('admin/layanan/denda')), 'attr'); ?>">Lepas Filter / Lihat Semua</a></div><?php endif ?>
<div class="card mb-4"><div class="card-header"><h3>Denda Berjalan — Buku Belum Kembali</h3></div><div class="card-body"><p class="text-muted mb-2">Otomatis dihitung saat halaman dibuka. Toleransi 3 hari kalender; mulai hari ke-4, <?= $rupiah($tarifDenda) ?> per buku per hari. Ini estimasi, bukan tagihan yang dapat dibayar. Tagihan final dibuat saat pengembalian.</p><div class="table-responsive"><table class="table table-striped"><thead><tr><th>Anggota</th><th>Buku</th><th>Jatuh Tempo</th><th>Terlambat</th><th>Hari Dikenai Denda</th><th>Estimasi</th><th>Aksi</th></tr></thead><tbody><?php foreach($estimasi as $e): ?><tr><td><?= esc($e['nama_lengkap']) ?></td><td><?= esc($e['judul'].' / '.$e['barcode']) ?></td><td><?= esc($e['tanggal_jatuh_tempo']) ?></td><td><?= (int)$e['estimasi']['hari_terlambat'] ?> hari</td><td><?= (int)$e['estimasi']['hari_dikenai'] ?> hari</td><td><?= $rupiah($e['estimasi']['jumlah']) ?></td><td><a class="btn btn-sm btn-maroon" href="<?= esc(perpus_nav_url(base_url('admin/sirkulasi/kembali').'?id_anggota='.(int)$e['id_anggota'].'&id_detail='.(int)$e['id_detail']), 'attr') ?>">Catat Pengembalian</a></td></tr><?php endforeach; if(!$estimasi): ?><tr><td colspan="7">Tidak ada pinjaman terlambat yang belum memiliki tagihan.</td></tr><?php endif ?></tbody></table></div></div></div>
<div class="card mb-4"><div class="card-header"><h3>Catat Pembayaran</h3></div><div class="card-body"><p class="text-muted">Catat pembayaran yang telah diterima petugas. Pembayaran transfer dan QRIS dicatat manual, bukan transaksi payment gateway.</p><form id="form-layanan" method="post" action="<?= esc(perpus_nav_url(base_url('admin/layanan/denda/bayar') . $qs, 'form'), 'attr'); ?>"><?= csrf_field() ?><div class="row g-3"><div class="col-md-6"><label class="form-label">Tagihan Denda</label><select class="form-select" id="tagihan-denda" name="id_denda" required><option value="">Pilih tagihan</option><?php foreach($data as $d): if($d['status_denda']!=='aktif'||(float)$d['sisa_denda']<=0)continue; ?><option value="<?= (int)$d['id_denda'] ?>" data-sisa="<?= esc((string)$d['sisa_denda'], 'attr') ?>" <?= (int)$d['id_denda'] === (int)($idDenda ?? 0) ? 'selected' : '' ?>><?= esc($d['nama_lengkap'].' — '.$d['judul'].' — '.ucfirst($d['jenis_denda']).' — '.$rupiah($d['sisa_denda'])) ?></option><?php endforeach ?></select></div><div class="col-md-3"><label class="form-label" for="jumlah-bayar" id="label-jumlah-bayar">Uang Tunai Diterima (Rp)</label><input class="form-control" type="number" id="jumlah-bayar" min="0.01" max="9999999999.99" step="0.01" name="jumlah_bayar" required><div class="form-text" id="petunjuk-bayar">Masukkan uang yang diserahkan anggota, termasuk jika lebih dari tagihan.</div></div><div class="col-md-3"><label class="form-label">Metode</label><select id="metode-bayar" name="metode_pembayaran" class="form-select"><option value="tunai">Tunai</option><option value="transfer">Transfer</option><option value="qris">QRIS</option><option value="lainnya">Lainnya</option></select></div><div class="col-md-6"><label class="form-label">Petugas</label><select class="form-select" name="id_petugas" required><option value="">Pilih petugas</option><?php foreach($petugas as $p): ?><option value="<?= (int)$p['id_petugas'] ?>"><?= esc($p['nama_petugas']) ?></option><?php endforeach ?></select></div><div class="col-md-6"><label class="form-label">Catatan / Referensi Pembayaran</label><input class="form-control" name="catatan" id="catatan-bayar" maxlength="150"><div class="form-text" id="petunjuk-catatan">Maksimal 150 karakter untuk tunai; rincian uang dan kembalian dicatat otomatis.</div></div><div class="col-12"><div class="alert alert-info mb-0" id="rincian-bayar" role="status" aria-live="polite"><strong>Rincian Pembayaran</strong><div class="row g-2 mt-1"><div class="col-md-3">Sisa tagihan saat ini<br><strong id="preview-tagihan">—</strong></div><div class="col-md-3">Denda yang dibayar<br><strong id="preview-dibayar">—</strong></div><div class="col-md-3" id="preview-kembalian-wrap">Uang kembalian<br><strong id="preview-kembalian">—</strong></div><div class="col-md-3">Sisa setelah bayar<br><strong id="preview-sisa">—</strong></div></div><div id="preview-pesan" class="mt-2"></div></div></div><div class="col-12"><button class="btn btn-maroon">Simpan Pembayaran Denda</button></div></div></form></div></div>
<div class="card mb-4"><div class="card-header"><h3>Daftar Tagihan</h3></div><div class="table-responsive"><table class="table table-striped"><thead><tr><th>ID</th><th>Anggota</th><th>Buku</th><th>Jenis</th><th>Denda</th><th>Dibayar</th><th>Sisa</th><th>Status</th><th>Aksi</th></tr></thead><tbody><?php foreach($data as $d): ?><tr><td><?= (int)$d['id_denda'] ?></td><td><?= esc($d['nama_lengkap']) ?></td><td><?= esc($d['judul']) ?></td><td><?= esc(ucfirst($d['jenis_denda'])) ?></td><td><?= $rupiah($d['jumlah_denda']) ?></td><td><?= $rupiah($d['total_dibayar']) ?></td><td><?= $d['status_denda']==='dihapuskan'?'—':$rupiah($d['sisa_denda']) ?></td><td><?= esc($d['status_pembayaran']) ?></td><td><?php if($d['status_denda']==='aktif' && (float)$d['sisa_denda']>0): ?><a class="btn btn-sm btn-maroon" href="<?= esc(perpus_nav_url(base_url('admin/layanan/denda') . '?id_anggota='.(int)$d['id_anggota'].'&id_denda='.(int)$d['id_denda']), 'attr'); ?>">Catat Pembayaran</a><?php else: ?>—<?php endif ?></td></tr><?php endforeach ?><?php if(!$data): ?><tr><td colspan="9">Belum ada tagihan denda.</td></tr><?php endif ?></tbody></table></div></div>
<div class="card"><div class="card-header"><h3>Riwayat Pembayaran</h3></div><div class="table-responsive"><table class="table"><thead><tr><th>ID Bayar</th><th>ID Denda</th><th>Nominal</th><th>Metode</th><th>Petugas</th><th>Tanggal</th><th>Catatan Pembayaran</th></tr></thead><tbody><?php foreach($riwayat as $r): ?><tr><td><?= (int)$r['id_pembayaran'] ?></td><td><?= (int)$r['id_denda'] ?></td><td><?= $rupiah($r['jumlah_bayar']) ?></td><td><?= esc($r['metode_pembayaran']) ?></td><td><?= esc($r['nama_petugas']) ?></td><td><?= esc($r['tanggal_bayar']) ?></td><td><?= esc($r['catatan'] ?? '—') ?></td></tr><?php endforeach ?><?php if(!$riwayat): ?><tr><td colspan="7">Belum ada pembayaran.</td></tr><?php endif ?></tbody></table></div></div></div>
<script>
(function () {
    'use strict';
    const form = document.getElementById('form-layanan');
    if (!form) return;
    const tagihan = document.getElementById('tagihan-denda');
    const uang = document.getElementById('jumlah-bayar');
    const metode = document.getElementById('metode-bayar');
    const catatan = document.getElementById('catatan-bayar');
    const el = id => document.getElementById(id);
    const format = new Intl.NumberFormat('id-ID', {style:'currency', currency:'IDR', minimumFractionDigits:0, maximumFractionDigits:2});
    const rupiah = sen => format.format(sen / 100);
    function sen(nilai) {
        if (!/^\d{1,10}(?:\.\d{1,2})?$/.test(nilai || '')) return null;
        const [bulat, pecahan = ''] = nilai.split('.');
        return Number(bulat) * 100 + Number(pecahan.padEnd(2, '0'));
    }
    function hitung() {
        const tunai = metode.value === 'tunai';
        const sisa = sen(tagihan.selectedOptions[0]?.dataset.sisa);
        const diterima = sen(uang.value);
        el('label-jumlah-bayar').textContent = tunai ? 'Uang Tunai Diterima (Rp)' : 'Jumlah Bayar (Rp)';
        el('petunjuk-bayar').textContent = tunai ? 'Masukkan uang yang diserahkan anggota, termasuk jika lebih dari tagihan.' : 'Masukkan nominal yang diterima. Tidak boleh melebihi sisa tagihan.';
        el('preview-kembalian-wrap').hidden = !tunai;
        catatan.maxLength = tunai ? 150 : 255;
        el('petunjuk-catatan').textContent = tunai ? 'Maksimal 150 karakter untuk tunai; rincian uang dan kembalian dicatat otomatis.' : 'Opsional, maksimal 255 karakter.';
        el('preview-tagihan').textContent = sisa === null ? '—' : rupiah(sisa);
        for (const id of ['preview-dibayar','preview-kembalian','preview-sisa']) el(id).textContent = '—';
        el('preview-pesan').textContent = '';
        uang.setCustomValidity('');
        catatan.setCustomValidity(catatan.value.length > catatan.maxLength ? 'Persingkat catatan sesuai batas karakter.' : '');
        if (sisa === null || sisa <= 0 || diterima === null || diterima <= 0) return;
        if (!tunai && diterima > sisa) {
            uang.setCustomValidity('Pembayaran non-tunai tidak boleh melebihi sisa tagihan.');
            el('preview-pesan').textContent = 'Kurangi nominal pembayaran non-tunai agar tidak melebihi tagihan.';
            return;
        }
        const dibayar = Math.min(sisa, diterima);
        const kembali = diterima - dibayar;
        el('preview-dibayar').textContent = rupiah(dibayar);
        el('preview-kembalian').textContent = rupiah(kembali);
        el('preview-sisa').textContent = rupiah(sisa - dibayar);
        el('preview-pesan').textContent = kembali > 0 ? 'Siapkan kembalian ' + rupiah(kembali) + '. Pastikan jumlah final pada pesan sukses setelah simpan.' : (sisa === dibayar ? 'Tagihan akan lunas setelah pembayaran berhasil disimpan.' : 'Pembayaran sebagian; sisa tagihan masih harus dibayar.');
    }
    for (const field of [tagihan, uang, metode, catatan]) { field.addEventListener('input', hitung); field.addEventListener('change', hitung); }
    hitung();
})();
</script>

</div><!-- /.usn-module -->
<?= $this->endSection() ?>

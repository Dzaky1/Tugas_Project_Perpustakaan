<?= $this->extend('admin/layout'); ?>
<?= $this->section('page_head'); ?>
<style>body{background:#f1f5f9}.btn-maroon{background:#8B0000;color:white}</style>
<?= $this->endSection(); ?>
<?= $this->section('content'); ?>
<?= $this->include('admin/_module_theme'); ?>
<div class="usn-module">
<?php $konteks=[]; if(!empty($idAnggota)) $konteks['id_anggota']=(int)$idAnggota; if(!empty($idBuku)) $konteks['id_buku']=(int)$idBuku; $qs=$konteks ? '?'.http_build_query($konteks) : ''; ?>

<div class="container" style="max-width:800px"><?= perpus_nav_button('btn btn-outline-secondary mb-3'); ?><header class="usn-module-hero mb-4">
    <div class="usn-hero-copy"><span class="usn-hero-kicker">SIRKULASI</span>
        <h1>Pengembalian Buku</h1><p>Catat pengembalian dan kondisi koleksi yang diterima.</p></div>
    <div class="usn-hero-mark" aria-hidden="true"><svg viewBox="0 0 24 24" width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"><path d="M3 5c3-1 6-1 9 1 3-2 6-2 9-1v14c-3-1-6-1-9 1-3-2-6-2-9-1zM12 6v14M6 9h3m6 0h3M6 13h3m6 0h3"/></svg></div>
</header>
<div class="card"><div class="card-header"><h2>Pengembalian Buku</h2></div><div class="card-body"><?php if ($qs || !empty($idDetail)): ?><div class="alert alert-info">Pilihan sudah disesuaikan dengan anggota atau buku yang kamu buka. <a href="<?= esc(perpus_nav_url(base_url('admin/sirkulasi/kembali')), 'attr'); ?>" class="btn btn-sm btn-outline-secondary">Lepas Filter / Lihat Semua</a></div><?php endif ?><?php if (perpus_nav_has_shortcuts(['admin/anggota','admin/layanan/reservasi','admin/layanan/denda'])): ?><div class="d-flex flex-wrap gap-2 mb-3 d-print-none"><?php if (perpus_nav_show_shortcut('admin/anggota')): ?><a class="btn btn-sm btn-outline-secondary" href="<?= esc(perpus_nav_url(base_url('admin/anggota')), 'attr'); ?>">Lihat Data Anggota</a><?php endif; ?><?php if (perpus_nav_show_shortcut('admin/layanan/reservasi')): ?><a class="btn btn-sm btn-outline-secondary" href="<?= esc(perpus_nav_url(base_url('admin/layanan/reservasi') . (!empty($idAnggota) ? '?id_anggota='.(int)$idAnggota : '')), 'attr'); ?>">Pesankan Buku (Reservasi)</a><?php endif; ?><?php if (perpus_nav_show_shortcut('admin/layanan/denda')): ?><a class="btn btn-sm btn-outline-secondary" href="<?= esc(perpus_nav_url(base_url('admin/layanan/denda') . (!empty($idAnggota) ? '?id_anggota='.(int)$idAnggota : '')), 'attr'); ?>">Lihat &amp; Bayar Denda</a><?php endif; ?></div><?php endif; ?>
<?php if ($m=session()->getFlashdata('error')): ?><div class="alert alert-danger"><?= esc($m); ?></div><?php endif; ?>
<p class="text-muted mb-3"><strong>Langkah:</strong> 1. Pilih buku yang diterima kembali. 2. Pilih petugas penerima. 3. Periksa kondisi buku. 4. Klik Simpan Pengembalian Buku. Denda keterlambatan dan kerusakan dihitung otomatis.</p><?php if (!$aktif || !$petugas): ?><div class="alert alert-warning"><?php if (!$aktif): ?>Tidak ada pinjaman aktif yang dapat dikembalikan pada pilihan ini. <?php if (perpus_nav_show_shortcut('admin/sirkulasi')): ?><a href="<?= esc(perpus_nav_url(base_url('admin/sirkulasi') . $qs), 'attr'); ?>">Lihat riwayat pinjaman</a><?php else: ?>Lihat riwayat pinjaman (kembali melalui alur sebelumnya)<?php endif; ?>. <?php endif ?><?php if (!$petugas): ?>Belum ada petugas aktif. <?php if (perpus_nav_show_shortcut('admin/master')): ?><a href="<?= esc(perpus_nav_url(base_url('admin/master')), 'attr'); ?>">Tambahkan petugas</a><?php else: ?>Tambahkan petugas (kembali melalui alur sebelumnya)<?php endif; ?>.<?php endif ?></div><?php endif ?><form method="post" action="<?= esc(perpus_nav_url(base_url('admin/sirkulasi/kembali') . ($qs . (!empty($idDetail) ? ($qs ? '&' : '?').'id_detail='.(int)$idDetail : '')), 'form'), 'attr'); ?>"><?= csrf_field(); ?>
<div class="mb-3"><label class="form-label">Buku yang Sedang Dipinjam *</label><select class="form-select" name="id_detail" id="pilih-pinjam" required><option value="">Pilih Pinjaman</option><?php foreach($aktif as $a): ?><option data-kondisi="<?= esc($a['kondisi_saat_dipinjam'], 'attr') ?>" data-harga="<?= esc((string)($a['harga_perolehan'] ?? ''), 'attr') ?>" data-denda-rusak="<?= !empty($a['denda_rusak_lama']) ? '1' : '0' ?>" value="<?= $a['id_detail']; ?>" <?= (int)$a['id_detail'] === (int)($idDetail ?? 0) ? 'selected' : '' ?>><?= esc($a['nama_lengkap'] . ' — ' . $a['judul'] . ' (' . $a['barcode'] . ')' . (isset($a['estimasi_denda']) ? ' — Estimasi Rp' . number_format((float)$a['estimasi_denda']['jumlah'], 2, ',', '.') : ' — Tagihan lama tersedia')); ?></option><?php endforeach; ?></select></div>
<div class="mb-3"><label class="form-label">Petugas Penerima *</label><select class="form-select" name="id_petugas" required><option value="">Pilih Petugas</option><?php foreach($petugas as $p): ?><option value="<?= $p['id_petugas']; ?>"><?= esc($p['nama_petugas']); ?></option><?php endforeach; ?></select></div>
<div class="mb-3"><label class="form-label">Kondisi Saat Dikembalikan *</label><select class="form-select" name="kondisi" id="pilih-kondisi"><option value="baik">Baik</option><option value="rusak_ringan">Rusak Ringan</option><option value="rusak_berat">Rusak Berat</option></select></div>
<div class="alert alert-info" id="info-denda-rusak" role="status" aria-live="polite">Denda kerusakan: rusak ringan 25% harga buku; rusak berat 100%. Hanya jika kondisi memburuk sejak peminjaman.</div>
<div class="mb-3" id="harga-acuan-wrap"><label class="form-label" for="harga-acuan">Harga Acuan Buku (Rp)</label><input type="number" name="harga_acuan" id="harga-acuan" class="form-control" min="0.01" max="9999999999.99" step="0.01" placeholder="Isi jika harga buku belum tercatat"><small class="text-muted">Hanya diperlukan jika buku rusak dan harga perolehan belum tersedia. Gunakan harga yang dapat dibuktikan, bukan perkiraan sembarang.</small></div>
<div class="mb-3" id="bebas-kerusakan-wrap"><label class="form-label" for="alasan-bebas-kerusakan">Alasan Tidak Membebankan Denda (Opsional)</label><input type="text" class="form-control" name="alasan_bebas_kerusakan" id="alasan-bebas-kerusakan" maxlength="200" placeholder="Contoh: keausan wajar setelah diperiksa"><small class="text-muted">Isi hanya bila kerusakan bukan tanggung jawab peminjam. Jika diisi, denda kerusakan dibebaskan dan alasan dicatat; denda keterlambatan tetap berlaku.</small></div>
<p class="text-secondary">Masa toleransi 3 hari kalender setelah jatuh tempo. Tarif saat ini Rp<?= esc(number_format((float)$tarifDenda,2,',','.')) ?> per buku per hari mulai hari ke-4. Estimasi pada pilihan buku dihitung saat halaman dibuka; jumlah final dihitung ulang saat pengembalian dan dicatat otomatis. Tagihan lama tidak ditimpa. Pelunasan melalui Pembayaran Denda.</p>

<button class="btn btn-maroon" type="submit" <?= (!$aktif || !$petugas) ? 'disabled' : '' ?>>Simpan Pengembalian Buku</button></form></div></div></div>
<script>
(function(){
 const pinjam=document.getElementById('pilih-pinjam'), kondisi=document.getElementById('pilih-kondisi'), harga=document.getElementById('harga-acuan'), alasan=document.getElementById('alasan-bebas-kerusakan'), info=document.getElementById('info-denda-rusak');
 const hargaWrap=document.getElementById('harga-acuan-wrap'), alasanWrap=document.getElementById('bebas-kerusakan-wrap');
 const tingkat={baik:0,rusak_ringan:1,rusak_berat:2}, label={baik:'Baik',rusak_ringan:'Rusak ringan',rusak_berat:'Rusak berat'};
 const rupiah=n=>new Intl.NumberFormat('id-ID',{style:'currency',currency:'IDR',minimumFractionDigits:2,maximumFractionDigits:2}).format(n);
 function tampil(){
  const o=pinjam.options[pinjam.selectedIndex], awal=o?.dataset.kondisi, akhir=kondisi.value, memburuk=!!awal && tingkat[akhir]>tingkat[awal], lama=o?.dataset.dendaRusak==='1';
  const aktif=memburuk&&!lama, bebas=aktif&&alasan.value.trim()!=='', hargaDB=Number(o?.dataset.harga||0), butuh=aktif&&!bebas&&hargaDB<=0;
  hargaWrap.hidden=!butuh; harga.disabled=!butuh; harga.required=butuh; alasanWrap.hidden=!aktif; alasan.disabled=!aktif;
  if(!awal){info.textContent='Pilih buku untuk melihat estimasi denda kerusakan.';return;}
  const dasar='Kondisi saat dipinjam: '+label[awal]+'. ';
  if(lama){info.textContent=dasar+'Tagihan kerusakan sebelumnya dipertahankan.';return;}
  if(!memburuk||bebas){info.textContent=dasar+'Tidak ada tambahan denda kerusakan.';return;}
  const nilai=hargaDB>0?hargaDB:Number(harga.value), persen=akhir==='rusak_ringan'?25:100;
  info.textContent=dasar+(nilai>0?'Estimasi denda kerusakan: '+rupiah(Math.max(.01,Math.round(nilai*persen)/100))+' ('+persen+'% harga buku).':'Harga buku belum tercatat. Isi harga acuan untuk menghitung denda otomatis.');
 }
 pinjam.addEventListener('change',()=>{harga.value='';alasan.value='';tampil();}); kondisi.addEventListener('change',tampil); harga.addEventListener('input',tampil); alasan.addEventListener('input',tampil); tampil();
})();
</script>

</div><!-- /.usn-module -->
<?= $this->endSection(); ?>

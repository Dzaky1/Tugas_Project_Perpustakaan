<?= $this->extend('admin/layout'); ?>
<?= $this->section('content'); ?>
<?= $this->include('admin/_module_theme'); ?>
<div class="usn-module">
<?php
        // KALKULASI STATISTIK DARI DATA NYATA (Bukan Fiktif)
        $totalJudul = count($buku ?? []);
        $totalEksemplar = 0;
        $ketersediaan = 0;
        
        if (isset($buku) && is_array($buku)) {
            foreach($buku as $b) {
                $stok = (int)($b['stok'] ?? 0);
                $totalEksemplar += $stok;
                if ((int)($b['stok_tersedia'] ?? 0) > 0) {
                    $ketersediaan++;
                }
            }
        }
    ?>
<div class="container-xl">
                    
                    <!-- Tombol kembali sederhana (tanpa navbar di halaman modul) -->
                    <div class="mb-3 d-print-none">
                        <?= perpus_nav_button('btn btn-outline-maroon rounded-pill px-3'); ?>
                    </div>

                    <!-- Header Halaman -->
<header class="usn-module-hero mb-4">
    <div class="usn-hero-copy"><span class="usn-hero-kicker">KOLEKSI PUSTAKA</span>
        <h1>Data Koleksi Pustaka</h1><p>Kelola inventaris, ketersediaan, dan katalogisasi koleksi universitas.</p></div>
    <div class="usn-hero-mark" aria-hidden="true"><svg viewBox="0 0 24 24" width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"><path d="M3 5c3-1 6-1 9 1 3-2 6-2 9-1v14c-3-1-6-1-9 1-3-2-6-2-9-1zM12 6v14M6 9h3m6 0h3M6 13h3m6 0h3"/></svg></div>
</header>
<?php foreach (['success'=>'success','error'=>'danger'] as $usnKey=>$usnColor): if ($usnMsg=session()->getFlashdata($usnKey)): ?>
    <div class="alert alert-<?= $usnColor; ?>" role="alert"><?= esc($usnMsg); ?></div>
<?php endif; endforeach; ?>

                    <div class="row align-items-center mb-4">
                        
                        <div class="col-auto ms-auto d-print-none">
                            <div class="d-flex gap-3">
                                <a href="<?= esc(perpus_nav_url(base_url('admin/buku/cetak')), 'attr'); ?>" class="btn btn-outline-maroon rounded-pill px-4" title="Cetak Rekap Laporan PDF/Excel">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="22" height="22" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" fill="none"><path d="M14 3v4a1 1 0 0 0 1 1h4" /><path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" /><path d="M12 17v-6" /><path d="M9.5 14.5l2.5 2.5l2.5 -2.5" /></svg>
                                    Cetak Rekap
                                </a>
                                <a href="<?= esc(perpus_nav_url(base_url('admin/buku/tambah')), 'attr'); ?>" class="btn btn-gold rounded-pill text-uppercase tracking-wide px-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" fill="none"><path d="M12 5l0 14" /><path d="M5 12l14 0" /></svg>
                                    Tambah Koleksi Buku
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- RINGKASAN STATISTIK DARI DATA NYATA -->
                    <div class="row row-cards mb-4">
                        <div class="col-md-4">
                            <div class="card glass-card stat-card p-3">
                                <div class="d-flex align-items-center">
                                    <div class="stat-icon-box stat-icon-maroon me-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path d="M3 19a9 9 0 0 1 9 0a9 9 0 0 1 9 0" /><path d="M3 6a9 9 0 0 1 9 0a9 9 0 0 1 9 0" /><line x1="3" y1="6" x2="3" y2="19" /><line x1="12" y1="6" x2="12" y2="19" /><line x1="21" y1="6" x2="21" y2="19" /></svg>
                                    </div>
                                    <div>
                                        <div class="text-muted fw-bold text-uppercase fs-6 tracking-wide mb-1">Total Judul Koleksi</div>
                                        <div class="fs-1 fw-bolder text-dark lh-1"><?= number_format($totalJudul); ?> <span class="fs-5 text-muted fw-normal">Buku</span></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card glass-card stat-card p-3">
                                <div class="d-flex align-items-center">
                                    <div class="stat-icon-box stat-icon-gold me-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path d="M8 7h3l5 5h-4z" /><path d="M16 12l-5 5h-3l5 -5z" /><path d="M4 20h4l10.5 -10.5a2.828 2.828 0 1 0 -4 -4l-10.5 10.5v4" /></svg>
                                    </div>
                                    <div>
                                        <div class="text-muted fw-bold text-uppercase fs-6 tracking-wide mb-1">Total Eksemplar Fisik</div>
                                        <div class="fs-1 fw-bolder text-dark lh-1"><?= number_format($totalEksemplar); ?> <span class="fs-5 text-muted fw-normal">Unit</span></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card glass-card stat-card p-3">
                                <div class="d-flex align-items-center">
                                    <div class="stat-icon-box stat-icon-green me-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path d="M5 12l5 5l10 -10" /></svg>
                                    </div>
                                    <div>
                                        <div class="text-muted fw-bold text-uppercase fs-6 tracking-wide mb-1">Judul Tersedia Dipinjam</div>
                                        <div class="fs-1 fw-bolder text-dark lh-1"><?= number_format($ketersediaan); ?> <span class="fs-5 text-muted fw-normal">Judul</span></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- KOTAK TABEL UTAMA -->
                    <div class="card glass-card">
                        <div class="card-header border-bottom-0 pt-4 pb-2 px-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                            <h3 class="card-title font-serif fw-bold fs-2 text-dark m-0">Katalog Master</h3>
                            
                            <!-- Search Bar Interaktif -->
                            <div class="search-container">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" fill="none"><path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" /><path d="M21 21l-6 -6" /></svg>
                                <input type="text" id="liveSearchInput" class="form-control form-control-lg" placeholder="Ketik judul, pengarang, ISBN...">
                            </div>
                        </div>
                        
                        <div class="table-responsive p-4 pt-2">
                            <table class="table premium-table">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 5%">No</th>
                                        <th style="width: 10%">Sampul</th>
                                        <th style="width: 35%">Detail Lengkap Pustaka</th>
                                        <th style="width: 20%">Kategori & Tahun</th>
                                        <th class="text-center" style="width: 15%">Stok Fisik</th>
                                        <th class="text-center" style="width: 15%">Opsi</th>
                                    </tr>
                                </thead>
                                <tbody id="tableBukuBody">
                                    <?php if(isset($buku) && count($buku) > 0): ?>
                                        <?php $no = 1; foreach($buku as $row): ?>
                                        <tr class="buku-row">
                                            <td class="text-center fw-bolder text-muted fs-4"><?= $no++; ?></td>
                                            
                                            <td>
                                                <?php $sampul = !empty($row['sampul']) ? base_url('uploads/sampul/'.$row['sampul']) : base_url('assets/img/default-cover.jpg'); ?>
                                                <img src="<?= $sampul ?>" alt="Sampul <?= esc($row['judul']); ?>" class="book-cover">
                                            </td>
                                            
                                            <!-- Detail dengan Ikon Mikro -->
                                            <td>
                                                <div class="fw-bolder text-dark fs-3 mb-2 lh-sm search-judul"><?= esc($row['judul']); ?></div>
                                                <div class="text-secondary fw-semibold fs-5 mb-1 search-pengarang d-flex align-items-center">
                                                    <svg class="micro-icon text-maroon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" /><path d="M12 10m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" /><path d="M6.168 18.849a4 4 0 0 1 3.832 -2.849h4a4 4 0 0 1 3.834 2.855" /></svg>
                                                    <?= esc($row['pengarang'] ?? $row['penulis'] ?? '-'); ?>
                                                </div>
                                                <div class="text-muted fs-6 font-monospace d-flex align-items-center search-isbn">
                                                    <svg class="micro-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path d="M3 4m0 1a1 1 0 0 1 1 -1h16a1 1 0 0 1 1 1v14a1 1 0 0 1 -1 1h-16a1 1 0 0 1 -1 -1z" /><path d="M7 8l0 8" /><path d="M11 8l0 8" /><path d="M13 8l0 8" /><path d="M17 8l0 8" /></svg>
                                                    ISBN: <?= esc(!empty($row['isbn']) ? $row['isbn'] : 'Tidak ada'); ?>
                                                </div>
                                            </td>
                                            
                                            <td>
                                                <div class="fw-bold text-dark fs-5 mb-1 d-flex align-items-center search-kategori">
                                                    <svg class="micro-icon text-gold" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path d="M4 6l16 0" /><path d="M4 12l16 0" /><path d="M4 18l12 0" /></svg>
                                                    <?= esc($row['kategori'] ?? '-'); ?>
                                                </div>
                                                <div class="text-muted fs-6 d-flex align-items-center">
                                                    <svg class="micro-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12z" /><path d="M16 3v4" /><path d="M8 3v4" /><path d="M4 11h16" /><path d="M11 15h1" /><path d="M12 15v3" /></svg>
                                                    Terbit: <?= esc($row['tahun_terbit'] ?? '-'); ?>
                                                </div>
                                            </td>
                                            
                                            <td class="text-center">
                                                <div class="fs-2 fw-bolder mb-1 text-dark lh-1"><?= esc($row['stok'] ?? 0); ?> <span class="fs-6 fw-normal text-muted">Eks</span></div>
                                                <?php if(($row['stok_tersedia'] ?? 0) > 0): ?>
                                                    <span class="badge-tersedia mt-1 d-inline-block">TERSEDIA</span>
                                                <?php else: ?>
                                                    <span class="badge-habis mt-1 d-inline-block">STOK HABIS</span>
                                                <?php endif; ?>
                                            </td>
                                            
                                            <td class="text-center">
                                                <div class="d-flex justify-content-center gap-2">
                                                    <a href="<?= esc(perpus_nav_url(base_url('admin/buku/edit/' . $row['id_buku'])), 'attr'); ?>" class="action-btn edit" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit Data Buku">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" fill="none"><path d="M4 20h4l10.5 -10.5a2.828 2.828 0 1 0 -4 -4l-10.5 10.5v4" /><path d="M13.5 6.5l4 4" /></svg>
                                                    </a>
                                                    <button type="button" class="action-btn delete btn-hapus-buku" data-id="<?= $row['id_buku']; ?>" data-judul="<?= esc($row['judul']); ?>" data-bs-toggle="tooltip" data-bs-placement="top" title="Nonaktifkan Buku">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" fill="none"><path d="M4 7l16 0" /><path d="M10 11l0 6" /><path d="M14 11l0 6" /><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" /><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" /></svg>
                                                    </button>
                                                </div>
                                                <div class="d-flex flex-wrap justify-content-center gap-1 mt-2"><a class="btn btn-sm btn-outline-primary" href="<?= esc(perpus_nav_url(base_url('admin/layanan/reservasi') . '?id_buku=' . (int)$row['id_buku']), 'attr'); ?>">Pesankan Buku</a><a class="btn btn-sm btn-outline-secondary" href="<?= esc(perpus_nav_url(base_url('admin/sirkulasi/pinjam') . '?id_buku=' . (int)$row['id_buku']), 'attr'); ?>">Pinjam</a><a class="btn btn-sm btn-outline-secondary" href="<?= esc(perpus_nav_url(base_url('admin/layanan/pemeliharaan') . '?id_buku=' . (int)$row['id_buku']), 'attr'); ?>">Periksa Kondisi Buku</a></div>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr id="emptyRowPlaceholder">
                                            <td colspan="6" class="text-center py-5">
                                                <div class="empty">
                                                    <div class="empty-icon text-muted mb-3">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="64" height="64" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none"><path d="M3 19a9 9 0 0 1 9 0a9 9 0 0 1 9 0" /><path d="M3 6a9 9 0 0 1 9 0a9 9 0 0 1 9 0" /><line x1="3" y1="6" x2="3" y2="19" /><line x1="12" y1="6" x2="12" y2="19" /><line x1="21" y1="6" x2="21" y2="19" /></svg>
                                                    </div>
                                                    <p class="empty-title fs-2 fw-bold text-dark">Tidak ada data pustaka.</p>
                                                    <p class="empty-subtitle text-secondary mb-4 fs-4">Database buku saat ini masih kosong.</p>
                                                    <a href="<?= esc(perpus_nav_url(base_url('admin/buku/tambah')), 'attr'); ?>" class="btn btn-gold rounded-pill px-4 btn-lg">Tambah Koleksi Pertama</a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                            
                            <!-- State jika pencarian tidak ditemukan -->
                            <div id="noSearchMatch" class="text-center py-5 d-none">
                                <div class="empty-icon text-muted mb-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="64" height="64" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none"><path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" /><path d="M21 21l-6 -6" /><path d="M10 10l-4 4" /><path d="M10 14l-4 -4" /></svg>
                                </div>
                                <p class="empty-title fs-3 fw-bold text-dark">Pencarian Tidak Ditemukan</p>
                                <p class="empty-subtitle text-secondary">Coba gunakan kata kunci lain (Judul, Pengarang, atau ISBN).</p>
                            </div>

                        </div>

                        <!-- Pagination Support jika dikirim dari Controller -->
                        <?php if(isset($pager)): ?>
                            <div class="card-footer border-top-0 pt-0 pb-4 d-flex justify-content-center bg-transparent">
                                <?= $pager->links('default', 'tabler_pagination'); ?>
                            </div>
                        <?php endif; ?>
                    </div>
</div><!-- /.container-xl -->
<script>
document.addEventListener("DOMContentLoaded", function () {
if (window.bootstrap && bootstrap.Tooltip) document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => bootstrap.Tooltip.getOrCreateInstance ? bootstrap.Tooltip.getOrCreateInstance(el) : new bootstrap.Tooltip(el));
function goBuku(url) { if (typeof window.fxLeave === 'function') window.fxLeave(url, window.innerWidth/2, window.innerHeight/2, 'Memproses status buku…'); else window.location.href = url; }
function escapeToast(s) { const el = document.createElement('span'); el.textContent = s; return el.innerHTML; }
        // 5. Fitur Live Search Filter (JavaScript Murni)
        const liveSearchInput = document.getElementById('liveSearchInput');
        if (liveSearchInput) {
            liveSearchInput.addEventListener('keyup', function() {
                let filter = this.value.toLowerCase();
                let rows = document.querySelectorAll('.buku-row');
                let matchCount = 0;
                let noMatchDiv = document.getElementById('noSearchMatch');
                
                rows.forEach(function(row) {
                    let judul = row.querySelector('.search-judul') ? row.querySelector('.search-judul').textContent.toLowerCase() : '';
                    let pengarang = row.querySelector('.search-pengarang') ? row.querySelector('.search-pengarang').textContent.toLowerCase() : '';
                    let isbn = row.querySelector('.search-isbn') ? row.querySelector('.search-isbn').textContent.toLowerCase() : '';
                    let kategori = row.querySelector('.search-kategori') ? row.querySelector('.search-kategori').textContent.toLowerCase() : '';
                    
                    if (judul.includes(filter) || pengarang.includes(filter) || isbn.includes(filter) || kategori.includes(filter)) {
                        row.style.display = '';
                        matchCount++;
                    } else {
                        row.style.display = 'none';
                    }
                });

                if (rows.length > 0 && noMatchDiv) {
                    if (matchCount === 0) {
                        noMatchDiv.classList.remove('d-none');
                    } else {
                        noMatchDiv.classList.add('d-none');
                    }
                }
            });
        }

        // 7. SweetAlert2: Hapus Buku Interaktif
        const deleteButtons = document.querySelectorAll('.btn-hapus-buku');
        deleteButtons.forEach(button => {
            button.addEventListener('click', function() {
                const idBuku = this.getAttribute('data-id');
                const judulBuku = this.getAttribute('data-judul');
                
                if (!window.Swal) {
                    if (window.confirm('Nonaktifkan buku: ' + judulBuku + '? Riwayat pinjaman tetap disimpan.')) {
                        goBuku(<?= json_encode(perpus_nav_url(base_url('admin/buku/hapus/9999999999')), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>.replace(/\/9999999999(?=\?|$)/, "/" + encodeURIComponent(idBuku)));
                    }
                    return;
                }
                const judulAman = judulBuku.replace(/[&<>"']/g, function (c) {
                    return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[c];
                });
                Swal.fire({
                    title: 'Konfirmasi Penghapusan',
                    html: `Tindakan ini akan menonaktifkan buku <br><strong class="fs-3 text-maroon">${judulAman}</strong><br> dari katalog. Riwayat tetap disimpan.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#e11d48',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Ya, Hapus Buku',
                    cancelButtonText: 'Batal',
                    reverseButtons: true,
                    backdrop: `rgba(15,23,42,0.85)`
                }).then((result) => {
                    if (result.isConfirmed) {
                        goBuku(<?= json_encode(perpus_nav_url(base_url('admin/buku/hapus/9999999999')), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>.replace(/\/9999999999(?=\?|$)/, "/" + encodeURIComponent(idBuku)));
                    }
                });
            });
        });


});
</script>

</div><!-- /.usn-module -->
<?= $this->endSection(); ?>

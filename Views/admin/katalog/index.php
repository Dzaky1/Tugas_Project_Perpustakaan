<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"/>
    <title><?= esc($title ?? 'Manajemen Katalog'); ?> - <?= esc($universitas ?? 'USN Papua'); ?></title>

    <link href="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta19/dist/css/tabler.min.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.3/dist/sweetalert2.min.css" rel="stylesheet">

    <style>
        :root {
            --usn-maroon: #8B0000; 
            --usn-gold: #FFD700;
            --bg-color: #f1f5f9;
        }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--bg-color); }
        .font-serif { font-family: 'Playfair Display', serif; }

        /* Glassmorphism Card */
        .glass-card { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(20px); border: 1px solid rgba(0, 0, 0, 0.05); border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.05); overflow: hidden; }
        
        /* Custom Tabs */
        .nav-tabs .nav-link { border: none; color: #64748b; font-weight: 600; font-size: 1.1rem; padding: 1rem 1.5rem; transition: all 0.3s; border-bottom: 3px solid transparent; }
        .nav-tabs .nav-link:hover { color: var(--usn-maroon); background: rgba(139,0,0,0.02); }
        .nav-tabs .nav-link.active { color: var(--usn-maroon); background: transparent; border-bottom: 3px solid var(--usn-maroon); font-weight: 700; }
        
        .table th { background-color: rgba(139,0,0,0.03) !important; color: #334155; font-weight: 800; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 1px; }
        .btn-gold { background: linear-gradient(135deg, #FFDF00, #D4AF37); color: #0f172a; font-weight: 800; border: none; box-shadow: 0 5px 15px rgba(255,215,0,0.3); transition: all 0.3s; }
        .btn-gold:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(255,215,0,0.5); }
    </style>
</head>
<body class="antialiased py-5">

    <div class="container-xl">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <a href="<?= base_url('admin/dashboard'); ?>" class="btn btn-sm btn-outline-secondary rounded-pill mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path d="M9 14l-4 -4l4 -4" /><path d="M5 10h11a4 4 0 1 1 0 8h-1" /></svg> Kembali
                </a>
                <h2 class="font-serif fw-bold text-dark m-0" style="font-size: 2.5rem;">Manajemen Katalog</h2>
                <div class="text-secondary fs-4 mt-1">Kelola data referensi Kategori, Rak, Penerbit, dan Penulis.</div>
            </div>
        </div>

        <div class="card glass-card">
            <div class="card-header p-0 border-bottom">
                <ul class="nav nav-tabs w-100" data-bs-toggle="tabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a href="#tabs-kategori" class="nav-link active" data-bs-toggle="tab" aria-selected="true" role="tab">Kategori Buku</a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a href="#tabs-rak" class="nav-link" data-bs-toggle="tab" aria-selected="false" tabindex="-1" role="tab">Rak Lokasi</a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a href="#tabs-penerbit" class="nav-link" data-bs-toggle="tab" aria-selected="false" tabindex="-1" role="tab">Daftar Penerbit</a>
                    </li>
                </ul>
            </div>

            <div class="card-body p-0">
                <div class="tab-content">
                    
                    <!-- TAB 1: KATEGORI -->
                    <div class="tab-pane active show" id="tabs-kategori" role="tabpanel">
                        <div class="p-4 border-bottom d-flex justify-content-between align-items-center bg-light">
                            <h3 class="m-0 fw-bold">Data Kategori</h3>
                            <button class="btn btn-gold rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#modal-kategori">
                                + Tambah Kategori
                            </button>
                        </div>
                        <div class="table-responsive p-4">
                            <table class="table table-vcenter table-hover card-table">
                                <thead>
                                    <tr>
                                        <th style="width: 5%;">No</th>
                                        <th>Nama Kategori</th>
                                        <th>Deskripsi</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center" style="width: 15%;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i=1; foreach($kategori as $k): ?>
                                    <tr>
                                        <td><?= $i++; ?></td>
                                        <td class="fw-bold fs-4"><?= esc($k['nama_kategori']); ?></td>
                                        <td class="text-secondary"><?= esc($k['deskripsi'] ?? '-'); ?></td>
                                        <td class="text-center">
                                            <?php if($k['status'] == 'aktif'): ?>
                                                <span class="badge bg-success text-white">Aktif</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger text-white">Nonaktif</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <a href="<?= base_url('admin/katalog/edit-kategori/' . $k['id_kategori_buku']); ?>" class="text-primary text-decoration-none me-2 fw-bold">Edit</a>
                                            <a href="<?= base_url('admin/katalog/hapus-kategori/' . $k['id_kategori_buku']); ?>" class="text-danger text-decoration-none fw-bold" onclick="return confirm('Apakah Anda yakin ingin menghapus kategori ini?');">Hapus</a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- TAB 2: RAK BUKU -->
                    <div class="tab-pane" id="tabs-rak" role="tabpanel">
                        <div class="p-4 border-bottom d-flex justify-content-between align-items-center bg-light">
                            <h3 class="m-0 fw-bold">Data Rak Lokasi Fisik</h3>
                            <button class="btn btn-gold rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#modal-rak">
                                + Tambah Rak
                            </button>
                        </div>
                        <div class="table-responsive p-4">
                            <table class="table table-vcenter table-hover card-table">
                                <thead>
                                    <tr>
                                        <th style="width: 5%;">No</th>
                                        <th>Kode Rak</th>
                                        <th>Nama Rak</th>
                                        <th>Lokasi Lantai/Ruang</th>
                                        <th class="text-center" style="width: 15%;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i=1; foreach($rak as $r): ?>
                                    <tr>
                                        <td><?= $i++; ?></td>
                                        <td><span class="badge bg-dark text-white fs-5"><?= esc($r['kode_rak']); ?></span></td>
                                        <td class="fw-bold"><?= esc($r['nama_rak'] ?? '-'); ?></td>
                                        <td class="text-secondary"><?= esc($r['lokasi'] ?? '-'); ?></td>
                                        <td class="text-center">
                                            <a href="<?= base_url('admin/katalog/edit-rak/' . $r['id_rak']); ?>" class="text-primary text-decoration-none me-2 fw-bold">Edit</a>
                                            <a href="<?= base_url('admin/katalog/hapus-rak/' . $r['id_rak']); ?>" class="text-danger text-decoration-none fw-bold" onclick="return confirm('Apakah Anda yakin ingin menghapus rak ini?');">Hapus</a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- TAB 3: PENERBIT -->
                    <div class="tab-pane" id="tabs-penerbit" role="tabpanel">
                        <div class="p-4 border-bottom bg-light">
                            <h3 class="m-0 fw-bold">Daftar Penerbit Buku Terdaftar</h3>
                            <p class="text-muted m-0 fs-5 mt-1">Penerbit otomatis bertambah saat Anda mengetik nama penerbit baru di halaman Data Master Buku.</p>
                        </div>
                        <div class="table-responsive p-4">
                            <table class="table table-vcenter table-hover card-table">
                                <thead>
                                    <tr>
                                        <th style="width: 5%;">No</th>
                                        <th>Nama Penerbit</th>
                                        <th>Kota Asal</th>
                                        <th class="text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i=1; foreach($penerbit as $p): ?>
                                    <tr>
                                        <td><?= $i++; ?></td>
                                        <td class="fw-bold fs-4"><?= esc($p['nama_penerbit']); ?></td>
                                        <td class="text-secondary"><?= esc($p['kota'] ?? '-'); ?></td>
                                        <td class="text-center"><span class="badge bg-success text-white">Aktif</span></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- MODAL TAMBAH KATEGORI -->
    <div class="modal modal-blur fade" id="modal-kategori" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content" style="border-radius: 16px;">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold fs-3">Tambah Kategori Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="<?= base_url('admin/katalog/simpan-kategori'); ?>" method="post">
                    <?= csrf_field(); ?>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label required fw-bold">Nama Kategori</label>
                            <input type="text" class="form-control" name="nama_kategori" placeholder="Contoh: Sains & Teknologi" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Deskripsi Tambahan</label>
                            <textarea class="form-control" name="deskripsi" rows="3" placeholder="Opsional..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-link link-secondary me-auto" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-gold text-dark fw-bold px-4 rounded-pill">Simpan Kategori</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL TAMBAH RAK -->
    <div class="modal modal-blur fade" id="modal-rak" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content" style="border-radius: 16px;">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold fs-3">Tambah Rak Buku</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="<?= base_url('admin/katalog/simpan-rak'); ?>" method="post">
                    <?= csrf_field(); ?>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label required fw-bold">Kode Rak</label>
                            <input type="text" class="form-control" name="kode_rak" placeholder="Contoh: RAK-01-A" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Rak (Label)</label>
                            <input type="text" class="form-control" name="nama_rak" placeholder="Contoh: Rak Fiksi Umum">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Lokasi/Lantai</label>
                            <input type="text" class="form-control" name="lokasi" placeholder="Contoh: Lantai 2 Sayap Kiri">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-link link-secondary me-auto" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-gold text-dark fw-bold px-4 rounded-pill">Simpan Rak</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Scripts Framework & Plugins -->
    <script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta19/dist/js/tabler.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.3/dist/sweetalert2.all.min.js"></script>
    <script>
        <?php if(session()->getFlashdata('success')): ?>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '<?= session()->getFlashdata('success'); ?>',
                confirmButtonColor: '#8B0000',
                timer: 2000
            });
        <?php endif; ?>
    </script>
</body>
</html>

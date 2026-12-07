<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"/>
    <title><?= esc($title ?? 'Edit Buku'); ?> - <?= esc($universitas ?? 'USN Papua'); ?></title>
    
    <!-- Tabler CSS -->
    <link href="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta19/dist/css/tabler.min.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f1f5f9; }
        .glass-card { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(20px); border: 1px solid rgba(0, 0, 0, 0.05); border-radius: 16px; box-shadow: 0 20px 40px rgba(0,0,0,0.05); }
        .btn-maroon { background-color: #8B0000; color: white; transition: all 0.3s; }
        .btn-maroon:hover { background-color: #4A0000; color: white; transform: translateY(-2px); }
        .form-control:focus, .form-select:focus { border-color: #FFD700; box-shadow: 0 0 10px rgba(255, 215, 0, 0.2); }
        .cover-preview { max-width: 150px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); margin-top: 10px; }
    </style>
</head>
<body class="antialiased py-5">
    <div class="container-xl max-w-lg">
        <div class="mb-4">
            <a href="<?= base_url('admin/buku'); ?>" class="btn btn-outline-secondary rounded-pill">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path d="M9 14l-4 -4l4 -4" /><path d="M5 10h11a4 4 0 1 1 0 8h-1" /></svg>
                Kembali ke Katalog
            </a>
        </div>

        <div class="card glass-card">
            <div class="card-header bg-transparent border-bottom pt-4 pb-3 px-4">
                <h3 class="card-title fw-bold fs-2 text-dark m-0">Form Edit Data Buku</h3>
            </div>
            
            <div class="card-body p-4">
                <form action="<?= base_url('admin/buku/update/' . $buku['id_buku']); ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field(); ?>
                    
                    <div class="row g-3">
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-bold">Judul Buku <span class="text-danger">*</span></label>
                            <input type="text" class="form-control <?= (isset($validation) && $validation->hasError('judul')) ? 'is-invalid' : ''; ?>" name="judul" value="<?= old('judul') ?? $buku['judul']; ?>" placeholder="Masukkan judul lengkap" required>
                            <div class="invalid-feedback"><?= isset($validation) ? $validation->getError('judul') : ''; ?></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Penulis / Pengarang <span class="text-danger">*</span></label>
                            <input type="text" class="form-control <?= (isset($validation) && $validation->hasError('penulis')) ? 'is-invalid' : ''; ?>" name="penulis" value="<?= old('penulis') ?? ($buku['pengarang'] ?? $buku['penulis'] ?? ''); ?>" placeholder="Nama penulis" required>
                            <div class="invalid-feedback"><?= isset($validation) ? $validation->getError('penulis') : ''; ?></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Penerbit</label>
                            <select class="form-select" name="id_penerbit" id="id_penerbit">
                                <option value="">-- Pilih Penerbit --</option>
                                <?php foreach($daftar_penerbit as $p) : ?>
                                    <option value="<?= esc($p['id_penerbit']); ?>" <?= (old('id_penerbit') ?? $buku['id_penerbit']) == $p['id_penerbit'] ? 'selected' : ''; ?>>
                                        <?= esc($p['nama_penerbit']); ?>
                                    </option>
                                <?php endforeach; ?>
                                <option value="__baru__" <?= old('id_penerbit') === '__baru__' ? 'selected' : ''; ?>>+ Tambah Penerbit Baru</option>
                            </select>
                            <div class="mt-2" id="penerbit-baru-wrapper" hidden>
                                <input type="text" class="form-control" id="nama_penerbit_baru"
                                       name="nama_penerbit_baru" maxlength="150"
                                       value="<?= esc(old('nama_penerbit_baru') ?? ''); ?>"
                                       placeholder="Ketik nama penerbit baru">
                            </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Nomor ISBN</label>
                            <input type="text" class="form-control" name="isbn" value="<?= old('isbn') ?? $buku['isbn']; ?>" placeholder="Contoh: 978-602-...">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Kategori / Genre</label>
                            <select class="form-select" name="id_kategori">
                                <option value="">-- Pilih Kategori --</option>
                                <?php foreach($kategori_buku as $k) : ?>
                                    <option value="<?= ($k['id_kategori_buku'] ?? $k['id_kategori'] ?? ''); ?>" <?= (old('id_kategori') ?? ($buku['id_kategori_buku'] ?? $buku['id_kategori'] ?? '')) == ($k['id_kategori_buku'] ?? $k['id_kategori'] ?? '') ? 'selected' : ''; ?>>
                                        <?= $k['nama_kategori']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Rak Buku</label>
                            <select class="form-select" name="id_rak">
                                <option value="">-- Pilih Rak --</option>
                                <?php foreach ($rak_buku as $r) : ?>
                                    <?php
                                        $kodeRak = trim((string) ($r['kode_rak'] ?? ''));
                                        $namaRak = trim((string) ($r['nama_rak'] ?? ''));
                                        $labelRak = $namaRak !== '' ? $kodeRak . ' - ' . $namaRak : $kodeRak;
                                        $rakAktif = ($r['status'] ?? 'aktif') === 'aktif';
                                    ?>
                                    <option value="<?= esc($r['id_rak']); ?>" <?= (old('id_rak') ?? $buku['id_rak']) == $r['id_rak'] ? 'selected' : ''; ?> <?= $rakAktif ? '' : 'disabled'; ?>>
                                        <?= esc($labelRak . ($rakAktif ? '' : ' (Nonaktif)')); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Tahun Terbit</label>
                            <input type="number" class="form-control" name="tahun_terbit" value="<?= old('tahun_terbit') ?? $buku['tahun_terbit']; ?>" placeholder="YYYY">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Stok Fisik <span class="text-danger">*</span></label>
                            <input type="number" class="form-control <?= (isset($validation) && $validation->hasError('stok')) ? 'is-invalid' : ''; ?>" name="stok" value="<?= old('stok') ?? $buku['stok']; ?>" min="0" required>
                            <div class="invalid-feedback"><?= isset($validation) ? $validation->getError('stok') : ''; ?></div>
                        </div>

                        <div class="col-md-12 mb-4">
                            <label class="form-label fw-bold">Ganti Sampul Buku (Opsional)</label>
                            <input type="file" class="form-control <?= (isset($validation) && $validation->hasError('sampul')) ? 'is-invalid' : ''; ?>" name="sampul" id="sampul" accept="image/png, image/jpeg, image/jpg" onchange="previewImg()">
                            <div class="invalid-feedback"><?= isset($validation) ? $validation->getError('sampul') : ''; ?></div>
                            <div class="mt-3">
                                <label class="text-muted d-block mb-1 fs-6">Sampul Saat Ini:</label>
                                <?php $linkSampul = !empty($buku['sampul']) ? base_url('uploads/sampul/' . $buku['sampul']) : base_url('assets/img/default-cover.jpg'); ?>
                                <img src="<?= $linkSampul; ?>" alt="Preview" class="cover-preview" id="imgPreview">
                            </div>
                        </div>
                    </div>

                    <div class="form-footer mt-2 d-flex justify-content-end gap-2">
                        <a href="<?= base_url('admin/buku'); ?>" class="btn btn-light rounded-pill px-4 fw-bold">Batal</a>
                        <button type="submit" class="btn btn-maroon rounded-pill px-5 fw-bold">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Logika tambahan penerbit; tidak mengubah CSS maupun tata letak utama -->
    <script>
        (function () {
            const pilihan = document.getElementById('id_penerbit');
            const pembungkus = document.getElementById('penerbit-baru-wrapper');
            const masukan = document.getElementById('nama_penerbit_baru');
            if (!pilihan || !pembungkus || !masukan) return;
            function tampilkanInputBaru() {
                const tambahBaru = pilihan.value === '__baru__';
                pembungkus.hidden = !tambahBaru;
                masukan.required = tambahBaru;
            }
            pilihan.addEventListener('change', tampilkanInputBaru);
            tampilkanInputBaru();
        })();
    </script>

    <!-- Script Preview Gambar -->
    <script>
        function previewImg() {
            const sampul = document.querySelector('#sampul');
            const imgPreview = document.querySelector('#imgPreview');
            
            if(sampul.files.length > 0) {
                const fileSampul = new FileReader();
                fileSampul.readAsDataURL(sampul.files[0]);
                
                fileSampul.onload = function(e) {
                    imgPreview.src = e.target.result;
                }
            }
        }
    </script>

    <!-- Pesan hasil simpan; tidak mengubah HTML/CSS form asli. -->
    <?php
    $validasiGagal = session()->getFlashdata('form_errors');
    $pesanGagal = session()->getFlashdata('error');
    $notifikasi = [];
    if (is_array($validasiGagal)) {
        foreach ($validasiGagal as $namaKolom => $isiPesan) {
            if (is_scalar($isiPesan) && trim((string) $isiPesan) !== '') {
                $notifikasi[] = (string) $isiPesan;
            }
        }
    }
    if (is_scalar($pesanGagal) && trim((string) $pesanGagal) !== '') {
        $notifikasi[] = (string) $pesanGagal;
    }
    $notifikasi = array_values(array_unique($notifikasi));
    ?>
    <?php if ($notifikasi !== []): ?>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
        <script>
        window.addEventListener('DOMContentLoaded', function () {
            const pesan = <?= json_encode($notifikasi, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
            if (window.Swal) {
                Swal.fire({
                    icon: 'error',
                    title: 'Buku belum tersimpan',
                    text: pesan.join('\n'),
                    confirmButtonText: 'Perbaiki Data',
                    confirmButtonColor: '#8B0000'
                });
            } else {
                alert('Buku belum tersimpan:\n' + pesan.join('\n'));
            }
        });
        </script>
    <?php endif; ?>
</body>
</html>

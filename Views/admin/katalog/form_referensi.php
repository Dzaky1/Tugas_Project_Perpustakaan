<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= esc($title) ?> - USN Papua</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta19/dist/css/tabler.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f1f5f9; }
        .glass-card { background: rgba(255,255,255,.95); border-radius: 16px; border: 1px solid rgba(0,0,0,.05); box-shadow: 0 20px 40px rgba(0,0,0,.05); }
        .btn-maroon { background: #8B0000; color: #fff; }
        .btn-maroon:hover { background: #4A0000; color: #fff; }
    </style>
</head>
<body class="antialiased py-5">
<div class="container-xl" style="max-width: 760px">
    <a class="btn btn-outline-secondary rounded-pill mb-4" href="<?= base_url('admin/katalog') ?>">Kembali ke Katalog</a>
    <div class="card glass-card">
        <div class="card-header bg-transparent pt-4 px-4"><h2 class="fw-bold m-0"><?= esc($title) ?></h2></div>
        <div class="card-body p-4">
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger" role="alert"><?= esc(session()->getFlashdata('error')) ?></div>
            <?php endif; ?>
            <form action="<?= esc($action, 'attr') ?>" method="post">
                <?= csrf_field() ?>
                <?php if ($jenis === 'kategori'): ?>
                    <div class="mb-3"><label class="form-label required">Nama Kategori</label>
                        <input name="nama_kategori" class="form-control" required maxlength="100" value="<?= esc(old('nama_kategori', $data['nama_kategori'])) ?>"></div>
                    <div class="mb-3"><label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3"><?= esc(old('deskripsi', $data['deskripsi'] ?? '')) ?></textarea></div>
                <?php elseif ($jenis === 'rak'): ?>
                    <div class="mb-3"><label class="form-label required">Kode Rak</label>
                        <input name="kode_rak" class="form-control" required maxlength="30" value="<?= esc(old('kode_rak', $data['kode_rak'])) ?>"></div>
                    <div class="mb-3"><label class="form-label">Nama Rak</label>
                        <input name="nama_rak" class="form-control" maxlength="100" value="<?= esc(old('nama_rak', $data['nama_rak'] ?? '')) ?>"></div>
                    <div class="mb-3"><label class="form-label">Lokasi</label>
                        <input name="lokasi" class="form-control" maxlength="150" value="<?= esc(old('lokasi', $data['lokasi'] ?? '')) ?>"></div>
                <?php elseif ($jenis === 'penerbit'): ?>
                    <div class="mb-3"><label class="form-label required">Nama Penerbit</label>
                        <input name="nama_penerbit" class="form-control" required maxlength="150" value="<?= esc(old('nama_penerbit', $data['nama_penerbit'])) ?>"></div>
                    <div class="mb-3"><label class="form-label">Kota</label>
                        <input name="kota" class="form-control" maxlength="100" value="<?= esc(old('kota', $data['kota'] ?? '')) ?>"></div>
                <?php endif; ?>
                <?php if ($jenis !== 'penerbit'): ?>
                    <div class="mb-3"><label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="aktif" <?= old('status', $data['status']) === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                            <option value="nonaktif" <?= old('status', $data['status']) === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                        </select></div>
                <?php endif; ?>
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="<?= base_url('admin/katalog') ?>" class="btn btn-light rounded-pill px-4">Batal</a>
                    <button type="submit" class="btn btn-maroon rounded-pill px-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>

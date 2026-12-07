<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= esc($title) ?> - USN Papua</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta19/dist/css/tabler.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f1f5f9; }
        .glass-card { background: rgba(255,255,255,.95); border-radius: 16px; border: 1px solid rgba(0,0,0,.05); box-shadow: 0 20px 40px rgba(0,0,0,.05); }
    </style>
</head>
<body class="antialiased py-5">
<div class="container-xl" style="max-width: 640px">
    <div class="card glass-card"><div class="card-body p-4">
        <h2 class="fw-bold"><?= esc($title) ?></h2>
        <p>Apakah Anda yakin ingin menghapus <strong><?= esc($nama) ?></strong>?</p>
        <p class="text-secondary"><?= esc($keterangan) ?></p>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>
        <form method="post" action="<?= esc($action, 'attr') ?>" class="d-flex gap-2 justify-content-end">
            <?= csrf_field() ?>
            <a class="btn btn-outline-secondary rounded-pill" href="<?= esc($back, 'attr') ?>">Batal</a>
            <button type="submit" class="btn btn-danger rounded-pill">Ya, Hapus</button>
        </form>
    </div></div>
</div>
</body>
</html>

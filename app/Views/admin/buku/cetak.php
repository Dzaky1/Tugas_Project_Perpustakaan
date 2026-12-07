<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Rekap Buku'); ?></title>
    <style>
        body { font-family: "Times New Roman", Times, serif; color: #000; padding: 20px; font-size: 12pt; }
        .header { text-align: center; border-bottom: 3px solid #000; padding-bottom: 15px; margin-bottom: 25px; }
        .header h1 { margin: 0; font-size: 20pt; text-transform: uppercase; }
        .header h2 { margin: 5px 0 0 0; font-size: 16pt; font-weight: normal; }
        .header p { margin: 5px 0 0 0; font-size: 11pt; }
        .title { text-align: center; font-weight: bold; font-size: 14pt; margin-bottom: 20px; text-decoration: underline; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th, td { border: 1px solid #000; padding: 8px 10px; text-align: left; }
        th { background-color: #f0f0f0; text-align: center; font-weight: bold; }
        .text-center { text-align: center; }
        .footer { width: 100%; margin-top: 50px; }
        .signature-box { float: right; width: 300px; text-align: center; }
        .signature-space { height: 100px; }
        
        @media print {
            @page { margin: 2cm; size: A4 landscape; }
            body { background: #fff; padding: 0; }
            .btn-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">
    <?= perpus_nav_button('btn-print'); ?>

    <div class="header">
        <h1>UNIVERSITAS SEPULUH NOPEMBER PAPUA</h1>
        <h2>SISTEM INFORMASI PERPUSTAKAAN</h2>
        <p>Jln. Raya Kampus, Jayapura, Papua - Indonesia</p>
    </div>

    <div class="title">REKAPITULASI DATA MASTER BUKU</div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 30%;">Judul Koleksi Pustaka</th>
                <th style="width: 20%;">Pengarang / Penulis</th>
                <th style="width: 15%;">ISBN</th>
                <th style="width: 15%;">Kategori</th>
                <th style="width: 8%;">Tahun</th>
                <th style="width: 7%;">Stok</th>
            </tr>
        </thead>
        <tbody>
            <?php if(isset($buku) && count($buku) > 0): ?>
                <?php $no = 1; $totalStok = 0; foreach($buku as $row): ?>
                <tr>
                    <td class="text-center"><?= $no++; ?></td>
                    <td><?= esc($row['judul']); ?></td>
                    <td><?= esc($row['pengarang'] ?? '-'); ?></td>
                    <td class="text-center"><?= esc($row['isbn'] ?? '-'); ?></td>
                    <td class="text-center"><?= esc($row['kategori'] ?? '-'); ?></td>
                    <td class="text-center"><?= esc($row['tahun_terbit'] ?? '-'); ?></td>
                    <td class="text-center"><?= esc($row['stok']); ?></td>
                </tr>
                <?php $totalStok += $row['stok']; endforeach; ?>
                <tr>
                    <th colspan="6" style="text-align: right;">TOTAL EKSEMPLAR KESELURUHAN:</th>
                    <th class="text-center"><?= $totalStok; ?></th>
                </tr>
            <?php else: ?>
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data buku di dalam sistem.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="footer">
        <div class="signature-box">
            <p>Jayapura, <?= date('d F Y'); ?><br>Kepala Perpustakaan,</p>
            <div class="signature-space"></div>
            <p style="font-weight: bold; text-decoration: underline;">Administrator Pustaka</p>
            <p>NIP. .....................................</p>
        </div>
    </div>

</body>
</html>

<?php
session_start();
if (!isset($_SESSION['nama'])) { header("Location: login.php"); exit; }

require_once 'classes/Produk.php';
$obj  = new Produk();
$data = $obj->getAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Daftar Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body class="p-4">

    <div class="no-print mb-3">
        <button onclick="window.print()" class="btn btn-dark btn-sm">
            <i class="bi bi-printer"></i> Print
        </button>
        <a href="data_produk.php" class="btn btn-secondary btn-sm">&larr; Kembali</a>
    </div>

    <div class="text-center mb-3">
        <h5 class="fw-bold">DAFTAR PRODUK</h5>
        <small>Dicetak pada: <?= date('d-m-Y H:i') ?> | Oleh: <?= $_SESSION['nama'] ?></small>
    </div>

    <table class="table table-bordered" style="font-size:13px;">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>ID Produk</th>
                <th>Nama Produk</th>
                <th>Jenis</th>
                <th>Harga</th>
                <th>Stok</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($data)): ?>
                <tr><td colspan="6" class="text-center">Belum ada data produk.</td></tr>
            <?php else: ?>
                <?php $no=1; foreach ($data as $r): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $r['id_produk'] ?></td>
                    <td><?= $r['nama_produk'] ?></td>
                    <td><?= $r['jenis'] ?></td>
                    <td>Rp <?= number_format($r['price'], 0, ',', '.') ?></td>
                    <td><?= $r['stock'] ?></td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>

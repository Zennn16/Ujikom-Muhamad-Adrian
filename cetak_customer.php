<?php
/**
 * cetak_customer.php
 * Halaman cetak daftar customer (print-friendly)
 * Tidak pakai sidebar/header dashboard
 */
session_start();
if (!isset($_SESSION['nama'])) { header("Location: login.php"); exit; }

require_once 'classes/Customer.php';
$obj  = new Customer();
$data = $obj->getAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Daftar Customer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body class="p-4">

    <div class="no-print mb-3">
        <button onclick="window.print()" class="btn btn-dark btn-sm">Print</button>
        <a href="data_customer.php" class="btn btn-secondary btn-sm">&larr; Kembali</a>
    </div>

    <div class="text-center mb-3">
        <h5 class="fw-bold">DAFTAR CUSTOMER</h5>
        <small>Dicetak pada: <?= date('d-m-Y H:i') ?> | Oleh: <?= $_SESSION['nama'] ?></small>
    </div>

    <table class="table table-bordered" style="font-size:13px;">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>ID Customer</th>
                <th>Nama Customer</th>
                <th>Perusahaan</th>
                <th>Alamat</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($data as $r): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $r['id_customer'] ?></td>
                <td><?= $r['nama_customer'] ?></td>
                <td><?= $r['perusahaan_cust'] ?></td>
                <td><?= $r['alamat'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>

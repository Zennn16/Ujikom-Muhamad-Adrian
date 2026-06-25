<?php
/**
 * sidebar.php
 * Navigasi menu kiri
 */
$file = basename($_SERVER['PHP_SELF']);
?>

<div class="col-md-2 bg-dark min-vh-100 pt-3 px-0">
    <ul class="nav flex-column">
        <li class="nav-item">
            <a href="dashboard.php" class="nav-link <?= $file == 'dashboard.php' ? 'text-white fw-bold' : 'text-white-50' ?>">Dashboard</a>
        </li>

        <li class="nav-item">
            <a href="data_perusahaan.php" class="nav-link <?= $file == 'data_perusahaan.php' ? 'text-white fw-bold' : 'text-white-50' ?>">Perusahaan</a>
        </li>
        <li class="nav-item">
            <a href="data_produk.php" class="nav-link <?= $file == 'data_produk.php' ? 'text-white fw-bold' : 'text-white-50' ?>">Produk</a>
        </li>
        <li class="nav-item">
            <a href="data_customer.php" class="nav-link <?= $file == 'data_customer.php' ? 'text-white fw-bold' : 'text-white-50' ?>">Customer</a>
        </li>

        <li class="nav-item">
            <a href="data_penjualan.php" class="nav-link <?= $file == 'data_penjualan.php' ? 'text-white fw-bold' : 'text-white-50' ?>">Penjualan</a>
        </li>
    </ul>
</div>

<div class="col-md-10 p-4">

<?php
session_start();
if (!isset($_SESSION['nama'])) { header("Location: login.php"); exit; }

require_once 'config/database.php';
$db   = new Database();
$conn = $db->koneksi;

// Hitung jumlah data untuk kartu ringkasan
$jmlPerusahaan = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM perusahaan"));
$jmlCustomer   = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM customer"));
$jmlFaktur     = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM faktur"));
$jmlProduk     = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM produk"));

$title = "Dashboard";
require_once 'includes/header.php';
require_once 'includes/sidebar.php';
?>

<h5 class="fw-bold mb-1">Dashboard</h5>
<p class="text-muted mb-4">Selamat datang, <strong><?= $_SESSION['nama'] ?></strong>!</p>

<!-- Kartu Ringkasan Data -->
<div class="row g-3">

    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <h6 class="text-muted">Data Perusahaan</h6>
                <h2 class="fw-bold mb-0"><?= $jmlPerusahaan ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <h6 class="text-muted">Data Customer</h6>
                <h2 class="fw-bold mb-0"><?= $jmlCustomer ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <h6 class="text-muted">Data Produk</h6>
                <h2 class="fw-bold mb-0"><?= $jmlProduk ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <h6 class="text-muted">Data Faktur</h6>
                <h2 class="fw-bold mb-0"><?= $jmlFaktur ?></h2>
            </div>
        </div>
    </div>

</div>

<?php require_once 'includes/footer.php'; ?>
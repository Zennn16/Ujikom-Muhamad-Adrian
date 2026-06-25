<?php
/**
 * cetak_faktur.php
 * Halaman cetak 1 faktur berdasarkan ?no=no_faktur
 */
session_start();
if (!isset($_SESSION['nama'])) { header("Location: login.php"); exit; }

require_once 'classes/Faktur.php';
$obj    = new Faktur();
$no     = $_GET['no'] ?? '';
$faktur = $obj->getById($no);
$detail = $obj->getDetail($no);

if (!$faktur) { die("Faktur tidak ditemukan."); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Faktur - <?= $faktur['no_faktur'] ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #000;
            background-color: #fff;
            margin: 0;
            padding: 20px;
        }
        .container {
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
        }
        .header {
            display: flex;
            justify-content: space-between;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .header-left {
            width: 60%;
        }
        .header-left h2 {
            margin: 0;
            font-size: 16px;
        }
        .header-left p {
            margin: 2px 0;
            font-size: 11px;
        }
        .header-right {
            width: 40%;
            text-align: right;
        }
        .header-right h1 {
            margin: 0;
            font-size: 24px;
            letter-spacing: 5px;
            color: #333;
        }
        .info-section {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
        }
        .info-table {
            width: 100%;
            font-size: 12px;
        }
        .info-table td {
            padding: 2px 5px 2px 0;
            vertical-align: top;
        }
        .info-left {
            width: 50%;
        }
        .info-right {
            width: 40%;
        }
        table.items {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        table.items th, table.items td {
            border: 1px solid #000;
            padding: 5px;
            text-align: left;
        }
        table.items th {
            background-color: #f0f0f0;
            text-align: center;
        }
        .text-center { text-align: center !important; }
        .text-right { text-align: right !important; }
        
        .footer-section {
            display: flex;
            justify-content: space-between;
        }
        .footer-notes {
            width: 60%;
            font-size: 11px;
        }
        .footer-notes .catatan-title {
            float: left;
            width: 60px;
            font-weight: bold;
        }
        .footer-notes .catatan-text {
            float: left;
            width: calc(100% - 60px);
        }
        .footer-totals {
            width: 35%;
        }
        .totals-table {
            width: 100%;
            border-collapse: collapse;
        }
        .totals-table td {
            border: 1px solid #000;
            padding: 4px;
        }
        .signature-section {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
            text-align: center;
        }
        .signature-box {
            width: 40%;
        }
        .signature-space {
            height: 70px;
        }
        .no-print {
            text-align: center;
            margin-bottom: 20px;
        }
        .btn-print {
            padding: 8px 15px;
            font-size: 14px;
            cursor: pointer;
        }
        @media print {
            .no-print { display: none; }
            body { padding: 0; }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <a href="data_penjualan.php" class="btn-print" style="text-decoration: none; display: inline-block; color: #000; border: 1px solid #ccc; background: #f9f9f9; border-radius: 3px;">&larr; Kembali</a>
        <button onclick="window.print()" class="btn-print" style="border: 1px solid #ccc; background: #f9f9f9; border-radius: 3px;">Print Faktur</button>
    </div>

    <div class="container">
        
        <!-- Header -->
        <div class="header">
            <div class="header-left">
                <h2><?= htmlspecialchars($faktur['nama_perusahaan'] ?? 'APOTEK Demo') ?></h2>
                <p><?= htmlspecialchars($faktur['alamat_perusahaan'] ?? 'Alamat Perusahaan') ?></p>
                <p>Telp: <?= htmlspecialchars($faktur['telp_perusahaan'] ?? '-') ?></p>
            </div>
            <div class="header-right">
                <h1>FAKTUR</h1>
            </div>
        </div>

        <!-- Info Pelanggan & Faktur -->
        <div class="info-section">
            <div class="info-left">
                <table class="info-table">
                    <tr>
                        <td width="110">Nama Pelanggan</td>
                        <td width="10">:</td>
                        <td><?= htmlspecialchars($faktur['nama_customer']) ?></td>
                    </tr>
                    <tr>
                        <td>Alamat</td>
                        <td>:</td>
                        <td><?= htmlspecialchars($faktur['alamat_customer'] ?? '-') ?></td>
                    </tr>
                </table>
            </div>
            <div class="info-right">
                <table class="info-table">
                    <tr>
                        <td width="80">Kasir</td>
                        <td width="10">:</td>
                        <td><?= htmlspecialchars($faktur['user']) ?></td>
                    </tr>
                    <tr>
                        <td>Tanggal</td>
                        <td>:</td>
                        <td><?= date('d M Y H:i:s', strtotime($faktur['tgl_faktur'])) ?></td>
                    </tr>
                    <tr>
                        <td>No. Faktur</td>
                        <td>:</td>
                        <td><?= htmlspecialchars($faktur['no_faktur']) ?></td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Tabel Item -->
        <?php $subTotal = 0; ?>
        <table class="items">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="35%">Nama Barang</th>
                    <th width="5%">Qty</th>
                    <th width="10%">Satuan</th>
                    <th width="15%">Batch & ED</th>
                    <th width="10%">Harga</th>
                    <th width="5%">Disc</th>
                    <th width="15%">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($detail as $d):
                    $sub = $d['qty'] * $d['price'];
                    $subTotal += $sub;
                ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td><?= htmlspecialchars($d['nama_produk']) ?></td>
                    <td class="text-center"><?= $d['qty'] ?></td>
                    <td class="text-center">Pcs</td>
                    <td class="text-center">-</td>
                    <td class="text-right"><?= number_format($d['price'], 0, ',', '.') ?></td>
                    <td class="text-center">0%</td>
                    <td class="text-right"><?= number_format($sub, 0, ',', '.') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Footer -->
        <div class="footer-section">
            <div class="footer-notes">
                <div class="catatan-title">Catatan :</div>
                <div class="catatan-text">
                    Terimakasih Telah berkunjung, semoga sehat selalu<br>
                    Maaf, barang yang sudah dibeli<br>
                    tidak dapat ditukar atau dikembalikan
                </div>

                <div style="clear: both;"></div>

                <!-- Tanda Tangan -->
                <div class="signature-section">
                    <div class="signature-box">
                        <p>Penerima / Pembeli</p>
                        <div class="signature-space"></div>
                        <p>( <?= htmlspecialchars($faktur['nama_customer']) ?> )</p>
                    </div>
                    <div class="signature-box">
                        <p><?= htmlspecialchars($faktur['nama_perusahaan'] ?? 'APOTEK Demo') ?></p>
                        <div class="signature-space"></div>
                        <p>( <?= htmlspecialchars($faktur['user']) ?> )</p>
                    </div>
                </div>
            </div>

            <div class="footer-totals">
                <table class="totals-table">
                    <tr>
                        <td>Subtotal</td>
                        <td class="text-right"><?= number_format($subTotal, 0, ',', '.') ?></td>
                    </tr>
                    <tr>
                        <td>Diskon</td>
                        <td class="text-right">0</td>
                    </tr>
                    <tr>
                        <td>Pajak (<?= htmlspecialchars($faktur['ppn']) ?>%)</td>
                        <td class="text-right"><?= number_format($subTotal * ($faktur['ppn'] / 100), 0, ',', '.') ?></td>
                    </tr>
                    <tr>
                        <td><strong>Grand Total</strong></td>
                        <td class="text-right"><strong><?= number_format($faktur['grand_total'], 0, ',', '.') ?></strong></td>
                    </tr>
                </table>
            </div>
        </div>
        
    </div>

</body>
</html>
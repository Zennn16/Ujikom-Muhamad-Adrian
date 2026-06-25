<?php
session_start();
if (!isset($_SESSION['nama'])) { header("Location: login.php"); exit; }

require_once 'classes/Produk.php';
$obj = new Produk();
$msg = '';

// PROSES TAMBAH
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add'])) {
    $obj->insert($_POST['id_produk'], $_POST['nama_produk'], $_POST['price'], $_POST['jenis'], $_POST['stock']);
    $msg = "<div class='alert alert-success alert-dismissible'>Data produk berhasil ditambah! <button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
}

// PROSES UPDATE
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update'])) {
    $obj->update($_POST['id_produk'], $_POST['nama_produk'], $_POST['price'], $_POST['jenis'], $_POST['stock']);
    $msg = "<div class='alert alert-warning alert-dismissible'>Data produk berhasil diupdate! <button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
}

// PROSES HAPUS
if (isset($_GET['delete'])) {
    $obj->delete($_GET['delete']);
    header("Location: data_produk.php"); exit;
}

$data  = $obj->getAll();
$title = "Data Produk";
require_once 'includes/header.php';
require_once 'includes/sidebar.php';
?>

<?= $msg ?>

<div class="card shadow-sm">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="fw-bold text-uppercase text-muted" style="font-size:13px;">Daftar Produk</span>
            <div class="d-flex gap-2">
                <a href="cetak_produk.php" target="_blank" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-printer"></i> Cetak
                </a>
                <button class="btn btn-dark btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    <i class="bi bi-plus-lg"></i> Tambah Produk
                </button>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover mb-0" style="font-size:14px;">
                <thead>
                    <tr>
                        <th>ID Produk</th>
                        <th>Nama Produk</th>
                        <th>Jenis</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data)): ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data produk.</td></tr>
                    <?php else: ?>
                        <?php foreach ($data as $r): ?>
                        <tr>
                            <td><?= $r['id_produk'] ?></td>
                            <td><?= $r['nama_produk'] ?></td>
                            <td><?= $r['jenis'] ?></td>
                            <td>Rp <?= number_format($r['price'], 0, ',', '.') ?></td>
                            <td><?= $r['stock'] ?></td>
                            <td class="text-end text-nowrap">
                                <button class="btn btn-dark btn-sm"
                                    onclick="isiEdit(
                                        '<?= $r['id_produk'] ?>',
                                        '<?= htmlspecialchars($r['nama_produk'], ENT_QUOTES) ?>',
                                        '<?= htmlspecialchars($r['jenis'], ENT_QUOTES) ?>',
                                        '<?= $r['price'] ?>',
                                        '<?= $r['stock'] ?>'
                                    )">
                                    <i class="bi bi-pencil"></i> Edit
                                </button>
                                <a href="?delete=<?= $r['id_produk'] ?>"
                                   class="btn btn-dark btn-sm"
                                   onclick="return confirm('Yakin hapus produk ini?')">
                                    <i class="bi bi-trash"></i> Hapus
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title">Tambah Produk</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-12">
                    <label class="form-label">ID Produk</label>
                    <input type="text" name="id_produk" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="nama_produk" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Jenis</label>
                    <input type="text" name="jenis" class="form-control" required>
                </div>
                <div class="col-6">
                    <label class="form-label">Harga (Rp)</label>
                    <input type="number" name="price" class="form-control" required>
                </div>
                <div class="col-6">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stock" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" name="add" class="btn btn-dark">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title">Edit Produk</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-12">
                    <label class="form-label">ID Produk <small class="text-muted">(tidak dapat diubah)</small></label>
                    <input type="text" name="id_produk" id="e_id" class="form-control" readonly>
                </div>
                <div class="col-12">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="nama_produk" id="e_nama" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Jenis</label>
                    <input type="text" name="jenis" id="e_jenis" class="form-control" required>
                </div>
                <div class="col-6">
                    <label class="form-label">Harga (Rp)</label>
                    <input type="number" name="price" id="e_price" class="form-control" required>
                </div>
                <div class="col-6">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stock" id="e_stock" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" name="update" class="btn btn-dark">Update</button>
            </div>
        </form>
    </div>
</div>

<script>
function isiEdit(id, nama, jenis, price, stock) {
    document.getElementById('e_id').value    = id;
    document.getElementById('e_nama').value  = nama;
    document.getElementById('e_jenis').value = jenis;
    document.getElementById('e_price').value = price;
    document.getElementById('e_stock').value = stock;
    new bootstrap.Modal(document.getElementById('modalEdit')).show();
}
</script>

<?php require_once 'includes/footer.php'; ?>
<?php
session_start();
if (!isset($_SESSION['nama'])) { header("Location: login.php"); exit; }

require_once 'classes/Customer.php';
$obj = new Customer();
$msg = '';

// PROSES TAMBAH
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add'])) {
    $obj->insert($_POST['id_customer'], $_POST['nama_customer'], $_POST['perusahaan_cust'], $_POST['alamat']);
    $msg = "<div class='alert alert-success alert-dismissible'>Data customer berhasil ditambah! <button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
}

// PROSES UPDATE
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update'])) {
    $obj->update($_POST['id_customer'], $_POST['nama_customer'], $_POST['perusahaan_cust'], $_POST['alamat']);
    $msg = "<div class='alert alert-warning alert-dismissible'>Data customer berhasil diupdate! <button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
}

// PROSES HAPUS
if (isset($_GET['delete'])) {
    $obj->delete($_GET['delete']);
    header("Location: data_customer.php"); exit;
}

$data  = $obj->getAll();
$title = "Data Customer";
require_once 'includes/header.php';
require_once 'includes/sidebar.php';
?>

<?= $msg ?>

<div class="card shadow-sm">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="fw-bold text-uppercase text-muted" style="font-size:13px;">Daftar Customer</span>
            <div class="d-flex gap-2">
                <!-- Tombol cetak: buka halaman cetak di tab baru -->
                <a href="cetak_customer.php" target="_blank" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-printer"></i> Cetak
                </a>
                <button class="btn btn-dark btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    <i class="bi bi-plus-lg"></i> Tambah Customer
                </button>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover mb-0" style="font-size:14px;">
                <thead>
                    <tr>
                        <th>ID Customer</th>
                        <th>Nama Customer</th>
                        <th>Perusahaan</th>
                        <th>Alamat</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data)): ?>
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data customer.</td></tr>
                    <?php else: ?>
                        <?php foreach ($data as $r): ?>
                        <tr>
                            <td><?= $r['id_customer'] ?></td>
                            <td><?= $r['nama_customer'] ?></td>
                            <td><?= $r['perusahaan_cust'] ?></td>
                            <td><?= $r['alamat'] ?></td>
                            <td class="text-end text-nowrap">
                                <button class="btn btn-dark btn-sm btn-edit"
                                    data-id="<?= $r['id_customer'] ?>"
                                    data-nama="<?= htmlspecialchars($r['nama_customer'], ENT_QUOTES) ?>"
                                    data-peru="<?= htmlspecialchars($r['perusahaan_cust'], ENT_QUOTES) ?>"
                                    data-alamat="<?= htmlspecialchars($r['alamat'], ENT_QUOTES) ?>">
                                    Edit
                                </button>
                                <a href="?delete=<?= $r['id_customer'] ?>"
                                   class="btn btn-dark btn-sm"
                                   onclick="return confirm('Yakin hapus customer ini?')">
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
                <h6 class="modal-title">Tambah Customer</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-12">
                    <label class="form-label">ID Customer</label>
                    <input type="text" name="id_customer" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Nama Customer</label>
                    <input type="text" name="nama_customer" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Perusahaan</label>
                    <input type="text" name="perusahaan_cust" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="2" required></textarea>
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
                <h6 class="modal-title">Edit Customer</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-12">
                    <label class="form-label">ID Customer <small class="text-muted">(tidak dapat diubah)</small></label>
                    <input type="text" name="id_customer" id="e_id" class="form-control" readonly>
                </div>
                <div class="col-12">
                    <label class="form-label">Nama Customer</label>
                    <input type="text" name="nama_customer" id="e_nama" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Perusahaan</label>
                    <input type="text" name="perusahaan_cust" id="e_peru" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" id="e_alamat" class="form-control" rows="2" required></textarea>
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
document.addEventListener('DOMContentLoaded', function() {
    const editBtns = document.querySelectorAll('.btn-edit');
    editBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('e_id').value     = this.getAttribute('data-id');
            document.getElementById('e_nama').value   = this.getAttribute('data-nama');
            document.getElementById('e_peru').value   = this.getAttribute('data-peru');
            document.getElementById('e_alamat').value = this.getAttribute('data-alamat');
            new bootstrap.Modal(document.getElementById('modalEdit')).show();
        });
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>

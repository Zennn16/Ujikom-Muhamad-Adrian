<?php
session_start();
if (!isset($_SESSION['nama'])) { header("Location: login.php"); exit; }

require_once 'classes/Perusahaan.php';
$obj = new Perusahaan();
$msg = '';

// PROSES TAMBAH
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add'])) {
    if ($obj->insert($_POST['id_perusahaan'], $_POST['nama_perusahaan'], $_POST['alamat'], $_POST['no_telp'], $_POST['fax'])) {
        $msg = "<div class='alert alert-success alert-dismissible'>Data perusahaan berhasil ditambah! <button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
    } else {
        $msg = "<div class='alert alert-danger alert-dismissible'>Gagal menambah data! ID Perusahaan sudah terdaftar atau terjadi kesalahan database. <button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
    }
}

// PROSES UPDATE
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update'])) {
    if ($obj->update($_POST['id_perusahaan'], $_POST['nama_perusahaan'], $_POST['alamat'], $_POST['no_telp'], $_POST['fax'])) {
        $msg = "<div class='alert alert-warning alert-dismissible'>Data perusahaan berhasil diupdate! <button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
    } else {
        $msg = "<div class='alert alert-danger alert-dismissible'>Gagal mengupdate data perusahaan! Terjadi kesalahan pada database. <button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
    }
}

// PROSES HAPUS
if (isset($_GET['delete'])) {
    if ($obj->delete($_GET['delete'])) {
        header("Location: data_perusahaan.php?status=deleted"); exit;
    } else {
        header("Location: data_perusahaan.php?error=delete_failed"); exit;
    }
}

// Cek status dari parameter URL untuk delete
if (isset($_GET['status']) && $_GET['status'] == 'deleted') {
    $msg = "<div class='alert alert-success alert-dismissible'>Data perusahaan berhasil dihapus! <button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
}
if (isset($_GET['error']) && $_GET['error'] == 'delete_failed') {
    $msg = "<div class='alert alert-danger alert-dismissible'>Gagal menghapus data! Data perusahaan ini sedang digunakan di tabel transaksi/faktur. <button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
}

// Ambil semua data untuk ditampilkan di tabel
$data  = $obj->getAll();
$title = "Data Perusahaan";
require_once 'includes/header.php';
require_once 'includes/sidebar.php';
?>

<?= $msg ?>

<div class="card shadow-sm">
    <div class="card-body">

        <!-- Header: judul kiri, tombol tambah kanan -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="fw-bold text-uppercase text-muted" style="font-size:13px;">Daftar Perusahaan</span>
            <button class="btn btn-dark btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="bi bi-plus-lg"></i> Tambah Perusahaan
            </button>
        </div>

        <!-- Tabel Data Perusahaan -->
        <div class="table-responsive">
            <table class="table table-hover mb-0" style="font-size:14px;">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Perusahaan</th>
                        <th>Alamat</th>
                        <th>No. Telp</th>
                        <th>Fax</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data)): ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data perusahaan.</td></tr>
                    <?php else: ?>
                        <?php foreach ($data as $r): ?>
                        <tr>
                            <td><?= $r['id_perusahaan'] ?></td>
                            <td><?= $r['nama_perusahaan'] ?></td>
                            <td><?= $r['alamat'] ?></td>
                            <td><?= $r['no_telp'] ?></td>
                            <td><?= $r['fax'] ?></td>
                            <td class="text-end text-nowrap">
                                <!-- Klik Edit → isi form modal edit via JS lalu buka modal -->
                                <button class="btn btn-dark btn-sm"
                                    onclick="isiEdit(
                                        '<?= $r['id_perusahaan'] ?>',
                                        '<?= htmlspecialchars($r['nama_perusahaan'], ENT_QUOTES) ?>',
                                        '<?= htmlspecialchars($r['alamat'], ENT_QUOTES) ?>',
                                        '<?= $r['no_telp'] ?>',
                                        '<?= $r['fax'] ?>'
                                    )">Edit
                                </button>
                                <a href="?delete=<?= $r['id_perusahaan'] ?>"
                                   class="btn btn-dark btn-sm"
                                   onclick="return confirm('Yakin hapus perusahaan ini?')">
                                    Hapus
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
                <h6 class="modal-title">Tambah Perusahaan</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-12">
                    <label class="form-label">ID Perusahaan</label>
                    <input type="text" name="id_perusahaan" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Nama Perusahaan</label>
                    <input type="text" name="nama_perusahaan" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="2" required></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">No. Telp</label>
                    <input type="text" name="no_telp" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Fax</label>
                    <input type="text" name="fax" class="form-control" required>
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
                <h6 class="modal-title">Edit Perusahaan</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <!-- ID readonly karena Primary Key, tidak boleh diubah -->
                <div class="col-12">
                    <label class="form-label">ID Perusahaan <small class="text-muted">(tidak dapat diubah)</small></label>
                    <input type="text" name="id_perusahaan" id="e_id" class="form-control" readonly>
                </div>
                <div class="col-12">
                    <label class="form-label">Nama Perusahaan</label>
                    <input type="text" name="nama_perusahaan" id="e_nama" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" id="e_alamat" class="form-control" rows="2" required></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">No. Telp</label>
                    <input type="text" name="no_telp" id="e_telp" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Fax</label>
                    <input type="text" name="fax" id="e_fax" class="form-control" required>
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
// Isi form edit dengan data yang dipilih, lalu buka modal edit
function isiEdit(id, nama, alamat, telp, fax) {
    document.getElementById('e_id').value    = id;
    document.getElementById('e_nama').value  = nama;
    document.getElementById('e_alamat').value= alamat;
    document.getElementById('e_telp').value  = telp;
    document.getElementById('e_fax').value   = fax;
    new bootstrap.Modal(document.getElementById('modalEdit')).show();
}
</script>

<?php require_once 'includes/footer.php'; ?>
<?php
session_start();
if (!isset($_SESSION['nama'])) { header("Location: login.php"); exit; }

require_once 'classes/Faktur.php';
$obj = new Faktur();
$msg = '';

// PROSES TAMBAH FAKTUR (header + detail item)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add'])) {
    // Kumpulkan detail item dari array POST
    $items = [];
    if (!empty($_POST['id_produk'])) {
        foreach ($_POST['id_produk'] as $i => $pid) {
            $items[] = [
                'id_produk' => $pid,
                'qty'       => $_POST['qty'][$i],
                'price'     => $_POST['price'][$i],
            ];
        }
    }
    // Kolom 'user' di faktur diisi dari nama yang sedang login
    $user = $_SESSION['nama'];
    $obj->insert(
        $_POST['no_faktur'], $_POST['tgl_faktur'], $_POST['due_date'],
        $_POST['metode_bayar'], $_POST['ppn'], $_POST['dp'], $_POST['grand_total'],
        $user, $_POST['id_customer'], $_POST['id_perusahaan'], $items
    );
    $msg = "<div class='alert alert-success alert-dismissible'>Faktur berhasil dibuat! <button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
}

// PROSES UPDATE (header faktur saja)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update'])) {
    $obj->update(
        $_POST['no_faktur'], $_POST['tgl_faktur'], $_POST['due_date'],
        $_POST['metode_bayar'], $_POST['ppn'], $_POST['dp'], $_POST['grand_total'],
        $_POST['id_customer'], $_POST['id_perusahaan']
    );
    $msg = "<div class='alert alert-warning alert-dismissible'>Faktur berhasil diupdate! <button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
}

// PROSES HAPUS (hapus faktur + detail-nya sekaligus)
if (isset($_GET['delete'])) {
    $obj->delete($_GET['delete']);
    header("Location: data_penjualan.php"); exit;
}

// Ambil semua data yang dibutuhkan
$data        = $obj->getAll();
$customers   = $obj->getAllCustomer();
$perusahaans = $obj->getAllPerusahaan();
$produks     = $obj->getAllProduk();
$noFaktur    = $obj->generateNoFaktur(); // nomor faktur otomatis

$title = "Data Penjualan";
require_once 'includes/header.php';
require_once 'includes/sidebar.php';
?>

<?= $msg ?>

<div class="card shadow-sm">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="fw-bold text-uppercase text-muted" style="font-size:13px;">Daftar Penjualan</span>
            <button class="btn btn-dark btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="bi bi-plus-lg"></i> Buat Faktur
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-hover mb-0" style="font-size:14px;">
                <thead>
                    <tr>
                        <th>No Faktur</th>
                        <th>Tanggal</th>
                        <th>Customer</th>
                        <th>Grand Total</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data)): ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data faktur.</td></tr>
                    <?php else: ?>
                        <?php foreach ($data as $r): ?>
                        <tr>
                            <td><?= $r['no_faktur'] ?></td>
                            <td><?= date('d-m-Y', strtotime($r['tgl_faktur'])) ?></td>
                            <td><?= $r['nama_customer'] ?></td>
                            <td>Rp <?= number_format($r['grand_total'], 0, ',', '.') ?></td>
                            <td class="text-end text-nowrap">
                                <!-- Cetak faktur: buka halaman print di tab baru -->
                                <a href="cetak_faktur.php?no=<?= $r['no_faktur'] ?>" target="_blank" class="btn btn-dark btn-sm">Preview</a>
                                <button class="btn btn-dark btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalEdit"
                                    onclick="isiEdit(
                                        '<?= $r['no_faktur'] ?>',
                                        '<?= $r['tgl_faktur'] ?>',
                                        '<?= $r['due_date'] ?>',
                                        '<?= $r['metode_bayar'] ?>',
                                        '<?= $r['ppn'] ?>',
                                        '<?= $r['dp'] ?>',
                                        '<?= $r['grand_total'] ?>',
                                        '<?= $r['id_customer'] ?>',
                                        '<?= $r['id_perusahaan'] ?>'
                                    )">
                                    <i class="bi bi-pencil"></i> Edit
                                </button>
                                <a href="?delete=<?= $r['no_faktur'] ?>"
                                   class="btn btn-dark btn-sm"
                                   onclick="return confirm('Yakin hapus faktur ini? Detail item juga akan dihapus!')">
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

<!-- MODUL TAMBAH FAKTUR -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <form method="POST" class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title">Buat Faktur Baru</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">

                <!-- Header Faktur -->
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label">No. Faktur</label>
                        <!-- No faktur otomatis di-generate, tidak boleh diubah -->
                        <input type="text" name="no_faktur" class="form-control" value="<?= $noFaktur ?>" readonly>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Tanggal Faktur</label>
                        <input type="date" name="tgl_faktur" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Batas Pembayaran</label>
                        <input type="date" name="due_date" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Customer</label>
                        <select name="id_customer" class="form-select" required>
                            <option value="">-- Pilih Customer --</option>
                            <?php foreach ($customers as $c): ?>
                            <option value="<?= $c['id_customer'] ?>"><?= $c['nama_customer'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Perusahaan</label>
                        <select name="id_perusahaan" class="form-select" required>
                            <option value="">-- Pilih Perusahaan --</option>
                            <?php foreach ($perusahaans as $p): ?>
                            <option value="<?= $p['id_perusahaan'] ?>"><?= $p['nama_perusahaan'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <!-- Hidden input untuk metode_bayar karena tidak ditampilkan di UI -->
                    <input type="hidden" name="metode_bayar" value="Tunai">
                </div>

                <hr>
                <p class="fw-bold mb-2">Detail Item Produk</p>

                <!-- Tabel Item Produk (dinamis, bisa tambah/hapus baris) -->
                <table class="table table-sm table-bordered mb-2" id="tblItem" style="font-size:13px;">
                    <thead class="table-dark">
                        <tr>
                            <th>Produk</th>
                            <th style="width:80px">Qty</th>
                            <th style="width:140px">Harga</th>
                            <th style="width:140px">Subtotal</th>
                            <th style="width:40px"></th>
                        </tr>
                    </thead>
                    <tbody id="itemBody">
                        <!-- Baris pertama default sudah ada -->
                        <tr>
                            <td>
                                <select name="id_produk[]" class="form-select form-select-sm" onchange="isiHarga(this)" required>
                                    <option value="">-- Pilih Produk --</option>
                                    <?php foreach ($produks as $p): ?>
                                    <option value="<?= $p['id_produk'] ?>" data-price="<?= $p['price'] ?>"><?= $p['nama_produk'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td><input type="number" name="qty[]" class="form-control form-control-sm qty" value="1" min="1" oninput="hitungSubtotal(this)"></td>
                            <td><input type="number" name="price[]" class="form-control form-control-sm price bg-light" value="0" readonly></td>
                            <td><input type="text" class="form-control form-control-sm subtotal bg-light" value="0" readonly></td>
                            <td><button type="button" class="btn btn-dark btn-sm" onclick="hapusBaris(this)">×</button></td>
                        </tr>
                    </tbody>
                </table>

                <button type="button" class="btn btn-outline-dark btn-sm mb-3" onclick="tambahBaris()">
                    <i class="bi bi-plus"></i> Tambah Baris
                </button>

                <!-- Kalkulasi Total -->
                <div class="row justify-content-end g-2">
                    <div class="col-md-3">
                        <label class="form-label">PPN (%)</label>
                        <input type="number" name="ppn" id="ppn" class="form-control" value="0" step="0.01" oninput="hitungTotal()">
                    </div>
                    <!-- DP selalu 0 -->
                    <input type="hidden" name="dp" id="dp" value="0">
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Grand Total</label>
                        <input type="number" name="grand_total" id="grand_total" class="form-control fw-bold bg-light" value="0" readonly>
                    </div>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" name="add" class="btn btn-dark">Simpan Faktur</button>
            </div>
        </form>
    </div>
</div>

<!-- MODUL EDIT FAKTUR (header saja) -->
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form method="POST" class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title">Edit Faktur</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-md-4">
                    <label class="form-label">No. Faktur <small class="text-muted">(tidak diubah)</small></label>
                    <input type="text" name="no_faktur" id="e_no" class="form-control" readonly>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tanggal Faktur</label>
                    <input type="date" name="tgl_faktur" id="e_tgl" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Batas Pembayaran</label>
                    <input type="date" name="due_date" id="e_due" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Customer</label>
                    <select name="id_customer" id="e_cust" class="form-select" required>
                        <?php foreach ($customers as $c): ?>
                        <option value="<?= $c['id_customer'] ?>"><?= $c['nama_customer'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Perusahaan</label>
                    <select name="id_perusahaan" id="e_peru" class="form-select" required>
                        <?php foreach ($perusahaans as $p): ?>
                        <option value="<?= $p['id_perusahaan'] ?>"><?= $p['nama_perusahaan'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <!-- Hidden input untuk metode_bayar karena tidak ditampilkan di UI -->
                <input type="hidden" name="metode_bayar" id="e_bayar" value="Tunai">
                <div class="col-md-4">
                    <label class="form-label">PPN (%)</label>
                    <input type="number" name="ppn" id="e_ppn" class="form-control" step="0.01" readonly>
                </div>
                <!-- DP selalu 0 -->
                <input type="hidden" name="dp" id="e_dp" value="0">
                <div class="col-md-4">
                    <label class="form-label fw-bold">Grand Total</label>
                    <input type="number" name="grand_total" id="e_total" class="form-control fw-bold bg-light" readonly>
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
// Simpan data produk untuk dipakai saat tambah baris baru
const produkOptions = `<?php foreach ($produks as $p): ?><option value="<?= $p['id_produk'] ?>" data-price="<?= $p['price'] ?>"><?= $p['nama_produk'] ?></option><?php endforeach; ?>`;

// Tambah satu baris item produk baru ke tabel
function tambahBaris() {
    const tbody = document.getElementById('itemBody');
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td><select name="id_produk[]" class="form-select form-select-sm" onchange="isiHarga(this)" required>
            <option value="">-- Pilih Produk --</option>${produkOptions}</select></td>
        <td><input type="number" name="qty[]" class="form-control form-control-sm qty" value="1" min="1" oninput="hitungSubtotal(this)"></td>
        <td><input type="number" name="price[]" class="form-control form-control-sm price bg-light" value="0" readonly></td>
        <td><input type="text" class="form-control form-control-sm subtotal bg-light" value="0" readonly></td>
        <td><button type="button" class="btn btn-dark btn-sm" onclick="hapusBaris(this)">×</button></td>
    `;
    tbody.appendChild(tr);
}

// Hapus satu baris dari tabel item
function hapusBaris(btn) {
    btn.closest('tr').remove();
    hitungTotal();
}

// Otomatis isi harga dari produk yang dipilih
function isiHarga(select) {
    const tr    = select.closest('tr');
    const price = select.options[select.selectedIndex].getAttribute('data-price') || 0;
    tr.querySelector('.price').value = price;
    hitungSubtotal(select);
}

// Hitung subtotal 1 baris (qty × harga) — simpan nilai angka mentah agar bisa dikirim ke server
function hitungSubtotal(el) {
    const tr    = el.closest('tr');
    const qty   = parseFloat(tr.querySelector('.qty').value) || 0;
    const price = parseFloat(tr.querySelector('.price').value) || 0;
    const sub   = qty * price;
    // Tampilkan dengan format ribuan untuk UI, tapi simpan nilai asli di data-raw
    const subtotalEl = tr.querySelector('.subtotal');
    subtotalEl.value = sub.toLocaleString('id-ID');
    subtotalEl.setAttribute('data-raw', sub);
    hitungTotal();
}

// Hitung grand total dari semua baris + ppn
function hitungTotal() {
    let subtotalAll = 0;
    const qtyEls   = document.querySelectorAll('.qty');
    const priceEls = document.querySelectorAll('.price');
    qtyEls.forEach((el, i) => {
        subtotalAll += (parseFloat(el.value) || 0) * (parseFloat(priceEls[i].value) || 0);
    });
    const ppn        = parseFloat(document.getElementById('ppn').value) || 0;
    const grandTotal = subtotalAll + (subtotalAll * ppn / 100);
    // Simpan nilai angka mentah agar terkirim ke server
    document.getElementById('grand_total').value = grandTotal;
}

// Isi modal edit dengan data faktur yang dipilih
function isiEdit(no, tgl, due, bayar, ppn, dp, total, cust, peru) {
    document.getElementById('e_no').value    = no;
    document.getElementById('e_tgl').value   = tgl;
    document.getElementById('e_due').value   = due;
    document.getElementById('e_bayar').value = bayar;
    document.getElementById('e_ppn').value   = ppn;
    document.getElementById('e_dp').value    = dp;
    document.getElementById('e_total').value = total;
    document.getElementById('e_cust').value  = cust;
    document.getElementById('e_peru').value  = peru;
}
</script>

<?php require_once 'includes/footer.php'; ?>
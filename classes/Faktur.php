<?php
require_once __DIR__ . "/../config/database.php";

/**
 * Class Faktur
 * Mengelola data Faktur (Penjualan) + Detail Faktur dari database
 *
 * Relasi tabel:
 *   faktur       → customer    (id_customer)
 *   faktur       → perusahaan  (id_perusahaan)
 *   detail_faktur → faktur     (no_faktur)
 *   detail_faktur → produk     (id_produk)
 */
class Faktur {
    private $db;

    // Ambil koneksi database saat class dipanggil
    public function __construct() {
        $database = new Database();
        $this->db = $database->koneksi;
    }

    /**
     * generateNoFaktur()
     * Buat nomor faktur otomatis format: FKT-YYYYMMDD-001
     * Cek nomor terakhir hari ini, lalu +1
     */
    public function generateNoFaktur() {
        $hari   = date('Ymd');
        $prefix = "FKT-$hari-";
        $result = mysqli_query($this->db, "SELECT no_faktur FROM faktur WHERE no_faktur LIKE '$prefix%' ORDER BY no_faktur DESC LIMIT 1");
        if (mysqli_num_rows($result) > 0) {
            $row    = mysqli_fetch_assoc($result);
            $urutan = (int) substr($row['no_faktur'], -3) + 1;
        } else {
            $urutan = 1;
        }
        return $prefix . str_pad($urutan, 3, '0', STR_PAD_LEFT); // contoh: FKT-20260625-001
    }

    // Ambil semua Faktur beserta nama Customer (JOIN)
    public function getAll() {
        $result = mysqli_query($this->db,
            "SELECT f.*, c.nama_customer
             FROM faktur f
             LEFT JOIN customer c ON f.id_customer = c.id_customer
             ORDER BY f.no_faktur DESC"
        );
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    // Ambil 1 Faktur beserta nama Customer dan Perusahaan
    public function getById($no_faktur) {
        $result = mysqli_query($this->db,
            "SELECT f.*, c.nama_customer, c.alamat AS alamat_customer, p.nama_perusahaan, p.alamat AS alamat_perusahaan, p.no_telp AS telp_perusahaan
             FROM faktur f
             LEFT JOIN customer c ON f.id_customer = c.id_customer
             LEFT JOIN perusahaan p ON f.id_perusahaan = p.id_perusahaan
             WHERE f.no_faktur='$no_faktur'"
        );
        return mysqli_fetch_assoc($result);
    }

    // Ambil semua item detail dari satu faktur
    public function getDetail($no_faktur) {
        $result = mysqli_query($this->db,
            "SELECT df.*, p.nama_produk
             FROM detail_faktur df
             LEFT JOIN produk p ON df.id_produk = p.id_produk
             WHERE df.no_faktur='$no_faktur'"
        );
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    /**
     * insert()
     * Simpan faktur baru + semua item detailnya
     * @param array $items - array of ['id_produk','qty','price']
     */
    public function insert($no_faktur, $tgl_faktur, $due_date, $metode_bayar, $ppn, $dp, $grand_total, $user, $id_customer, $id_perusahaan, $items) {
        // 1. Simpan header faktur
        $query = "INSERT INTO faktur VALUES ('$no_faktur','$tgl_faktur','$due_date','$metode_bayar',$ppn,$dp,$grand_total,'$user','$id_customer','$id_perusahaan')";
        $ok    = mysqli_query($this->db, $query);

        // 2. Simpan tiap baris detail (produk)
        if ($ok) {
            foreach ($items as $item) {
                if (empty($item['id_produk'])) continue; // skip baris kosong
                $pid   = $item['id_produk'];
                $qty   = (int) $item['qty'];
                $price = (int) $item['price'];
                mysqli_query($this->db, "INSERT INTO detail_faktur VALUES ('$pid','$no_faktur',$qty,$price)");
            }
        }
        return $ok;
    }

    // Update header faktur (tanpa mengubah detail item)
    public function update($no_faktur, $tgl_faktur, $due_date, $metode_bayar, $ppn, $dp, $grand_total, $id_customer, $id_perusahaan) {
        $query = "UPDATE faktur
                  SET tgl_faktur='$tgl_faktur', due_date='$due_date', metode_bayar='$metode_bayar',
                      ppn=$ppn, dp=$dp, grand_total=$grand_total,
                      id_customer='$id_customer', id_perusahaan='$id_perusahaan'
                  WHERE no_faktur='$no_faktur'";
        return mysqli_query($this->db, $query);
    }

    // Hapus faktur + semua detail-nya (detail dihapus dulu karena ada FK)
    public function delete($no_faktur) {
        mysqli_query($this->db, "DELETE FROM detail_faktur WHERE no_faktur='$no_faktur'");
        return mysqli_query($this->db, "DELETE FROM faktur WHERE no_faktur='$no_faktur'");
    }

    // Helper: Ambil semua Customer (untuk dropdown form)
    public function getAllCustomer() {
        $result = mysqli_query($this->db, "SELECT * FROM customer ORDER BY nama_customer");
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    // Helper: Ambil semua Perusahaan (untuk dropdown form)
    public function getAllPerusahaan() {
        $result = mysqli_query($this->db, "SELECT * FROM perusahaan ORDER BY nama_perusahaan");
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    // Helper: Ambil semua Produk (untuk dropdown item detail faktur)
    public function getAllProduk() {
        $result = mysqli_query($this->db, "SELECT * FROM produk ORDER BY nama_produk");
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }
}
?>
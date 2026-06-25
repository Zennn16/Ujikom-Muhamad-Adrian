<?php
require_once __DIR__ . "/../config/database.php";

/**
 * Class Customer
 * Mengelola data Customer dari database
 */
class Customer {
    private $db;

    // Ambil koneksi database saat class dipanggil
    public function __construct() {
        $database = new Database();
        $this->db = $database->koneksi;
    }

    // Ambil semua data Customer
    public function getAll() {
        $result = mysqli_query($this->db, "SELECT * FROM customer ORDER BY id_customer");
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    // Ambil 1 data Customer berdasarkan ID
    public function getById($id_customer) {
        $result = mysqli_query($this->db, "SELECT * FROM customer WHERE id_customer='$id_customer'");
        return mysqli_fetch_assoc($result);
    }

    // Tambah data Customer baru
    public function insert($id_customer, $nama_customer, $perusahaan_cust, $alamat) {
        $query = "INSERT INTO customer VALUES ('$id_customer','$nama_customer','$perusahaan_cust','$alamat')";
        return mysqli_query($this->db, $query);
    }

    // Update data Customer berdasarkan ID
    public function update($id_customer, $nama_customer, $perusahaan_cust, $alamat) {
        $query = "UPDATE customer
                  SET nama_customer='$nama_customer', perusahaan_cust='$perusahaan_cust', alamat='$alamat'
                  WHERE id_customer='$id_customer'";
        return mysqli_query($this->db, $query);
    }

    // Hapus data Customer berdasarkan ID
    public function delete($id_customer) {
        return mysqli_query($this->db, "DELETE FROM customer WHERE id_customer='$id_customer'");
    }
}
?>

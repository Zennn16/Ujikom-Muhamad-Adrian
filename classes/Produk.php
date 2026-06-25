<?php
require_once __DIR__ . "/../config/database.php";

/**
 * Class Produk
 * Mengelola data Produk dari database
 */
class Produk {
    private $db;

    // Ambil koneksi database saat class dipanggil
    public function __construct() {
        $database = new Database();
        $this->db = $database->koneksi;
    }

    // Ambil semua data Produk
    public function getAll() {
        $result = mysqli_query($this->db, "SELECT * FROM produk ORDER BY id_produk");
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    // Ambil 1 data Produk berdasarkan ID
    public function getById($id_produk) {
        $result = mysqli_query($this->db, "SELECT * FROM produk WHERE id_produk='$id_produk'");
        return mysqli_fetch_assoc($result);
    }

    // Tambah data Produk baru
    public function insert($id_produk, $nama_produk, $price, $jenis, $stock) {
        $query = "INSERT INTO produk (id_produk, nama_produk, price, jenis, stock) 
                  VALUES ('$id_produk','$nama_produk','$price','$jenis','$stock')";
        return mysqli_query($this->db, $query);
    }

    // Update data Produk berdasarkan ID
    public function update($id_produk, $nama_produk, $price, $jenis, $stock) {
        $query = "UPDATE produk
                  SET nama_produk='$nama_produk', price='$price', jenis='$jenis', stock='$stock'
                  WHERE id_produk='$id_produk'";
        return mysqli_query($this->db, $query);
    }

    // Hapus data Produk berdasarkan ID
    public function delete($id_produk) {
        return mysqli_query($this->db, "DELETE FROM produk WHERE id_produk='$id_produk'");
    }
}
?>

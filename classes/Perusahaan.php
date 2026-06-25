<?php
require_once __DIR__ . "/../config/database.php";

/**
 * Class Perusahaan
 * Mengelola data Perusahaan dari database
 */
class Perusahaan {
    private $db;

    // Ambil koneksi database saat class dipanggil
    public function __construct() {
        $database = new Database();
        $this->db = $database->koneksi;
    }

    // Ambil semua data Perusahaan
    public function getAll() {
        $result = mysqli_query($this->db, "SELECT * FROM perusahaan ORDER BY id_perusahaan");
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    // Ambil 1 data Perusahaan berdasarkan ID
    public function getById($id_perusahaan) {
        $result = mysqli_query($this->db, "SELECT * FROM perusahaan WHERE id_perusahaan='$id_perusahaan'");
        return mysqli_fetch_assoc($result);
    }

    // Tambah data Perusahaan baru
    public function insert($id_perusahaan, $nama_perusahaan, $alamat, $no_telp, $fax) {
        try {
            $query = "INSERT INTO perusahaan VALUES ('$id_perusahaan','$nama_perusahaan','$alamat','$no_telp','$fax')";
            return mysqli_query($this->db, $query);
        } catch (mysqli_sql_exception $e) {
            return false;
        }
    }

    // Update data Perusahaan berdasarkan ID
    public function update($id_perusahaan, $nama_perusahaan, $alamat, $no_telp, $fax) {
        try {
            $query = "UPDATE perusahaan
                      SET nama_perusahaan='$nama_perusahaan', alamat='$alamat', no_telp='$no_telp', fax='$fax'
                      WHERE id_perusahaan='$id_perusahaan'";
            return mysqli_query($this->db, $query);
        } catch (mysqli_sql_exception $e) {
            return false;
        }
    }

    // Hapus data Perusahaan berdasarkan ID
    public function delete($id_perusahaan) {
        try {
            return mysqli_query($this->db, "DELETE FROM perusahaan WHERE id_perusahaan='$id_perusahaan'");
        } catch (mysqli_sql_exception $e) {
            return false;
        }
    }
}
?>

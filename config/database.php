<?php
/**
 * Class Database
 * Membuat koneksi ke database MySQL
 */
class Database {
    private $host     = "localhost:3307";
    private $user     = "root";
    private $password = "";
    private $database = "db_faktur";
    public $koneksi;

    /**
     * __construct()
     * Otomatis jalan saat class dipanggil
     * Membuat koneksi ke database
     */
    public function __construct() {
        $this->koneksi = mysqli_connect($this->host, $this->user, $this->password, $this->database);
        if (!$this->koneksi) {
            die("Koneksi gagal: " . mysqli_connect_error());
        }
    }
}
?>

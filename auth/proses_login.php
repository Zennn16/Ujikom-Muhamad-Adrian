<?php
/**
 * proses_login.php
 * Memproses form login dari login.php
 * Alur: ambil POST → cek ke DB → set session → redirect dashboard
 */
session_start();
require_once '../auth/database.php';

// Buat koneksi ke database
$db   = new Database();
$conn = $db->koneksi;

// Ambil data dari form (POST)
$username = $_POST['username'] ?? '';
$password = md5($_POST['password'] ?? ''); // enkripsi MD5 sebelum dicek ke DB

// Query: cari user dengan username dan password yang cocok
$sql    = "SELECT * FROM users WHERE username='$username' AND password='$password'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    // Login BERHASIL → simpan data user ke session
    $user = mysqli_fetch_assoc($result);
    $_SESSION['id_user']  = $user['id_user'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['nama']     = $user['nama'];   // nama lengkap, dipakai di header & kolom user faktur

    // Redirect ke halaman dashboard
    header("Location: ../dashboard.php");
    exit;
} else {
    // Login GAGAL → simpan pesan error ke session, balik ke login
    $_SESSION['error'] = "Username atau password salah!";
    header("Location: ../login.php");
    exit;
}

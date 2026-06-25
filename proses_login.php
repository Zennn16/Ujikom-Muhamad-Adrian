<?php
/**
 * proses_login.php
 * Memproses form login dari login.php
 * Alur: ambil POST → cek ke DB → set session → redirect dashboard
 */
session_start();
require_once 'config/database.php';

$db   = new Database();
$conn = $db->koneksi;

// Ambil input dari form
$username = $_POST['username'] ?? '';
$password = md5($_POST['password'] ?? ''); // hash MD5 sebelum dicek

// Cari user dengan username & password yang cocok
$sql    = "SELECT * FROM users WHERE username='$username' AND password='$password'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    // Login BERHASIL → simpan data user ke session
    $user = mysqli_fetch_assoc($result);
    $_SESSION['id_user']  = $user['id_user'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['nama']     = $user['nama']; // dipakai di header & kolom user faktur
    header("Location: dashboard.php");
    exit;
} else {
    // Login GAGAL → kirim pesan error ke login.php
    $_SESSION['error'] = "Username atau password salah!";
    header("Location: login.php");
    exit;
}
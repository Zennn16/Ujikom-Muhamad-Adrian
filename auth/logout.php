<?php
/**
 * logout.php
 * Menghapus semua data session dan redirect ke halaman login
 */
session_start();
session_destroy(); // hapus semua data session
header("Location: ../login.php");
exit;

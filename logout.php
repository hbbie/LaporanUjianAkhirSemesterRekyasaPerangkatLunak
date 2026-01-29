<?php
session_start();
session_destroy(); // Menghapus semua data session
header("Location: login.php"); // Melempar user kembali ke halaman login
exit;
?>
<?php
include 'config.php';
session_start();
if(!isset($_SESSION['admin'])) { header("Location: login.php"); exit; }

// Hapus Buku
if(isset($_GET['id_b'])){
    $id = $_GET['id_b'];
    mysqli_query($conn, "DELETE FROM buku WHERE id = '$id'");
    header("Location: buku.php");
}

// Hapus Anggota
if(isset($_GET['id_a'])){
    $id = $_GET['id_a'];
    mysqli_query($conn, "DELETE FROM anggota WHERE id = '$id'");
    header("Location: anggota.php");
}
?>
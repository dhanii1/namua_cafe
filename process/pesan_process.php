<?php
include '../config/database.php';

// DATA DARI MENU
$id_menu = $_POST['id_menu'];
$harga  = $_POST['harga'];
$jumlah = 1;
$subtotal = $harga * $jumlah;

// 1️⃣ SIMPAN KE TABEL PESANAN
$data_hash = $id_menu . $harga . $jumlah;
$hash = hash('sha256', $data_hash);

mysqli_query($conn, "
    INSERT INTO pesanan (status, hash_data)
    VALUES ('menunggu', '$hash')
");

// AMBIL ID PESANAN TERAKHIR
$id_pesanan = mysqli_insert_id($conn);

// 2️⃣ SIMPAN KE DETAIL_PESANAN
mysqli_query($conn, "
    INSERT INTO detail_pesanan (id_pesanan, id_menu, jumlah, subtotal)
    VALUES ('$id_pesanan', '$id_menu', '$jumlah', '$subtotal')
");

// KEMBALI KE MENU
header("Location: ../public/index.php");
exit;

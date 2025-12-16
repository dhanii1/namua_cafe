<?php
include "../config/database.php";

// TAMBAH MENU
if ($_POST['aksi'] == 'tambah') {
    $nama     = $_POST['nama_menu'];
    $harga    = $_POST['harga'];
    $kategori = $_POST['kategori'];

    mysqli_query($conn, "INSERT INTO menu (nama_menu, harga, kategori)
                         VALUES ('$nama', '$harga', '$kategori')");

    header("Location: ../admin/menu.php");
}

// EDIT MENU
if ($_POST['aksi'] == 'edit') {
    $id       = $_POST['id_menu'];
    $nama     = $_POST['nama_menu'];
    $harga    = $_POST['harga'];
    $kategori = $_POST['kategori'];

    mysqli_query($conn, "UPDATE menu SET
        nama_menu='$nama',
        harga='$harga',
        kategori='$kategori'
        WHERE id_menu='$id'");

    header("Location: ../admin/menu.php");
}

// HAPUS MENU
if ($_GET['aksi'] == 'hapus') {
    $id = $_GET['id'];

    mysqli_query($conn, "DELETE FROM menu WHERE id_menu='$id'");
    header("Location: ../admin/menu.php");
}

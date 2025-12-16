<?php
session_start();
include '../config/database.php';

// Ambil data
$username = $_POST['username'];
$password = $_POST['password'];

// Hash password dengan SHA-256
$hash_password = hash('sha256', $password);

// Cek ke database
$query = "SELECT * FROM admin 
          WHERE username='$username' 
          AND password='$hash_password'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    $_SESSION['admin'] = $username;
    header("Location: ../admin/index.php");
} else {
    echo "Login gagal. Username atau password salah.";
}

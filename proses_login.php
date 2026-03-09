<?php
session_start();
include "config/koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
$data = mysqli_fetch_assoc($query);

if ($data) {
    
    if (password_verify($password, $data['password'])) {

        $_SESSION['id_user'] = $data['id_user'];
        $_SESSION['username'] = $data['username'];
        $_SESSION['role'] = $data['role'];

        if ($data['role'] == 'admin') {
            header("Location: admin/dashboard.php");
        } elseif ($data['role'] == 'petugas') {
            header("Location: petugas/dashboard.php");
        } elseif ($data['role'] == 'owner') {
            header("Location: owner/dashboard.php");
        }

        exit;

    } else {
        echo "Password salah";
    }

} else {
    echo "Username tidak ditemukan";
}
?>
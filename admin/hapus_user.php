<?php
session_start();
if ($_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
}
include "../config/koneksi.php";

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM users WHERE id_user='$id'");
header("Location: dashboard_admin.php");
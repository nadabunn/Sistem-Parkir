<?php
session_start();
include "../config/koneksi.php";

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM tarif WHERE id_tarif='$id'");

header("Location: tarif.php");
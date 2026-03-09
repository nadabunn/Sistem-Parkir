<?php
$conn = mysqli_connect("localhost","root","","sistemparkir");

if(!$conn){
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
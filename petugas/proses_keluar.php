<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'petugas') {
    exit;
}

$id = mysqli_real_escape_string($conn, $_GET['id']);

$data = mysqli_query($conn,"SELECT * FROM kendaraan WHERE id_kendaraan='$id' AND status='masuk'");
$row = mysqli_fetch_assoc($data);

if($row){

$waktu_masuk = strtotime($row['waktu_masuk']);
$waktu_sekarang = time();

$durasi_detik = $waktu_sekarang - $waktu_masuk;
$durasi = ceil($durasi_detik / 3600);

if($durasi < 1){
$durasi = 1;
}

$jenis = $row['jenis_kendaraan'];

$tarif_q = mysqli_query($conn,"SELECT harga_per_jam FROM tarif WHERE jenis_kendaraan='$jenis'");
$tarif_d = mysqli_fetch_assoc($tarif_q);

$tarif = $tarif_d['harga_per_jam'] ?? 0;

$total = $durasi * $tarif;

mysqli_query($conn,"UPDATE kendaraan SET
waktu_keluar = NOW(),
status='keluar',
biaya='$total'
WHERE id_kendaraan='$id'");

}

echo "ok";
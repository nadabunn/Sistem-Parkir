<?php
include "config/koneksi.php";

$admin = password_hash("123", PASSWORD_DEFAULT);
$petugas = password_hash("123", PASSWORD_DEFAULT);
$owner = password_hash("123", PASSWORD_DEFAULT);

mysqli_query($conn, "INSERT INTO users (nama, username, password, role) VALUES
('Admin', 'admin', '$admin', 'admin'),
('Petugas', 'petugas', '$petugas', 'petugas'),
('Owner', 'owner', '$owner', 'owner')
");

echo "User berhasil dibuat!";
?>
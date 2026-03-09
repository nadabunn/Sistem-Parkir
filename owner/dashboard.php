<?php
session_start();
include "../config/koneksi.php";

// Proteksi Halaman
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'owner') {
    header("Location: ../login.php");
    exit;
}

$username = $_SESSION['username'] ?? 'Owner';

$hari_ini = date("Y-m-d");
$bulan_ini = date("m");
$tahun_ini = date("Y");

// Query Data Statistik
$hari = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(biaya) as total FROM kendaraan WHERE DATE(waktu_keluar)='$hari_ini'"));
$bulan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(biaya) as total FROM kendaraan WHERE MONTH(waktu_keluar)='$bulan_ini' AND YEAR(waktu_keluar)='$tahun_ini'"));
$total_pendapatan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(biaya) as total FROM kendaraan WHERE status='keluar'"));
$aktif = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM kendaraan WHERE status='masuk'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Owner | Park io</title>
    <style>
        /* Base Reset & Typography */
        * { margin:0; padding:0; box-sizing:border-box; font-family: 'Inter', 'Segoe UI', sans-serif; }

        body {
            background: #f0fafa;
            color: #333;
        }

        /* Navbar Modern */
        .navbar {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            padding: 15px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 20px rgba(0, 151, 167, 0.05);
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid rgba(0, 172, 193, 0.1);
        }

        .brand {
            font-size: 1.2rem;
            color: #00838f;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-menu {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .nav-menu a {
            text-decoration: none;
            color: #666;
            font-size: 0.9rem;
            font-weight: 500;
            padding: 8px 16px;
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .nav-menu a:hover {
            color: #00acc1;
            background: rgba(0, 172, 193, 0.05);
        }

        .nav-menu a.active {
            background: #00acc1;
            color: white;
        }

        /* Logout Button Konsisten */
        .logout-btn {
            background: #ff5252 !important;
            color: white !important;
            box-shadow: 0 4px 10px rgba(255, 82, 82, 0.2);
        }

        .logout-btn:hover {
            background: #e53935 !important;
            transform: translateY(-2px);
        }

        /* Main Content */
        .main-content {
            padding: 50px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .header-section {
            margin-bottom: 40px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }

        .header-section h2 {
            font-size: 2rem;
            color: #006064;
            margin-bottom: 5px;
        }

        .header-section p {
            color: #78909c;
        }

        /* Dashboard Stats Cards */
        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 20px;
            border: 1px solid rgba(0, 172, 193, 0.1);
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 151, 167, 0.08);
        }

        .card h3 {
            color: #78909c;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 15px;
        }

        .card .value {
            color: #00838f;
            font-size: 1.8rem;
            font-weight: 800;
        }

        .card .icon {
            font-size: 2rem;
            margin-bottom: 10px;
            display: block;
        }

        @media (max-width: 900px) {
            .navbar { flex-direction: column; gap: 15px; padding: 20px; }
            .header-section { flex-direction: column; align-items: flex-start; gap: 10px; }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="brand">
            <strong>Park io</strong> | Owner
        </div>
        
        <div class="nav-menu">
            <a href="dashboard.php" class="active">Dashboard</a>
            <a href="rekap_transaksi.php">Rekap Transaksi</a>
            <a href="../logout.php" class="logout-btn">Logout</a>
        </div>
    </nav>

    <div class="main-content">
        <div class="header-section">
            <div>
                <h2>Ringkasan Bisnis</h2>
                <p>Halo <strong><?= $username; ?></strong>, berikut laporan pendapatan parkir Anda.</p>
            </div>
            <div style="text-align: right; color: #00acc1; font-weight: 600;">
                <?= date("d F Y"); ?>
            </div>
        </div>

        <div class="card-grid">
            <div class="card">
                <span class="icon">💰</span>
                <h3>Pendapatan Hari Ini</h3>
                <div class="value">Rp <?= number_format($hari['total'] ?? 0, 0, ',', '.'); ?></div>
            </div>

            <div class="card">
                <span class="icon">📆</span>
                <h3>Pendapatan Bulan Ini</h3>
                <div class="value">Rp <?= number_format($bulan['total'] ?? 0, 0, ',', '.'); ?></div>
            </div>

            <div class="card">
                <h3>Kendaraan di Area</h3>
                <div class="value"><?= $aktif['total']; ?> Unit</div>
            </div>

            <div class="card" style="background: linear-gradient(135deg, #00838f 0%, #00acc1 100%); border: none;">
                <span class="icon">💵</span>
                <h3 style="color: rgba(255,255,255,0.8);">Total Saldo Masuk</h3>
                <div class="value" style="color: white;">Rp <?= number_format($total_pendapatan['total'] ?? 0, 0, ',', '.'); ?></div>
            </div>
        </div>
    </div>

</body>
</html>
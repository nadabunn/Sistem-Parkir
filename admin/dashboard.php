<?php
session_start();
if ($_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin |Park io</title>
    <style>
        /* Base Reset & Typography */
        * { margin:0; padding:0; box-sizing:border-box; font-family: 'Inter', 'Segoe UI', sans-serif; }

        body {
            background: #f0fafa; /* Biru laut sangat muda */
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

        /* Menu di Kanan Atas */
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

        .logout-btn {
            background: #ff5252;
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
        }

        .header-section h2 {
            font-size: 2rem;
            color: #006064;
            margin-bottom: 5px;
        }

        .header-section p {
            color: #78909c;
        }

        /* Dashboard Cards */
        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 20px;
            border: 1px solid rgba(0, 172, 193, 0.1);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 151, 167, 0.1);
        }

        .card h3 {
            color: #00838f;
            margin-bottom: 12px;
            font-size: 1.3rem;
        }

        .card p {
            color: #78909c;
            font-size: 0.9rem;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .card button {
            background: #e0f7fa;
            color: #00838f;
            border: none;
            padding: 10px 20px;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        .card button:hover {
            background: #00acc1;
            color: white;
        }

        /* Responsif */
        @media (max-width: 900px) {
            .navbar { flex-direction: column; gap: 15px; padding: 20px; }
            .nav-menu { flex-wrap: wrap; justify-content: center; }
            .main-content { padding: 30px 20px; }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="brand">
            <span></span> <strong>Park io</strong>
        </div>
        
        <div class="nav-menu">
            <a href="index.php" class="active">Dashboard</a>
            <a href="user.php">User</a>
            <a href="area.php">Area Parkir</a>
            <a href="tarif.php">Tarif</a>
            <a href="log.php">Log Aktivitas</a>
            <a href="../logout.php" class="logout-btn">Logout</a>
        </div>
    </nav>

    <div class="main-content">
        <div class="header-section">
            <h2>Dashboard Admin</h2>
            <p>Selamat datang kembali! Silakan pilih menu untuk mengelola sistem.</p>
        </div>

        <div class="card-grid">
            <div class="card">
                <h3>Kelola User</h3>
                <p>Tambah admin baru, edit profil, atau nonaktifkan akses pengguna sistem.</p>
                <button onclick="location.href='user.php'">Buka CRUD User</button>
            </div>

            <div class="card">
                <h3>Area Parkir</h3>
                <p>Pantau kapasitas dan atur lokasi titik parkir kendaraan mobil maupun motor.</p>
                <button onclick="location.href='area.php'">Atur Area</button>
            </div>

            <div class="card">
                <h3>Tarif Parkir</h3>
                <p>Sesuaikan biaya parkir per jam untuk berbagai jenis kendaraan yang tersedia.</p>
                <button onclick="location.href='tarif.php'">Update Tarif</button>
            </div>

            <div class="card">
                <h3>Log Aktivitas</h3>
                <p>Lihat riwayat transaksi dan aktivitas user untuk audit keamanan sistem.</p>
                <button onclick="location.href='log.php'">Lihat Log</button>
            </div>
        </div>
    </div>

</body>
</html>
<?php
session_start();
include "../config/koneksi.php";

// Proteksi Halaman
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'owner') {
    header("Location: ../login.php");
    exit;
}

// Ambil Parameter Filter
$tanggal_awal  = mysqli_real_escape_string($conn, $_GET['tanggal_awal'] ?? '');
$tanggal_akhir = mysqli_real_escape_string($conn, $_GET['tanggal_akhir'] ?? '');

// Logika Query Dasar
$where_clause = "WHERE status='keluar'";
if ($tanggal_awal && $tanggal_akhir) {
    $where_clause .= " AND DATE(waktu_keluar) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'";
}

// Query Data Tabel
$query = "SELECT * FROM kendaraan $where_clause ORDER BY waktu_keluar DESC";
$result = mysqli_query($conn, $query);

// Query Total Pendapatan (Sesuai Filter)
$total_query = mysqli_query($conn, "SELECT SUM(biaya) as total FROM kendaraan $where_clause");
$total_data = mysqli_fetch_assoc($total_query);
$total_pendapatan = $total_data['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Transaksi | Park io</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family: 'Inter', sans-serif; }
        body { background: #f0fafa; color: #333; }

        /* Navbar Konsisten */
        .navbar {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            padding: 15px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 20px rgba(0, 151, 167, 0.05);
            position: sticky; top: 0; z-index: 1000;
        }
        .brand { font-size: 1.2rem; color: #00838f; text-decoration: none; font-weight: bold; }
        .nav-menu a { text-decoration: none; color: #666; font-size: 0.9rem; padding: 8px 16px; border-radius: 10px; transition: 0.3s; }
        .nav-menu a.active { background: #00acc1; color: white; }
        .logout-btn { background: #ff5252 !important; color: white !important; box-shadow: 0 4px 10px rgba(255, 82, 82, 0.2); }

        .container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
        
        /* Card Filter */
        .card-filter {
            background: white;
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
            margin-bottom: 30px;
            border: 1px solid rgba(0, 172, 193, 0.1);
        }
        .filter-grid {
            display: flex;
            gap: 20px;
            align-items: flex-end;
            flex-wrap: wrap;
        }
        .form-group { flex: 1; min-width: 200px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #006064; font-size: 0.85rem; }
        input[type="date"] {
            width: 100%; padding: 10px; border-radius: 10px; border: 1.5px solid #e0f2f1;
            outline: none; background: #f9fdfd;
        }
        .btn-filter {
            background: #00acc1; color: white; border: none; padding: 11px 25px;
            border-radius: 10px; font-weight: 600; cursor: pointer; transition: 0.3s;
        }
        .btn-filter:hover { background: #00838f; }

        /* Table Style */
        .table-container {
            background: white; border-radius: 20px; overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.03); border: 1px solid rgba(0, 172, 193, 0.1);
        }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8fdfd; color: #006064; text-align: left; padding: 18px 20px; font-size: 0.85rem; border-bottom: 2px solid #e0f2f1; }
        td { padding: 15px 20px; border-bottom: 1px solid #f0fafa; font-size: 0.9rem; }
        
        .badge-plat { background: #263238; color: white; padding: 4px 10px; border-radius: 6px; font-family: monospace; }
        
        /* Summary Box */
        .summary-footer {
            margin-top: 30px;
            display: flex;
            justify-content: flex-end;
        }
        .total-box {
            background: linear-gradient(135deg, #00838f 0%, #00acc1 100%);
            color: white; padding: 20px 40px; border-radius: 20px;
            text-align: right; box-shadow: 0 10px 20px rgba(0, 172, 193, 0.2);
        }
        .total-box small { opacity: 0.8; font-size: 0.8rem; text-transform: uppercase; }
        .total-box h3 { font-size: 1.8rem; margin-top: 5px; }

        @media print { .navbar, .card-filter, .btn-filter { display: none; } }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="dashboard.php" class="brand"> <strong> Park io</strong></a>
        <div class="nav-menu">
            <a href="dashboard.php">Dashboard</a>
            <a href="rekap_transaksi.php" class="active">Rekap Transaksi</a>
            <a href="../logout.php" class="logout-btn">Logout</a>
        </div>
    </nav>

    <div class="container">
        <h2 style="color: #006064; margin-bottom: 25px;">Rekap Transaksi Parkir</h2>

        <div class="card-filter">
            <form method="GET">
                <div class="filter-grid">
                    <div class="form-group">
                        <label>Tanggal Awal</label>
                        <input type="date" name="tanggal_awal" value="<?= $tanggal_awal ?>">
                    </div>
                    <div class="form-group">
                        <label>Tanggal Akhir</label>
                        <input type="date" name="tanggal_akhir" value="<?= $tanggal_akhir ?>">
                    </div>
                    <button type="submit" class="btn-filter">🔍 Filter Laporan</button>
                    <button type="button" class="btn-filter" style="background:#455a64" onclick="window.print()">🖨️ Cetak PDF</button>
                </div>
            </form>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Plat Nomor</th>
                        <th>Jenis</th>
                        <th>Waktu Masuk</th>
                        <th>Waktu Keluar</th>
                        <th style="text-align: right;">Biaya</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; while($row=mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><span class="badge-plat"><?= strtoupper($row['plat_nomor']); ?></span></td>
                        <td><?= $row['jenis_kendaraan']; ?></td>
                        <td style="color: #78909c; font-size: 0.85rem;"><?= date("d/m/y H:i", strtotime($row['waktu_masuk'])) ?></td>
                        <td style="color: #00838f; font-size: 0.85rem; font-weight: 600;"><?= date("d/m/y H:i", strtotime($row['waktu_keluar'])) ?></td>
                        <td style="text-align: right; font-weight: bold;">Rp <?= number_format($row['biaya'], 0, ',', '.'); ?></td>
                    </tr>
                    <?php } ?>
                    <?php if(mysqli_num_rows($result) == 0): ?>
                        <tr><td colspan="6" style="text-align:center; padding: 30px; color: #999;">Data tidak ditemukan pada periode ini.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="summary-footer">
            <div class="total-box">
                <small>Total Pendapatan Terfilter</small>
                <h3>Rp <?= number_format($total_pendapatan, 0, ',', '.'); ?></h3>
            </div>
        </div>
    </div>

</body>
</html>
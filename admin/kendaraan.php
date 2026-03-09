<?php
session_start();
include "../config/koneksi.php";

// Cek login & role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// Ambil data kendaraan
$data = mysqli_query($conn, "SELECT * FROM kendaraan ORDER BY waktu_masuk DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Data Kendaraan | Park io</title>
    <style>
        /* Base Reset & Typography */
        * { margin:0; padding:0; box-sizing:border-box; font-family: 'Inter', 'Segoe UI', sans-serif; }
        body { background: #f0fafa; color: #333; }

        /* Navbar Modern */
        .navbar {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            padding: 15px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 20px rgba(0, 151, 167, 0.05);
            position: sticky; top: 0; z-index: 1000;
            border-bottom: 1px solid rgba(0, 172, 193, 0.1);
        }
        .brand { font-size: 1.2rem; color: #00838f; text-decoration: none; font-weight: bold; display: flex; align-items: center; gap: 10px; }
        .nav-menu { display: flex; gap: 15px; align-items: center; }
        .nav-menu a { text-decoration: none; color: #666; font-size: 0.9rem; font-weight: 500; padding: 8px 16px; border-radius: 10px; transition: 0.3s; }
        .nav-menu a:hover { color: #00acc1; background: rgba(0, 172, 193, 0.05); }
        .nav-menu a.active { background: #00acc1; color: white; }

        .logout-btn {
            background: #ff5252;
            color: white !important;
            box-shadow: 0 4px 10px rgba(255, 82, 82, 0.2);
        }
        .logout-btn:hover { background: #e53935 !important; transform: translateY(-2px); }

        /* Content */
        .container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
        
        .header-page { margin-bottom: 30px; }
        .header-page h2 { color: #006064; font-size: 1.8rem; }
        .header-page p { color: #78909c; font-size: 0.9rem; }

        /* Table Design */
        .table-container {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
            border: 1px solid rgba(0, 172, 193, 0.1);
        }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8fdfd; color: #006064; text-align: left; padding: 18px 20px; font-size: 0.85rem; border-bottom: 2px solid #e0f2f1; text-transform: uppercase; letter-spacing: 0.5px; }
        td { padding: 18px 20px; border-bottom: 1px solid #f0fafa; font-size: 0.9rem; color: #555; }
        tr:last-child td { border-bottom: none; }
        tr:hover { background: #f9ffff; }

        /* Plat Nomor Badge */
        .plat-badge {
            background: #333;
            color: white;
            padding: 4px 12px;
            border-radius: 6px;
            font-family: 'Courier New', Courier, monospace;
            font-weight: bold;
            letter-spacing: 1px;
            font-size: 0.85rem;
        }

        /* Jenis Kendaraan Badge */
        .type-badge {
            padding: 4px 10px;
            border-radius: 8px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .type-motor { background: #e1f5fe; color: #0288d1; }
        .type-mobil { background: #ede7f6; color: #5e35b1; }

        .price-text { font-weight: 700; color: #00838f; }
        .status-null { color: #ccc; font-style: italic; }

        @media (max-width: 800px) {
            .navbar { padding: 15px 20px; flex-direction: column; gap: 10px; }
            .nav-menu { flex-wrap: wrap; justify-content: center; }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="brand">
            <span></span> <strong>Park io</strong>
        </div>
        <div class="nav-menu">
            <a href="dashboard.php">Dashboard</a>
            <a href="user.php">User</a>
            <a href="area.php">Area Parkir</a>
            <a href="tarif.php">Tarif</a>
            <a href="kendaraan.php" class="active">Kendaraan</a>
            <a href="../logout.php" class="logout-btn">Logout</a>
        </div>
    </nav>

    <div class="container">
        <div class="header-page">
            <h2>Master Data Kendaraan</h2>
            <p>Riwayat dan status seluruh kendaraan yang parkir di sistem.</p>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Plat Nomor</th>
                        <th>Jenis</th>
                        <th>Waktu Masuk</th>
                        <th>Waktu Keluar</th>
                        <th>Biaya Akhir</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($k = mysqli_fetch_assoc($data)) { 
                        $typeClass = (strtolower($k['jenis_kendaraan']) == 'motor') ? 'type-motor' : 'type-mobil';
                    ?>
                    <tr>
                        <td><span class="plat-badge"><?= htmlspecialchars($k['plat_nomor']) ?></span></td>
                        <td><span class="type-badge <?= $typeClass ?>"><?= strtoupper($k['jenis_kendaraan']) ?></span></td>
                        <td><?= date("d/m/Y H:i", strtotime($k['waktu_masuk'])) ?></td>
                        <td>
                            <?= $k['waktu_keluar'] ? date("d/m/Y H:i", strtotime($k['waktu_keluar'])) : '<span class="status-null">Masih Parkir</span>' ?>
                        </td>
                        <td class="price-text">
                            <?= $k['biaya'] ? "Rp " . number_format($k['biaya'], 0, ',', '.') : "-" ?>
                        </td>
                    </tr>
                    <?php } ?>
                    
                    <?php if(mysqli_num_rows($data) == 0) : ?>
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 40px; color: #999;">Tidak ada data kendaraan.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
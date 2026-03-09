<?php
session_start();
include "../config/koneksi.php";

// Cek login & role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// Ambil data tarif
$result = mysqli_query($conn, "SELECT * FROM tarif ORDER BY id_tarif ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Tarif | Park io</title>
    <style>
        /* Base Reset & Typography */
        * { margin:0; padding:0; box-sizing:border-box; font-family: 'Inter', 'Segoe UI', sans-serif; }
        
        body { background: #f0fafa; color: #333; }

        /* Navbar Modern (Konsisten) */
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

        /* Logout Button Sesuai Dashboard */
        .logout-btn {
            background: #ff5252;
            color: white !important;
            box-shadow: 0 4px 10px rgba(255, 82, 82, 0.2);
        }
        .logout-btn:hover {
            background: #e53935 !important;
            transform: translateY(-2px);
        }

        /* Main Wrapper */
        .container { max-width: 900px; margin: 50px auto; padding: 0 20px; }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 30px;
        }
        .header-section h2 { color: #006064; font-size: 1.8rem; }
        .header-section p { color: #78909c; font-size: 0.9rem; }

        /* Table Design */
        .table-container {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
            border: 1px solid rgba(0, 172, 193, 0.1);
        }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8fdfd; color: #006064; text-align: left; padding: 18px 25px; font-size: 0.9rem; border-bottom: 2px solid #e0f2f1; }
        td { padding: 18px 25px; border-bottom: 1px solid #f0fafa; font-size: 0.95rem; color: #555; }
        tr:hover { background: #f0fafa; }
        tr:last-child td { border-bottom: none; }

        /* Button Styling */
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s;
            text-decoration: none;
            font-size: 0.85rem;
            display: inline-block;
        }
        .btn-add { background: #00acc1; color: white; box-shadow: 0 4px 12px rgba(0, 172, 193, 0.2); }
        .btn-add:hover { background: #00838f; transform: translateY(-2px); }

        .btn-edit { background: #e0f7fa; color: #00838f; margin-right: 5px; }
        .btn-edit:hover { background: #00acc1; color: white; }
        
        .btn-delete { background: #ffebee; color: #ff5252; }
        .btn-delete:hover { background: #ff5252; color: white; }

        /* Pricing Tag */
        .price-tag {
            font-weight: 700;
            color: #006064;
            background: #e0f2f1;
            padding: 4px 10px;
            border-radius: 8px;
            font-family: 'Courier New', Courier, monospace;
        }

        @media (max-width: 768px) {
            .navbar { padding: 15px 20px; flex-direction: column; gap: 10px; }
            .header-section { flex-direction: column; align-items: flex-start; gap: 15px; }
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
            <a href="tarif.php" class="active">Tarif</a>
            <a href="log.php">Log Aktivitas</a>
            <a href="../logout.php" class="logout-btn">Logout</a>
        </div>
    </nav>

    <div class="container">
        <div class="header-section">
            <div>
                <h2>Manajemen Tarif</h2>
                <p>Atur biaya parkir per jam berdasarkan jenis kendaraan.</p>
            </div>
            <a href="tambah_tarif.php" class="btn btn-add">+ Tambah Tarif Baru</a>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Jenis Kendaraan</th>
                        <th>Tarif / Jam</th>
                        <th style="text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td>#<?php echo $row['id_tarif']; ?></td>
                        <td style="font-weight: 600;"><?php echo htmlspecialchars($row['jenis_kendaraan']); ?></td>
                        <td>
                            <span class="price-tag">
                                Rp <?php echo number_format($row['harga_per_jam'], 0, ",", "."); ?>
                            </span>
                        </td>
                        <td style="text-align: center;">
                            <a href="edit_tarif.php?id=<?php echo $row['id_tarif']; ?>" class="btn btn-edit">Edit</a>
                            <a href="hapus_tarif.php?id=<?php echo $row['id_tarif']; ?>" 
                               class="btn btn-delete" 
                               onclick="return confirm('Yakin ingin menghapus tarif ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
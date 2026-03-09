<?php
session_start();
include "../config/koneksi.php";

// Cek login & role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$result = mysqli_query($conn, "
    SELECT * FROM log_aktivitas 
    ORDER BY waktu DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log Aktivitas | Park io</title>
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

        /* Logout Button Sesuai Tema */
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
        .container { max-width: 1000px; margin: 40px auto; padding: 0 20px; }
        
        .header-page { margin-bottom: 30px; }
        .header-page h2 { color: #006064; font-size: 1.8rem; }
        .header-page p { color: #78909c; font-size: 0.9rem; }

        /* Table Container */
        .table-container {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
            border: 1px solid rgba(0, 172, 193, 0.1);
        }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8fdfd; color: #006064; text-align: left; padding: 18px 20px; font-size: 0.85rem; border-bottom: 2px solid #e0f2f1; text-transform: uppercase; letter-spacing: 0.5px; }
        td { padding: 18px 20px; border-bottom: 1px solid #f0fafa; font-size: 0.9rem; vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        tr:hover { background: #f9ffff; }

        /* Badges (Role) */
        .badge {
            padding: 5px 12px;
            border-radius: 10px;
            font-size: 0.75rem;
            font-weight: 700;
            display: inline-block;
        }
        .badge-admin { background: #ffebee; color: #d32f2f; }
        .badge-petugas { background: #e3f2fd; color: #1976d2; }
        .badge-owner { background: #e8f5e9; color: #2e7d32; }

        /* Activity Text */
        .activity-text { color: #555; font-weight: 500; }
        
        /* Time Styling */
        .time-box {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #999;
            font-size: 0.85rem;
        }
        .time-dot {
            width: 8px;
            height: 8px;
            background: #00acc1;
            border-radius: 50%;
        }

        @media (max-width: 800px) {
            .navbar { padding: 15px 20px; flex-direction: column; gap: 10px; }
            .container { margin-top: 20px; }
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
            <a href="log.php" class="active">Log Aktivitas</a>
            <a href="../logout.php" class="logout-btn">Logout</a>
        </div>
    </nav>

    <div class="container">
        <div class="header-page">
            <h2>Monitoring Aktivitas</h2>
            <p>Jejak audit sistem untuk memantau setiap perubahan data.</p>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th width="80">No</th>
                        <th>User</th>
                        <th>Role</th>
                        <th>Aktivitas</th>
                        <th>Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    while($row = mysqli_fetch_assoc($result)) { 
                        $roleClass = "badge-" . strtolower($row['role']);
                    ?>
                    <tr>
                        <td style="color: #bbb;">#<?= $no++; ?></td>
                        <td style="font-weight: 600; color: #006064;"><?= htmlspecialchars($row['username']); ?></td>
                        <td>
                            <span class="badge <?= $roleClass; ?>">
                                <?= strtoupper($row['role']); ?>
                            </span>
                        </td>
                        <td class="activity-text"><?= htmlspecialchars($row['aktivitas']); ?></td>
                        <td>
                            <div class="time-box">
                                <div class="time-dot"></div>
                                <?= date("d M, H:i", strtotime($row['waktu'])); ?>
                            </div>
                        </td>
                    </tr>
                    <?php } ?>
                    
                    <?php if(mysqli_num_rows($result) == 0) : ?>
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 40px; color: #999;">
                            Belum ada aktivitas tercatat.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
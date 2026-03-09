<?php
session_start();
include "../config/koneksi.php";

// Proteksi Halaman
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'petugas') {
    header("Location: ../login.php");
    exit;
}

/* =========================
   SIMPAN DATA
========================= */
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $plat   = mysqli_real_escape_string($conn, $_POST['plat_nomor']);
    $jenis  = mysqli_real_escape_string($conn, $_POST['jenis_kendaraan']);
    $id_area = intval($_POST['id_area']);

    $cek_area = mysqli_fetch_assoc(mysqli_query($conn, "
        SELECT a.*,
        (SELECT COUNT(*) FROM kendaraan k 
        WHERE k.id_area=a.id_area AND k.status='masuk') AS terisi_real
        FROM area_parkir a
        WHERE a.id_area='$id_area'
    "));

    if ($cek_area['terisi_real'] >= $cek_area['kapasitas']) {
        echo "<script>alert('Area penuh!');</script>";
    } else {
        $insert = mysqli_query($conn, "
            INSERT INTO kendaraan
            (plat_nomor,jenis_kendaraan,waktu_masuk,status,id_area)
            VALUES
            ('$plat','$jenis',NOW(),'masuk','$id_area')
        ");

        if ($insert) {
            $new_id = mysqli_insert_id($conn);
            $username = $_SESSION['username'];

            mysqli_query($conn, "
                INSERT INTO log_aktivitas(username,role,aktivitas)
                VALUES('$username','petugas','Menambahkan kendaraan masuk dengan plat $plat')
            ");

            echo "<script>
            window.open('cetak_struk.php?id=$new_id','struk','width=420,height=600');
            window.location='kendaraan_masuk.php';
            </script>";
            exit;
        }
    }
}

/* =========================
   AMBIL DATA
========================= */
$result = mysqli_query($conn, "
    SELECT kendaraan.*, area_parkir.nama_area
    FROM kendaraan
    JOIN area_parkir ON kendaraan.id_area=area_parkir.id_area
    WHERE status='masuk'
    ORDER BY waktu_masuk DESC
");

$area_list = mysqli_query($conn, "
    SELECT a.*,
    (SELECT COUNT(*) FROM kendaraan k 
    WHERE k.id_area=a.id_area AND k.status='masuk') AS terisi_real
    FROM area_parkir a
");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kendaraan Masuk | Park io</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background: #f0fafa;
            color: #333;
        }

        /* Navbar Identik dengan Halaman Keluar */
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
        }

        .brand {
            font-size: 1.2rem;
            color: #00838f;
            text-decoration: none;
            font-weight: bold;
        }

        .nav-menu a {
            text-decoration: none;
            color: #666;
            font-size: 0.9rem;
            padding: 8px 16px;
            border-radius: 10px;
            transition: 0.3s;
        }

        .nav-menu a.active {
            background: #00acc1;
            color: white;
        }

        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 20px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
            border: 1px solid rgba(0, 172, 193, 0.1);
        }

        h3 {
            color: #006064;
            margin-bottom: 20px;
            font-size: 1.4rem;
        }

        /* Form Styling */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            align-items: end;
        }

        .form-group label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 8px;
            color: #546e7a;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border-radius: 12px;
            border: 1.5px solid #e0f2f1;
            background: #f8fdfd;
            font-size: 0.95rem;
            transition: 0.3s;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #00acc1;
            box-shadow: 0 0 0 4px rgba(0, 172, 193, 0.1);
        }

        button[type="submit"] {
            background: #00acc1;
            border: none;
            color: white;
            padding: 12px;
            border-radius: 12px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
            box-shadow: 0 4px 12px rgba(0, 172, 193, 0.2);
        }

        button[type="submit"]:hover {
            background: #00838f;
            transform: translateY(-2px);
        }

        /* Table Styling Sesuai Halaman Keluar */
        .table-container {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
            border: 1px solid rgba(0, 172, 193, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f8fdfd;
            color: #006064;
            text-align: left;
            padding: 18px 25px;
            font-size: 0.85rem;
            border-bottom: 2px solid #e0f2f1;
            text-transform: uppercase;
        }

        td {
            padding: 18px 25px;
            border-bottom: 1px solid #f0fafa;
            font-size: 0.95rem;
        }

        .badge-plat {
            background: #263238;
            color: white;
            padding: 5px 12px;
            border-radius: 6px;
            font-family: 'Courier New', monospace;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .btn-print {
            background: #e0f7fa;
            color: #006064;
            padding: 8px 15px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-block;
            transition: 0.3s;
        }

        .btn-print:hover {
            background: #b2ebf2;
            color: #00838f;
        }

        @media (max-width: 768px) {
            .navbar { padding: 15px 20px; }
            .form-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <a href="dashboard_petugas.php" class="brand"><strong>Park io</strong></a>
        <div class="nav-menu">
            <a href="dashboard.php">Dashboard</a>
            <a href="kendaraan_masuk.php" class="active">Masuk</a>
            <a href="kendaraan_keluar.php">Keluar</a>
            <a href="../logout.php" style="color: #ff5252;">Logout</a>
        </div>
    </nav>

    <div class="container">
        
        <div class="card">
            <h3>Input Kendaraan Masuk</h3>
            <form method="POST">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Plat Nomor</label>
                        <input type="text" name="plat_nomor" placeholder="B 1234 ABC" required>
                    </div>

                    <div class="form-group">
                        <label>Jenis Kendaraan</label>
                        <select name="jenis_kendaraan">
                            <option>Motor</option>
                            <option>Mobil</option>
                            <option>Lainnya</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Area Parkir</label>
                        <select name="id_area" required>
                            <option value="">-- Pilih Area --</option>
                            <?php while ($a = mysqli_fetch_assoc($area_list)): 
                                $is_full = ($a['terisi_real'] >= $a['kapasitas']);
                            ?>
                                <option value="<?= $a['id_area'] ?>" <?= $is_full ? 'disabled' : '' ?>>
                                    <?= $a['nama_area'] ?> (<?= $a['terisi_real'] ?>/<?= $a['kapasitas'] ?>)
                                    <?= $is_full ? ' - [PENUH]' : '' ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <button type="submit">➕ Daftarkan</button>
                </div>
            </form>
        </div>

        <div class="header-section" style="margin-bottom: 15px;">
            <h3 style="margin-bottom: 5px;">Kendaraan Sedang Parkir</h3>
            <p style="color: #78909c; font-size: 0.9rem;">Daftar kendaraan yang baru saja masuk.</p>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Plat Nomor</th>
                        <th>Jenis</th>
                        <th>Area</th>
                        <th>Waktu Masuk</th>
                        <th style="text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1; 
                    while ($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><span class="badge-plat"><?= strtoupper($row['plat_nomor']) ?></span></td>
                            <td><?= $row['jenis_kendaraan'] ?></td>
                            <td><span style="color: #00acc1; font-weight: 500;"><?= $row['nama_area'] ?></span></td>
                            <td style="color: #78909c;"><?= date("H:i, d M", strtotime($row['waktu_masuk'])) ?></td>
                            <td style="text-align: center;">
                                <a href="#" class="btn-print" onclick="cetakStruk(<?= $row['id_kendaraan'] ?>)">
                                    🖨️ Cetak Struk
                                </a>
                            </td>
                        </tr>
                    <?php } ?>
                    <?php if (mysqli_num_rows($result) == 0): ?>
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 40px; color: #999;">
                                Belum ada kendaraan masuk hari ini.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function cetakStruk(id) {
            var width = 400;
            var height = 500;
            var left = (screen.width - width) / 2;
            var top = (screen.height - height) / 2;

            window.open(
                "cetak_struk.php?id=" + id,
                "popupStruk",
                "width=" + width + ",height=" + height + ",top=" + top + ",left=" + left +
                ",toolbar=no,menubar=no,scrollbars=no,resizable=no"
            );
        }
    </script>
</body>
</html>
<?php
session_start();
include "../config/koneksi.php";

// Proteksi Halaman
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'petugas') {
    header("Location: ../login.php");
    exit;
}

// =====================
// PROSES KELUAR & HITUNG
// =====================
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // Ambil data kendaraan
    $data = mysqli_query($conn, "SELECT * FROM kendaraan WHERE id_kendaraan='$id' AND status='masuk'");
    $row = mysqli_fetch_assoc($data);

    if ($row) {
        $waktu_masuk = strtotime($row['waktu_masuk']);
        $waktu_sekarang = time();

        // Hitung durasi dalam jam (pembulatan ke atas)
        $durasi_detik = $waktu_sekarang - $waktu_masuk;
        $durasi = ceil($durasi_detik / 3600);
        if ($durasi < 1)
            $durasi = 1;

        // Ambil tarif
        $jenis = $row['jenis_kendaraan'];
        $tarif_query = mysqli_query($conn, "SELECT harga_per_jam FROM tarif WHERE jenis_kendaraan='$jenis'");
        $tarif_data = mysqli_fetch_assoc($tarif_query);
        $tarif = $tarif_data['harga_per_jam'] ?? 0;

        $total = $durasi * $tarif;

        // Update database
        mysqli_query($conn, "UPDATE kendaraan SET 
                             waktu_keluar = NOW(), 
                             status = 'keluar', 
                             biaya = '$total' 
                             WHERE id_kendaraan='$id'");

        // Log Aktivitas
        $username = $_SESSION['username'];
        mysqli_query($conn, "INSERT INTO log_aktivitas (username, role, aktivitas) 
                             VALUES ('$username', 'petugas', 'Proses keluar kendaraan $row[plat_nomor] - Total: Rp $total')");

        header("Location: struk_keluar.php?id=$id");
        exit;
    }
}

// Ambil kendaraan yang masih parkir
$result = mysqli_query($conn, "SELECT * FROM kendaraan WHERE status='masuk' ORDER BY waktu_masuk ASC");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kendaraan Keluar | Park io</title>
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

        /* Navbar Sesuai Dashboard */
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

        .header-section {
            margin-bottom: 30px;
        }

        .header-section h2 {
            color: #006064;
            font-size: 1.8rem;
        }

        .header-section p {
            color: #78909c;
        }

        /* Table Styling */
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

        tr:hover {
            background: #f9ffff;
        }

        /* Action Button */
        .btn-keluar {
            background: #ff9800;
            color: white;
            padding: 10px 20px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.85rem;
            display: inline-block;
            transition: 0.3s;
            box-shadow: 0 4px 12px rgba(255, 152, 0, 0.2);
        }

        .btn-keluar:hover {
            background: #f57c00;
            transform: translateY(-2px);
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

        @media (max-width: 768px) {
            .navbar {
                padding: 15px 20px;
            }

            th,
            td {
                padding: 12px;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <a href="dashboard_petugas.php" class="brand"> <strong>Park io</strong></a>
        <div class="nav-menu">
            <a href="dashboard.php">Dashboard</a>
            <a href="kendaraan_masuk.php">Masuk</a>
            <a href="kendaraan_keluar.php" class="active">Keluar</a>
            <a href="../logout.php" style="color: #ff5252;">Logout</a>
        </div>
    </nav>

    <div class="container">
        <div class="header-section">
            <h2>Kendaraan Aktif</h2>
            <p>Daftar kendaraan yang masih berada di dalam area parkir.</p>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Plat Nomor</th>
                        <th>Jenis</th>
                        <th>Waktu Masuk</th>
                        <th style="text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><span class="badge-plat"><?= strtoupper($row['plat_nomor']); ?></span></td>
                            <td><?= $row['jenis_kendaraan']; ?></td>
                            <td style="color: #78909c;"><?= date("d M Y, H:i", strtotime($row['waktu_masuk'])); ?></td>
                            <td style="text-align: center;">
                                <a href="#" class="btn-keluar" onclick="return prosesKeluar(<?= $row['id_kendaraan']; ?>)">
                                    💳 Proses Keluar
                                </a>
                            </td>
                        </tr>
                    <?php } ?>
                    <?php if (mysqli_num_rows($result) == 0): ?>
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 40px; color: #999;">
                                Tidak ada kendaraan di area parkir.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
<script>

    function prosesKeluar(id) {

        if (confirm("Proses pembayaran dan keluarkan kendaraan ini?")) {

            fetch("proses_keluar.php?id=" + id)
                .then(response => response.text())
                .then(data => {

                    cetakStruk(id);

                    // reload setelah popup muncul
                    setTimeout(function () {
                        location.reload();
                    }, 1500);

                });

        }

        return false;

    }
    function cetakStruk(id) {

        var width = 300;
        var height = 400;

        var left = (screen.width - width) / 2;
        var top = (screen.height - height) / 2;

        window.open(
            "struk_keluar.php?id=" + id,
            "popupStruk",
            "width=" + width + ",height=" + height + ",top=" + top + ",left=" + left
        );

    }
</script>

</html>
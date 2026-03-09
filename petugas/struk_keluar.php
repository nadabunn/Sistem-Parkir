<?php
include "../config/koneksi.php";

$id = mysqli_real_escape_string($conn, $_GET['id']);

// Ambil data kendaraan dan hitung selisih waktu secara langsung di query
$data = mysqli_query($conn, "
    SELECT *, 
    TIMESTAMPDIFF(HOUR, waktu_masuk, waktu_keluar) AS durasi_jam,
    TIMESTAMPDIFF(MINUTE, waktu_masuk, waktu_keluar) % 60 AS durasi_menit
    FROM kendaraan 
    WHERE id_kendaraan='$id'
");

$row = mysqli_fetch_assoc($data);

if (!$row) {
    echo "Data transaksi tidak ditemukan.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Struk Pembayaran - <?= $row['plat_nomor']; ?></title>
    <style>
        /* Standar Printer Thermal */
        @page {
            size: 58mm auto;
            margin: 0;
        }

        body {
            font-family: 'Courier New', Courier, monospace;
            width: 58mm;
            margin: auto;
            padding: 10px;
            font-size: 12px;
            color: #000;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .header {
            margin-bottom: 10px;
        }

        .header h3 {
            margin: 0;
            font-size: 16px;
        }

        .separator {
            border-top: 1px dashed #000;
            margin: 8px 0;
        }

        .row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 3px;
        }

        .total-box {
            margin-top: 10px;
            padding: 5px 0;
            font-weight: bold;
            font-size: 14px;
        }

        .footer {
            margin-top: 15px;
            font-size: 10px;
        }

        /* Sembunyikan tombol saat print */
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>

    <div class="header text-center">
        <h3>Park io</h3>
        <p style="margin: 2px 0; font-size: 10px;">Struk Pembayaran Parkir</p>
    </div>

    <div class="separator"></div>

    <div class="row">
        <span>ID Trans:</span>
        <span>#<?= $row['id_kendaraan']; ?></span>
    </div>
    <div class="row">
        <span>Plat:</span>
        <span style="font-weight: bold;"><?= strtoupper($row['plat_nomor']); ?></span>
    </div>
    <div class="row">
        <span>Jenis:</span>
        <span><?= $row['jenis_kendaraan']; ?></span>
    </div>

    <div class="separator"></div>

    <div class="row">
        <span>Masuk:</span>
        <span><?= date("d/m H:i", strtotime($row['waktu_masuk'])); ?></span>
    </div>
    <div class="row">
        <span>Keluar:</span>
        <span>
            <?= $row['waktu_keluar'] ? date("d/m H:i", strtotime($row['waktu_keluar'])) : "-" ?>
        </span>
    </div>
    <div class="row">
        <span>Durasi:</span>
        <span>
            <?php
            $jam = $row['durasi_jam'] <= 0 ? 1 : $row['durasi_jam'];
            echo $jam . " Jam " . $row['durasi_menit'] . " Menit";
            ?>
        </span>
    </div>

    <div class="separator"></div>

    <div class="total-box">
        <div class="row">
            <span>TOTAL:</span>
            <span>Rp <?= number_format($row['biaya'], 0, ',', '.'); ?></span>
        </div>
    </div>

    <div class="separator"></div>

    <div class="footer text-center">
        <p>Lunas - Simpan sebagai bukti</p>
        <p>Terima Kasih Atas Kunjungan Anda</p>
        <p><?= date("Y-m-d H:i:s"); ?></p>
    </div>

    <div class="no-print" style="margin-top: 20px; text-align: center;">
        <button onclick="cetakDanTutup()">Cetak Lagi</button>
        <button onclick="kembali()">Kembali</button>
    </div>

    <script>
        function kembali() {
            if (window.opener) {
                window.opener.location.reload();
            }
            window.close();
        }

        function cetakDanTutup() {

            window.print();

            setTimeout(function () {
                if (window.opener) {
                    window.opener.location.reload();
                }
                window.close();
            }, 500);

        }
    </script>
</body>

</html>
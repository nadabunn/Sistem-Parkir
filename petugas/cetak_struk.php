<?php
include "../config/koneksi.php";

// Ambil ID dan pastikan aman
$id = mysqli_real_escape_string($conn, $_GET['id']);

$data = mysqli_query($conn, "
    SELECT kendaraan.*, area_parkir.nama_area 
    FROM kendaraan 
    JOIN area_parkir ON kendaraan.id_area = area_parkir.id_area 
    WHERE kendaraan.id_kendaraan='$id'
");

$row = mysqli_fetch_assoc($data);

// Jika data tidak ditemukan
if (!$row) {
    echo "Data tidak ditemukan!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Struk - <?= $row['plat_nomor']; ?></title>
    <style>
        /* Pengaturan Kertas Thermal (58mm atau 80mm) */
        @page {
            size: 58mm auto;
            margin: 0;
        }
        body {
            font-family: 'Courier New', Courier, monospace;
            width: 58mm; /* Standar printer thermal kecil */
            margin: auto;
            padding: 10px;
            background: #fff;
            color: #000;
            font-size: 12px;
        }
        .struk {
            text-align: left;
        }
        .header {
            text-align: center;
            margin-bottom: 10px;
        }
        .header h3 {
            margin: 0;
            font-size: 16px;
            text-transform: uppercase;
        }
        .header p {
            margin: 2px 0;
            font-size: 10px;
        }
        .separator {
            border-top: 1px dashed #000;
            margin: 10px 0;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 4px;
        }
        .label {
            font-weight: bold;
        }
        .barcode {
            text-align: center;
            margin: 15px 0;
        }
        .barcode-img {
            width: 100%;
            height: 40px;
            background: linear-gradient(90deg, #000 5%, transparent 5%, transparent 10%, #000 10%, #000 15%, transparent 15%, transparent 25%, #000 25%, #000 40%, transparent 40%, transparent 50%, #000 50%, #000 60%, transparent 60%, transparent 65%, #000 65%, #000 80%, transparent 80%, transparent 85%, #000 85%, #000 100%);
        }
        .footer {
            text-align: center;
            font-size: 10px;
            margin-top: 10px;
        }
        
        /* Hilangkan elemen saat print */
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="printStruk()">

<div class="struk">
    <div class="header">
        <h3>Park io</h3>
        <p>Gedung UKK Pusat - Bandung</p>
        <p>Telp: (021) 12345678</p>
    </div>

    <div class="separator"></div>

    <div class="detail-row">
        <span>TANGGAL:</span>
        <span><?= date("d/m/Y", strtotime($row['waktu_masuk'])); ?></span>
    </div>
    <div class="detail-row">
        <span>JAM:</span>
        <span><?= date("H:i:s", strtotime($row['waktu_masuk'])); ?></span>
    </div>

    <div class="separator"></div>

    <div class="detail-row">
        <span class="label">PLAT  :</span>
        <span><?= strtoupper($row['plat_nomor']); ?></span>
    </div>
    <div class="detail-row">
        <span class="label">JENIS :</span>
        <span><?= strtoupper($row['jenis_kendaraan']); ?></span>
    </div>
    <div class="detail-row">
        <span class="label">AREA  :</span>
        <span><?= $row['nama_area']; ?></span>
    </div>

    <div class="barcode">
        <div class="barcode-img"></div>
        <span style="font-size: 10px;"><?= $row['id_kendaraan'] . date("dmY", strtotime($row['waktu_masuk'])); ?></span>
    </div>

    <div class="separator"></div>

    <div class="footer">
        <p>SIMPAN STRUK INI</p>
        <p>Jangan meninggalkan barang berharga di dalam kendaraan.</p>
        <br>
        <strong>TERIMA KASIH</strong>
    </div>
</div>

<div class="no-print" style="margin-top: 20px; text-align: center;">
    <button onclick="window.print()">Cetak Lagi</button>
    <button onclick="kembali()">Kembali</button>
</div>

<script>
    function kembali() {
        window.close();
    }
</script>

</body>
</html>
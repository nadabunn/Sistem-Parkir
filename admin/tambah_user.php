<?php
session_start();
include "../config/koneksi.php";

// Cek login & role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

if (isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = mysqli_real_escape_string($conn, $_POST['role']);

    // Sesuaikan jumlah kolom dengan struktur tabel users Anda
    // Menggunakan kolom spesifik agar lebih aman daripada INSERT INTO VALUES tanpa definisi kolom
    $query = "INSERT INTO users (nama, username, password, role) VALUES ('$nama', '$username', '$password', '$role')";
    
    if (mysqli_query($conn, $query)) {
        header("Location: user.php?pesan=tambah_berhasil");
        exit;
    } else {
        $error = "Gagal menambah user: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah User Baru | Park io</title>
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

        .logout-btn {
            background: #ff5252;
            color: white !important;
            box-shadow: 0 4px 10px rgba(255, 82, 82, 0.2);
        }
        .logout-btn:hover { background: #e53935 !important; transform: translateY(-2px); }

        /* Container & Card */
        .container { max-width: 500px; margin: 50px auto; padding: 0 20px; }
        
        .card {
            background: white;
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 15px 35px rgba(0, 131, 143, 0.05);
            border: 1px solid rgba(0, 172, 193, 0.1);
        }

        .card-header { margin-bottom: 25px; text-align: center; }
        .card-header .icon-box { 
            font-size: 2.5rem; 
            background: #e0f7fa; 
            width: 70px; height: 70px; 
            line-height: 70px; 
            border-radius: 20px; 
            margin: 0 auto 15px;
            display: block;
        }
        .card-header h2 { color: #006064; font-size: 1.5rem; }

        /* Form Elements */
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; margin-bottom: 8px; color: #006064; font-weight: 600; font-size: 0.85rem; text-transform: uppercase; }
        
        input, select {
            width: 100%;
            padding: 12px 16px;
            border-radius: 12px;
            border: 1.5px solid #e0f2f1;
            background: #f9fdfd;
            font-size: 0.95rem;
            outline: none;
            transition: 0.3s;
        }
        input:focus, select:focus { border-color: #00acc1; box-shadow: 0 0 0 4px rgba(0, 172, 193, 0.1); }

        .btn-group { display: flex; gap: 12px; margin-top: 30px; }
        
        .btn {
            flex: 1;
            padding: 14px;
            border: none;
            border-radius: 14px;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.95rem;
            transition: 0.3s;
            text-align: center;
            text-decoration: none;
        }
        .btn-simpan { background: #00acc1; color: white; box-shadow: 0 4px 12px rgba(0, 172, 193, 0.2); }
        .btn-simpan:hover { background: #00838f; transform: translateY(-2px); }
        
        .btn-back { background: #f1f5f9; color: #64748b; }
        .btn-back:hover { background: #e2e8f0; }

        @media (max-width: 600px) {
            .navbar { padding: 15px 20px; flex-direction: column; gap: 10px; }
            .btn-group { flex-direction: column; }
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
            <a href="user.php" class="active">User</a>
            <a href="area.php">Area Parkir</a>
            <a href="tarif.php">Tarif</a>
            <a href="log.php">Log Aktivitas</a>
            <a href="../logout.php" class="logout-btn">Logout</a>
        </div>
    </nav>

    <div class="container">
        <div class="card">
            <div class="card-header">
                <span class="icon-box">➕</span>
                <h2>Tambah User Baru</h2>
            </div>

            <form method="POST">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" placeholder="Buat username unik" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="••••••••" required>
                </div>

                <div class="form-group">
                    <label>Hak Akses (Role)</label>
                    <select name="role" required>
                        <option value="" disabled selected>Pilih role...</option>
                        <option value="petugas">Petugas</option>
                        <option value="owner">Owner</option>
                    </select>
                </div>

                <div class="btn-group">
                    <a href="user.php" class="btn btn-back">Batal</a>
                    <button type="submit" name="simpan" class="btn btn-simpan">Simpan User</button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>
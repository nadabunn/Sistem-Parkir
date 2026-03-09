<?php
session_start();
include "../config/koneksi.php";

// Cek login & role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    header("Location: user.php");
    exit;
}

// Ambil data user
$query_user = mysqli_query($conn, "SELECT * FROM users WHERE id_user='$id'");
$user = mysqli_fetch_assoc($query_user);

if (!$user) {
    echo "<script>alert('User tidak ditemukan!'); window.location='user.php';</script>";
    exit;
}

// Proses Update
if (isset($_POST['update'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $role     = mysqli_real_escape_string($conn, $_POST['role']);
    $password = $_POST['password'];

    if (!empty($password)) {
        $pass_hashed = password_hash($password, PASSWORD_DEFAULT);
        $sql = "UPDATE users SET username='$username', role='$role', password='$pass_hashed' WHERE id_user='$id'";
    } else {
        $sql = "UPDATE users SET username='$username', role='$role' WHERE id_user='$id'";
    }

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Data user berhasil diperbarui!'); window.location='user.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User | Park io</title>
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
        .container { max-width: 500px; margin: 60px auto; padding: 0 20px; }
        
        .card {
            background: white;
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 15px 35px rgba(0, 131, 143, 0.05);
            border: 1px solid rgba(0, 172, 193, 0.1);
        }

        .card-header { margin-bottom: 30px; text-align: center; }
        .card-header .icon-user { 
            font-size: 3rem; 
            background: #e0f7fa; 
            width: 80px; height: 80px; 
            line-height: 80px; 
            border-radius: 50%; 
            margin: 0 auto 15px;
            display: block;
        }
        .card-header h2 { color: #006064; font-size: 1.6rem; }

        /* Form Elements */
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; color: #006064; font-weight: 600; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px; }
        
        input, select {
            width: 100%;
            padding: 14px 18px;
            border-radius: 14px;
            border: 1.5px solid #e0f2f1;
            background: #f9fdfd;
            font-size: 1rem;
            outline: none;
            transition: 0.3s;
        }
        input:focus, select:focus { border-color: #00acc1; box-shadow: 0 0 0 4px rgba(0, 172, 193, 0.1); }

        .helper-text { font-size: 0.75rem; color: #999; margin-top: 5px; }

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
        .btn-update { background: #00acc1; color: white; }
        .btn-update:hover { background: #00838f; transform: translateY(-2px); }
        
        .btn-cancel { background: #f1f5f9; color: #64748b; }
        .btn-cancel:hover { background: #e2e8f0; }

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
                <span class="icon-user">👤</span>
                <h2>Edit Pengguna</h2>
                <p style="color: #999; font-size: 0.8rem;">ID User: #<?= $user['id_user']; ?></p>
            </div>

            <form method="POST">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" value="<?= htmlspecialchars($user['username']); ?>" required>
                </div>

                <div class="form-group">
                    <label>Role / Hak Akses</label>
                    <select name="role" required>
                        <option value="admin" <?= $user['role']=='admin' ? 'selected' : '' ?>>Admin</option>
                        <option value="petugas" <?= $user['role']=='petugas' ? 'selected' : '' ?>>Petugas</option>
                        <option value="owner" <?= $user['role']=='owner' ? 'selected' : '' ?>>Owner</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Password Baru</label>
                    <input type="password" name="password" placeholder="••••••••">
                    <p class="helper-text">* Biarkan kosong jika tidak ingin mengganti password.</p>
                </div>

                <div class="btn-group">
                    <a href="user.php" class="btn btn-cancel">Batal</a>
                    <button type="submit" name="update" class="btn btn-update">Update Data</button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>
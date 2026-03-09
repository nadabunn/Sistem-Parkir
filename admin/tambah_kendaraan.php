<?php
session_start();
include "../config/koneksi.php";

// Cek login & role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// =====================
// PROSES TAMBAH USER
// =====================
if(isset($_POST['tambah'])){
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $role     = mysqli_real_escape_string($conn, $_POST['role']);

    // enkripsi password
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    mysqli_query($conn, "INSERT INTO user (username, password, role)
                         VALUES ('$username', '$password_hash', '$role')");

    header("Location: manajemen_user.php");
    exit;
}

// Ambil data user
$result = mysqli_query($conn, "SELECT * FROM user ORDER BY id_user ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen User | Park io</title>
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

        /* Main Wrapper */
        .container { max-width: 1000px; margin: 40px auto; padding: 0 20px; }
        
        .header-section { margin-bottom: 30px; }
        .header-section h2 { color: #006064; font-size: 1.8rem; }
        .header-section p { color: #78909c; font-size: 0.9rem; }

        /* Form Tambah (Inline Card) */
        .form-card {
            background: white;
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
            border: 1px solid rgba(0, 172, 193, 0.1);
            margin-bottom: 30px;
        }

        .form-card form { display: flex; gap: 15px; align-items: center; flex-wrap: wrap; }
        
        input, select {
            flex: 1;
            min-width: 180px;
            padding: 12px 16px;
            border-radius: 12px;
            border: 1.5px solid #e0f2f1;
            background: #f9fdfd;
            font-size: 0.9rem;
            outline: none;
            transition: 0.3s;
        }
        input:focus, select:focus { border-color: #00acc1; box-shadow: 0 0 0 4px rgba(0, 172, 193, 0.1); }

        .btn-tambah {
            background: #00acc1;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }
        .btn-tambah:hover { background: #00838f; transform: translateY(-2px); }

        /* Table Container */
        .table-container {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
            border: 1px solid rgba(0, 172, 193, 0.1);
        }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8fdfd; color: #006064; text-align: left; padding: 18px 25px; font-size: 0.85rem; border-bottom: 2px solid #e0f2f1; text-transform: uppercase; letter-spacing: 0.5px; }
        td { padding: 18px 25px; border-bottom: 1px solid #f0fafa; font-size: 0.95rem; color: #555; }
        tr:last-child td { border-bottom: none; }
        tr:hover { background: #f9ffff; }

        /* Badges */
        .badge {
            padding: 4px 12px;
            border-radius: 8px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
        }
        .role-admin { background: #e0f2f1; color: #00897b; }
        .role-petugas { background: #e3f2fd; color: #1e88e5; }
        .role-owner { background: #f3e5f5; color: #8e24aa; }

        /* Action Buttons */
        .btn-action {
            padding: 8px 16px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            transition: 0.2s;
            display: inline-block;
        }
        .btn-edit { background: #fff9c4; color: #fbc02d; margin-right: 5px; }
        .btn-edit:hover { background: #fbc02d; color: white; }
        .btn-hapus { background: #ffebee; color: #ef5350; }
        .btn-hapus:hover { background: #ef5350; color: white; }

        @media (max-width: 768px) {
            .navbar { padding: 15px 20px; flex-direction: column; gap: 10px; }
            .form-card form { flex-direction: column; align-items: stretch; }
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
            <a href="manajemen_user.php" class="active">User</a>
            <a href="area.php">Area Parkir</a>
            <a href="tarif.php">Tarif</a>
            <a href="log.php">Log Aktivitas</a>
            <a href="../logout.php" class="logout-btn">Logout</a>
        </div>
    </nav>

    <div class="container">
        <div class="header-section">
            <h2>Manajemen User</h2>
            <p>Kelola akses akun admin, petugas, dan owner sistem.</p>
        </div>

        <div class="form-card">
            <form method="POST">
                <input type="text" name="username" placeholder="Username Baru" required>
                <input type="password" name="password" placeholder="Password" required>
                <select name="role" required>
                    <option value="">Pilih Role</option>
                    <option value="admin">Admin</option>
                    <option value="petugas">Petugas</option>
                    <option value="owner">Owner</option>
                </select>
                <button type="submit" name="tambah" class="btn-tambah">+ Tambah User</button>
            </form>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th width="80">ID</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th style="text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)){ ?>
                    <tr>
                        <td style="color: #ccc;">#<?= $row['id_user']; ?></td>
                        <td style="font-weight: 600; color: #006064;"><?= htmlspecialchars($row['username']); ?></td>
                        <td>
                            <span class="badge role-<?= $row['role']; ?>">
                                <?= $row['role']; ?>
                            </span>
                        </td>
                        <td style="text-align: center;">
                            <a href="edit_user.php?id=<?= $row['id_user']; ?>" class="btn-action btn-edit">Edit</a>
                            <a href="hapus_user.php?id=<?= $row['id_user']; ?>" class="btn-action btn-hapus"
                               onclick="return confirm('Yakin hapus user ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
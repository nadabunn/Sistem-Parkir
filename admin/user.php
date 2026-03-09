<?php
session_start();
include "../config/koneksi.php";

// Cek login & role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// ==========================
// PROSES TAMBAH USER
// ==========================
if (isset($_POST['simpan'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role     = $_POST['role'];

    $query = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')";

    if(mysqli_query($conn, $query)){
        echo "<script>alert('User berhasil ditambahkan!'); window.location='user.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// Ambil data user
$result = mysqli_query($conn, "SELECT * FROM users ORDER BY id_user DESC");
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

        /* Navbar Modern (Sesuai Dashboard) */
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

        /* Content */
        .container { max-width: 1100px; margin: 40px auto; padding: 0 20px; }
        
        .header-page { margin-bottom: 30px; }
        .header-page h2 { color: #006064; font-size: 1.8rem; }

        /* Form Box Minimalis */
        .form-box {
            background: white;
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
            margin-bottom: 30px;
            border: 1px solid rgba(0, 172, 193, 0.1);
        }
        .form-inline { display: grid; grid-template-columns: 1fr 1fr 1fr auto; gap: 15px; }
        
        input, select {
            padding: 12px 15px;
            border-radius: 12px;
            border: 1.5px solid #e0f2f1;
            background: #f9fdfd;
            font-size: 0.9rem;
            outline: none;
            transition: 0.3s;
        }
        input:focus, select:focus { border-color: #00acc1; box-shadow: 0 0 0 4px rgba(0, 172, 193, 0.1); }

        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s;
            text-decoration: none;
            font-size: 0.9rem;
            display: inline-block;
            text-align: center;
        }
        .btn-add { background: #00acc1; color: white; }
        .btn-add:hover { background: #00838f; transform: translateY(-2px); }
        
        .btn-edit { background: #e0f7fa; color: #00838f; margin-right: 5px; }
        .btn-edit:hover { background: #00acc1; color: white; }
        
        .btn-delete { background: #ffebee; color: #ff5252; }
        .btn-delete:hover { background: #ff5252; color: white; }

        /* Table Design */
        .table-container {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
            border: 1px solid rgba(0, 172, 193, 0.1);
        }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8fdfd; color: #006064; text-align: left; padding: 18px 20px; font-size: 0.9rem; border-bottom: 2px solid #e0f2f1; }
        td { padding: 18px 20px; border-bottom: 1px solid #f0fafa; font-size: 0.9rem; color: #555; }
        tr:last-child td { border-bottom: none; }
        tr:hover { background: #f0fafa; }

        .role-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
        }
        .role-admin { background: #e3f2fd; color: #1976d2; }
        .role-petugas { background: #f1f8e9; color: #689f38; }
        .role-owner { background: #fff3e0; color: #ef6c00; }

        @media (max-width: 800px) {
            .form-inline { grid-template-columns: 1fr; }
            .navbar { padding: 15px 20px; flex-direction: column; gap: 10px; }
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
        <div class="header-page">
            <h2>Manajemen User</h2>
            <p style="color: #78909c; font-size: 0.9rem;">Tambah dan kelola hak akses pengguna sistem.</p>
        </div>

        <div class="form-box">
            <form method="POST" class="form-inline">
                <input type="text" name="username" placeholder="Username Baru" required>
                <input type="password" name="password" placeholder="Password" required>

                <select name="role" required>
                    <option value="">Pilih Role</option>
                    <option value="admin">Admin</option>
                    <option value="petugas">Petugas</option>
                    <option value="owner">Owner</option>
                </select>

                <button type="submit" name="simpan" class="btn btn-add">
                    + Simpan User
                </button>
            </form>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th style="text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($user = mysqli_fetch_assoc($result)) { 
                        $roleClass = 'role-' . strtolower($user['role']);
                    ?>
                    <tr>
                        <td>#<?= $user['id_user']; ?></td>
                        <td style="font-weight: 600; color: #006064;"><?= htmlspecialchars($user['username']); ?></td>
                        <td><span class="role-badge <?= $roleClass; ?>"><?= strtoupper($user['role']); ?></span></td>
                        <td style="text-align: center;">
                            <a href="edit_user.php?id=<?= $user['id_user']; ?>" class="btn btn-edit">Edit</a>
                            <a href="hapus_user.php?id=<?= $user['id_user']; ?>" 
                               class="btn btn-delete"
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
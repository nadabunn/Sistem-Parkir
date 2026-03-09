<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Park io </title>
    <style>
        /* Base Reset & Typography */
        * { margin:0; padding:0; box-sizing:border-box; font-family: 'Inter', 'Segoe UI', sans-serif; }

        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            /* Gradasi Tropis yang konsisten dengan tema Dashboard */
            background: linear-gradient(135deg, #bdd0d2 0%, #a8e3eb 50%, #547c81 100%);
            overflow: hidden;
            position: relative;
        }

        /* Dekorasi Lingkaran Halus */
        body::before {
            content: "";
            position: absolute;
            width: 400px;
            height: 400px;
            background: rgba(255, 255, 255, 0.4);
            border-radius: 50%;
            top: -150px;
            left: -150px;
            z-index: 1;
        }

        .container {
            display: flex;
            width: 850px;
            height: 500px;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px);
            border-radius: 30px;
            box-shadow: 0 25px 50px rgba(0, 131, 143, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.5);
            overflow: hidden;
            z-index: 10;
        }

        /* Sisi Kiri: Visual Identity */
        .left {
            flex: 1;
            background: linear-gradient(135deg, #467177, #71c2ca);
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 50px;
            color: white;
            position: relative;
        }

        .left h1 {
            font-size: 2.8rem;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 20px;
        }

        .left p {
            font-size: 1.1rem;
            opacity: 0.9;
            font-weight: 300;
            line-height: 1.6;
        }

        .logo-icon {
            font-size: 3rem;
            margin-bottom: 20px;
        }

        /* Sisi Kanan: Form Login */
        .right {
            flex: 1.2;
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: white;
        }

        .right h2 {
            color: #006064;
            font-size: 1.8rem;
            margin-bottom: 8px;
        }

        .right .subtitle {
            color: #78909c;
            font-size: 0.9rem;
            margin-bottom: 35px;
        }

        .input-box {
            margin-bottom: 20px;
            position: relative;
        }

        .right input {
            width: 100%;
            padding: 15px 20px;
            border-radius: 15px;
            border: 1.5px solid #e0f2f1;
            background: #f9fdfd;
            font-size: 1rem;
            color: #333;
            transition: 0.3s;
        }

        .right input:focus {
            outline: none;
            border-color: #00acc1;
            background: white;
            box-shadow: 0 0 0 4px rgba(0, 172, 193, 0.1);
        }

        .right button {
            width: 100%;
            padding: 16px;
            border-radius: 15px;
            border: none;
            background: #00acc1;
            color: white;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 15px;
            box-shadow: 0 10px 25px rgba(0, 172, 193, 0.3);
        }

        .right button:hover {
            background: #00838f;
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(0, 172, 193, 0.4);
        }

        /* Link Tambahan */
        .footer-links {
            margin-top: 25px;
            text-align: center;
            font-size: 0.85rem;
            color: #999;
        }

        .footer-links a {
            color: #00acc1;
            text-decoration: none;
            font-weight: 600;
        }

        /* Responsive Mobile */
        @media (max-width: 850px) {
            .container { width: 90%; flex-direction: column; height: auto; }
            .left { padding: 40px; text-align: center; }
            .right { padding: 40px; }
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="left">
            <h1>Park io <br></h1>
            <p>Sistem manajemen parkir cerdas dengan enkripsi data tingkat tinggi untuk keamanan maksimal.</p>
        </div>

        <div class="right">
            <h2>Selamat Datang</h2>
            <p class="subtitle">Silakan masukkan akun admin atau petugas Anda.</p>
            
            <form action="proses_login.php" method="POST">
                <div class="input-box">
                    <input type="text" name="username" placeholder="Username" required>
                </div>
                <div class="input-box">
                    <input type="password" name="password" placeholder="Password" required>
                </div>
                
                <button type="submit" name="login">Masuk Sekarang</button>
            </form>

        </div>
    </div>

</body>
</html>
<?php
include 'config.php';
session_start();

// Jika sudah login, langsung lempar ke index
if(isset($_SESSION['admin'])) { header("Location: index.php"); exit; }

if (isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    // Gunakan mysqli_real_escape_string untuk keamanan tambahan
    $user = mysqli_real_escape_string($conn, $user);
    $pass = mysqli_real_escape_string($conn, $pass);

    $query = "SELECT * FROM users WHERE username='$user' AND password='$pass'";
    $res = mysqli_query($conn, $query);

    if (mysqli_num_rows($res) === 1) {
        $_SESSION['admin'] = true;
        header("Location: index.php");
        exit;
    } else {
        $error = true;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | LibStack Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-blue: #3b82f6;
            --dark-navy: #0f172a;
        }

        body {
            background: radial-gradient(circle at top right, #1e3a8a, #0f172a);
            font-family: 'Plus Jakarta Sans', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            overflow: hidden;
        }

        /* Dekorasi Cahaya Background */
        .glow {
            position: absolute;
            width: 300px;
            height: 300px;
            background: var(--primary-blue);
            filter: blur(120px);
            opacity: 0.2;
            z-index: -1;
        }

        .login-card {
            width: 100%;
            max-width: 400px;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 28px;
            padding: 40px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .brand-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary-blue), #60a5fa);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 30px;
            color: white;
            box-shadow: 0 10px 20px rgba(59, 130, 246, 0.3);
        }

        .form-label {
            color: rgba(255, 255, 255, 0.7);
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
            margin-left: 5px;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 14px;
            padding: 12px 18px;
            color: white;
            transition: 0.3s;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.1);
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.2);
            color: white;
        }

        /* Menghilangkan background putih otomatis saat autocomplete */
        .form-control:-webkit-autofill {
            -webkit-box-shadow: 0 0 0 30px #1e293b inset !important;
            -webkit-text-fill-color: white !important;
        }

        .btn-login {
            background: linear-gradient(135deg, var(--primary-blue), #2563eb);
            border: none;
            border-radius: 14px;
            padding: 14px;
            font-weight: 700;
            color: white;
            margin-top: 10px;
            transition: 0.3s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(59, 130, 246, 0.4);
            color: white;
        }

        .alert-custom {
            background: rgba(244, 63, 94, 0.1);
            border: 1px solid rgba(244, 63, 94, 0.2);
            color: #fb7185;
            border-radius: 12px;
            font-size: 13px;
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="glow" style="top: 10%; left: 10%;"></div>
    <div class="glow" style="bottom: 10%; right: 10%;"></div>

    <div class="container">
        <div class="login-card mx-auto">
            <div class="text-center mb-4">
                <div class="brand-icon">
                    <i class="bi bi-intersect"></i>
                </div>
                <h3 class="fw-800 text-white mb-1">LibStack</h3>
                <p style="color: rgba(255,255,255,0.4); font-size: 14px;">Masukkan kredensial admin Anda</p>
            </div>

            <?php if(isset($error)): ?>
                <div class="alert alert-custom py-2 mb-3">
                    <i class="bi bi-exclamation-circle me-2"></i> Username atau Password salah!
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="admin123" required autocomplete="off">
                </div>
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                <button name="login" class="btn btn-login w-100">
                    Masuk ke Dashboard <i class="bi bi-arrow-right-short ms-1"></i>
                </button>
            </form>
            
            <div class="text-center mt-4">
                <p style="color: rgba(255,255,255,0.3); font-size: 11px;">
                    &copy; 2024 LibStack Management System. <br> All Rights Reserved.
                </p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
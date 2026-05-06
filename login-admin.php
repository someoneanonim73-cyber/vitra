<?php
session_start();

if (
    isset($_SESSION['login'], $_SESSION['admin_logged_in'])
    && $_SESSION['login'] === true
    && $_SESSION['admin_logged_in'] === true
) {
    header('location:admin/dashboard.php');
    exit;
}

if (isset($_POST['tombol'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    include 'koneksi.php';


    $sql  = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $data = mysqli_query($koneksi, $sql);

    if (mysqli_num_rows($data) > 0) {
        session_regenerate_id(true);
        $_SESSION['login'] = true;
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $username;
        header('location:admin/dashboard.php');
        exit;
    } else {
        $_SESSION['error'] = "❌ Username atau password salah";
        header('location:login-admin.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login Admin | Pengaduan Sekolah</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #1e5128 0%, #4e944f 100%);
            min-height: 100 vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            overflow: hidden;
        }

        /* Elemen hiasan di latar belakang */
        .bg-circle {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            z-index: -1;
            animation: float 6s infinite ease-in-out;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-20px);
            }
        }

        .login-card {
            width: 100%;
            max-width: 400px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            transition: all 0.3s ease-in-out;
        }

        .login-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2) !important;
        }

        .login-title {
            font-weight: 700;
            color: #1e5128;
            letter-spacing: 1px;
        }

        .input-group-text {
            background: transparent;
            border-right: none;
            color: #4e944f;
        }

        .form-control {
            border-left: none;
            padding: 12px;
        }

        .form-control:focus {
            box-shadow: none;
            border-color: #dee2e6;
        }

        .btn-login {
            background: linear-gradient(to right, #1e5128, #4e944f);
            color: white;
            border: none;
            padding: 12px;
            font-weight: 600;
            border-radius: 10px;
            transition: 0.3s;
        }

        .btn-login:hover {
            opacity: 0.9;
            transform: scale(1.02);
            color: white;
        }

        .alert {
            font-size: 0.85rem;
            border-radius: 10px;
        }
    </style>
</head>

<body>

    <div class="bg-circle" style="width: 300px; height: 300px; top: -50px; left: -50px;"></div>
    <div class="bg-circle" style="width: 200px; height: 200px; bottom: -50px; right: -50px; animation-delay: 2s;"></div>

    <div class="container d-flex justify-content-center">
        <form method="post" class="login-card shadow-lg">

            <div class="text-center mb-4">
                <i class="bi bi-shield-lock-fill" style="font-size: 3rem; color: #1e5128;"></i>
                <h3 class="login-title mt-2">LOGIN ADMIN</h3>
                <p class="text-muted small">Aplikasi Pengaduan Sekolah</p>
            </div>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger d-flex align-items-center">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <div><?= $_SESSION['error']; ?></div>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <div class="mb-3">
                <label class="form-label small fw-bold">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label small fw-bold">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                </div>
            </div>

            <button type="submit" name="tombol" class="btn btn-login w-100 mb-3">
                MASUK SEKARANG 🤘
            </button>

            <div class="text-center">
                <a href="lupa_password.php" class="text-decoration-none small text-muted">
                    Forgot Password?
                </a>
            </div>
        </form>
    </div>

</body>

</html>

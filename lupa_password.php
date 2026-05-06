<?php
include 'koneksi.php';
session_start();

if (isset($_POST['reset'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password_baru']);

    $cek = mysqli_query($koneksi, "SELECT * FROM admin WHERE username='$username'");

    if (mysqli_num_rows($cek) > 0) {
        mysqli_query($koneksi, "UPDATE admin SET password='$password' WHERE username='$username'");
        $_SESSION['msg'] = "✅ Password berhasil diubah!";
        header("Location: lupa_password.php");
        exit;
    } else {
        $_SESSION['msg'] = "❌ Username tidak ditemukan!";
        header("Location: lupa_password.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Reset Password | Pengaduan Sekolah</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #1e5128 0%, #4e944f 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            overflow: hidden;
        }

        /* Animasi Latar Belakang */
        .bg-shape {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
            z-index: -1;
            animation: morph 8s linear infinite;
        }

        @keyframes morph {
            0% {
                border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
                transform: rotate(0deg);
            }

            50% {
                border-radius: 50% 50% 33% 67% / 55% 27% 73% 45%;
            }

            100% {
                border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
                transform: rotate(360deg);
            }
        }

        .reset-card {
            width: 100%;
            max-width: 400px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            padding: 40px;
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease;
        }

        .reset-card:hover {
            transform: translateY(-5px);
        }

        .reset-title {
            font-weight: 700;
            color: #1e5128;
            margin-top: 15px;
        }

        .input-group-text {
            background: transparent;
            border-right: none;
            color: #4e944f;
        }

        .form-control {
            border-left: none;
            padding: 12px;
            background-color: #f8f9fa;
        }

        .form-control:focus {
            background-color: #fff;
            box-shadow: none;
            border-color: #dee2e6;
        }

        .btn-reset {
            background: linear-gradient(to right, #1e5128, #4e944f);
            color: white;
            border: none;
            padding: 14px;
            font-weight: 600;
            border-radius: 12px;
            transition: 0.3s;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-reset:hover {
            opacity: 0.9;
            box-shadow: 0 5px 15px rgba(30, 81, 40, 0.4);
            color: white;
        }

        .back-link {
            font-size: 0.9rem;
            color: #6c757d;
            text-decoration: none;
            transition: 0.2s;
        }

        .back-link:hover {
            color: #1e5128;
        }

        .alert {
            border-radius: 12px;
            font-size: 0.9rem;
            border: none;
        }
    </style>
</head>

<body>

    <div class="bg-shape" style="width: 400px; height: 400px; top: -100px; right: -100px;"></div>
    <div class="bg-shape" style="width: 300px; height: 300px; bottom: -50px; left: -100px; animation-delay: 2s;"></div>

    <div class="container d-flex justify-content-center">
        <form method="post" class="reset-card">

            <div class="text-center mb-4">
                <div class="d-inline-block p-3 rounded-circle bg-light shadow-sm">
                    <i class="bi bi-key-fill" style="font-size: 2.5rem; color: #1e5128;"></i>
                </div>
                <h4 class="reset-title">Atur Ulang Kata Sandi</h4>
                <p class="text-muted small">Masukkan username untuk mengganti password</p>
            </div>

            <?php if (isset($_SESSION['msg'])): ?>
                <div class="alert <?= strpos($_SESSION['msg'], '✅') !== false ? 'alert-success' : 'alert-danger'; ?> fade show shadow-sm">
                    <?= $_SESSION['msg']; ?>
                </div>
                <?php unset($_SESSION['msg']); ?>
            <?php endif; ?>

            <div class="mb-3">
                <label class="form-label small fw-bold">Username</label>
                <div class="input-group shadow-sm rounded-3">
                    <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                    <input type="text" name="username" class="form-control" placeholder="Username admin" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label small fw-bold">Password Baru</label>
                <div class="input-group shadow-sm rounded-3">
                    <span class="input-group-text"><i class="bi bi-shield-lock"></i></span>
                    <input type="password" name="password_baru" class="form-control" placeholder="Buat password kuat" required>
                </div>
            </div>

            <button type="submit" name="reset" class="btn btn-reset w-100 mb-3 shadow-sm">
                Perbarui Password
            </button>

            <div class="text-center mt-2">
                <a href="login-admin.php" class="back-link">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Halaman Login
                </a>
            </div>

        </form>
    </div>

</body>

</html>
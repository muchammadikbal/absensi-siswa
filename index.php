<?php
session_start();
include 'config.php';

// Jika tombol login ditekan
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // 1. CEK ADMIN
    $cek_admin = mysqli_query($conn, "SELECT * FROM admins WHERE username = '$username'");
    if (mysqli_num_rows($cek_admin) > 0) {
        $data = mysqli_fetch_assoc($cek_admin);
        if ($password == $data['password']) {
            $_SESSION['role'] = 'admin';
            $_SESSION['user_id'] = $data['id'];
            $_SESSION['nama'] = $data['nama_lengkap'];
            header("Location: admin/dashboard.php");
            exit;
        }
    }

    // 2. CEK GURU
    $cek_guru = mysqli_query($conn, "SELECT * FROM gurus WHERE nip = '$username'");
    if (mysqli_num_rows($cek_guru) > 0) {
        $data = mysqli_fetch_assoc($cek_guru);
        if ($password == $data['password']) {
            $_SESSION['role'] = 'guru';
            $_SESSION['user_id'] = $data['id'];
            $_SESSION['nip'] = $data['nip'];
            $_SESSION['nama'] = $data['nama_guru'];
            header("Location: guru/dashboard.php");
            exit;
        }
    }

    $error = "Username atau Password salah!";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Absensi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="assets/style.css" rel="stylesheet">
    <style>
        /* CSS Khusus Halaman Login (Override style.css jika perlu) */
        body.login-body {
            background-color: #f3f4f6;
            background-image: 
                radial-gradient(at 0% 0%, hsla(253,16%,7%,1) 0, transparent 50%), 
                radial-gradient(at 50% 0%, hsla(225,39%,30%,1) 0, transparent 50%), 
                radial-gradient(at 100% 0%, hsla(339,49%,30%,1) 0, transparent 50%);
            background-size: cover;
            min-height: 100vh;
        }
        
        .card-login {
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
            overflow: hidden;
        }

        .login-header {
            background: transparent;
            padding-top: 30px;
        }

        .form-control-lg {
            font-size: 0.95rem;
            border-radius: 0 10px 10px 0;
            border-left: none;
        }

        .input-group-text {
            border-radius: 10px 0 0 10px;
            background-color: #f8f9fa;
            border-right: none;
            color: #6c757d;
        }
        
        /* Fokus pada input membuat icon ikut berwarna */
        .form-control:focus + .input-group-text, 
        .form-control:focus ~ .input-group-text {
            border-color: #86b7fe;
        }

        .btn-login {
            background: linear-gradient(to right, #4e73df, #224abe);
            border: none;
            font-weight: 600;
            letter-spacing: 1px;
            box-shadow: 0 4px 15px rgba(78, 115, 223, 0.4);
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(78, 115, 223, 0.6);
        }
    </style>
</head>
<body class="login-body d-flex align-items-center justify-content-center">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            
            <div class="text-center mb-4 d-md-none">
                <h3 class="fw-bold text-white text-shadow">Absensi Sekolah</h3>
            </div>

            <div class="card card-login p-2">
                <div class="card-body">
                    <div class="login-header text-center mb-4">
                        <img src="assets/logo.png" alt="Logo" width="70" class="mb-3">
                        <h4 class="fw-bold text-dark mb-1">Selamat Datang</h4>
                        <p class="text-muted small">Silahkan login akun Anda</p>
                    </div>
                    
                    <?php if(isset($error)): ?>
                        <div class="alert alert-danger py-2 small text-center rounded-3 mb-4">
                            <i class="bi bi-exclamation-circle me-1"></i> <?= $error ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                                <input type="text" class="form-control form-control-lg" name="username" placeholder="Username / NIP" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                <input type="password" class="form-control form-control-lg" name="password" placeholder="Password" required>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" name="login" class="btn btn-primary btn-lg btn-login text-uppercase rounded-pill">
                                Masuk Aplikasi
                            </button>
                        </div>

                        <div class="text-center mt-4">
                            <small class="text-muted">
                                &copy; 2026 Sistem Absensi Barcode <br>
                                <span class="text-primary">Versi 1.0</span>
                            </small>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
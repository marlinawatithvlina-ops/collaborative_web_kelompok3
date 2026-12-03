<?php
// Contoh penanganan pesan error jika login gagal (sesuaikan dengan logic backend)
session_start();
$error = isset($_SESSION['error']) ? $_SESSION['error'] : '';
unset($_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Inventori</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #0d2b5c 0%, #1a56db 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.25);
            overflow: hidden;
            max-width: 420px;
            width: 100%;
        }
        .login-header {
            background-color: #ffffff;
            padding: 2rem 2rem 1rem;
            text-align: center;
        }
        .brand-icon {
            width: 60px;
            height: 60px;
            background-color: #eff6ff;
            color: #1d4ed8;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin-bottom: 1rem;
        }
        .btn-primary-custom {
            background-color: #1d4ed8;
            border: none;
            padding: 0.75rem;
            font-weight: 600;
            border-radius: 8px;
        }
        .btn-primary-custom:hover {
            background-color: #1e40af;
        }
    </style>
</head>
<body>

<div class="container px-3">
    <div class="login-card bg-white mx-auto">
        <div class="login-header">
            <div class="brand-icon">
                <i class="bi bi-box-seam-fill"></i>
            </div>
            <h4 class="fw-bold text-dark mb-1">Sistem Inventori</h4>
            <p class="text-muted small mb-0">Silakan masuk untuk mengelola stok barang</p>
        </div>

        <div class="card-body p-4 pt-2">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger py-2 small" role="alert">
                    <i class="bi bi-exclamation-circle me-1"></i> <?= htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <!-- Arahkan action ke controller/proses login Anda -->
            <form action="../process/login_process.php" method="POST">
                <div class="mb-3">
                    <label for="username" class="form-label small fw-semibold text-secondary">Username / Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-person text-muted"></i></span>
                        <input type="text" class="form-control border-start-0 ps-0" id="username" name="username" placeholder="Masukkan username" required>
                    </div>
                </div>

                <div class="mb-4">
                    <div class="d-flex justify-content-between">
                        <label for="password" class="form-label small fw-semibold text-secondary">Password</label>
                    </div>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock text-muted"></i></span>
                        <input type="password" class="form-control border-start-0 ps-0" id="password" name="password" placeholder="Masukkan password" required>
                    </div>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-primary-custom">
                        Masuk <i class="bi bi-arrow-right ms-1"></i>
                    </button>
                </div>
            </form>
        </div>

        <div class="card-footer bg-light border-0 text-center py-3">
            <span class="text-muted small">Akses Peran: <strong>Admin</strong> • <strong>Petugas</strong> • <strong>Manajer</strong></span>
        </div>
    </div>
</div>

</body>
</html>
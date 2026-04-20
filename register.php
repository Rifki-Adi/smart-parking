<?php
session_start();
require 'db_config.php';

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama']);
    $plat = strtoupper(trim($_POST['plat_nomor']));
    $token_permanen = "STIKER-" . strtoupper(substr(md5(uniqid()), 0, 8));

    try {
        $stmt_cek = $conn->prepare("SELECT id FROM profiles WHERE plat_nomor = ?");
        $stmt_cek->execute([$plat]);
        if ($stmt_cek->fetch()) {
            $error = "Plat nomor ini sudah terdaftar!";
        } else {
            $stmt = $conn->prepare("INSERT INTO profiles (nama, plat_nomor, saldo, qr_token_permanen, role) VALUES (?, ?, 50000, ?, 'user')");
            $stmt->execute([$nama, $plat, $token_permanen]);

            $_SESSION['success_msg'] = "Pendaftaran berhasil! Silakan login.";
            header("Location: login.php");
            exit;
        }
    } catch (PDOException $e) {
        $error = "Gagal mendaftar: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Smart Parking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="auth-bg d-flex align-items-center justify-content-center vh-100">

    <div class="container d-flex justify-content-center">
        <form method="POST" class="auth-card text-center">
            <div class="mb-4">
                <img src="logo 2.png" alt="Logo Smart Parking" style="width: 140px; height: auto;">
            </div>

            <h4 class="mb-1 fw-bold" style="color: var(--primary-color);">Buat Akun Baru</h4>
            <p class="text-muted small mb-4">Daftarkan kendaraan Anda</p>
            
            <?php if(isset($error)) echo "<div class='alert alert-danger py-2 small rounded-3'>$error</div>"; ?>
            
            <div class="mb-3 text-start">
                <label class="small fw-bold text-muted mb-1 ms-1">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" placeholder="Masukkan nama Anda" required>
            </div>

            <div class="mb-4 text-start">
                <label class="small fw-bold text-muted mb-1 ms-1">Plat Nomor Kendaraan</label>
                <input type="text" name="plat_nomor" class="form-control text-uppercase" placeholder="Contoh: B 1234 XYZ" required>
            </div>
            
            <button type="submit" class="btn btn-primary w-100 py-2.5 rounded-pill fw-bold fs-6">
                Daftar Sekarang
            </button>
            
            <p class="mt-4 mb-0 small text-muted">Sudah punya akun? <a href="login.php" style="color: var(--accent-color);" class="text-decoration-none fw-bold">Masuk di sini</a></p>
        </form>
    </div>

</body>
</html>
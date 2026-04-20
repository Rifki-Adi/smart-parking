<?php
session_start();
require 'db_config.php';

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'admin') header("Location: admin_dashboard.php");
    else header("Location: dashboard.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $plat = strtoupper(trim($_POST['plat_nomor']));
    try {
        $stmt = $conn->prepare("SELECT * FROM profiles WHERE plat_nomor = ?");
        $stmt->execute([$plat]);
        $user = $stmt->fetch();

        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['role'] = $user['role']; 
            if ($user['role'] == 'admin') header("Location: admin_dashboard.php");
            else header("Location: dashboard.php");
            exit;
        } else { $error = "Plat nomor tidak terdaftar!"; }
    } catch (PDOException $e) { $error = "Error: " . $e->getMessage(); }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Smart Parking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="auth-bg d-flex align-items-center justify-content-center vh-100">

    <div class="container d-flex justify-content-center">
        <form method="POST" class="auth-card text-center">
            
            <div class="mb-4">
                <img src="logo 2.png" alt="Smart Parking" style="width: 150px; height: auto;">
            </div>
            
            <h4 class="mb-1 fw-bold" style="color: var(--primary-color);">Sign In</h4>
            <p class="text-muted small mb-4">Silahkan Masuk!</p>
            
            <?php if(isset($error)) echo "<div class='alert alert-danger py-2 small rounded-3'>$error</div>"; ?>
            
            <div class="mb-4 text-start">
                <label class="small fw-bold text-muted mb-1 ms-1">Plat Nomor Kendaraan</label>
                <input type="text" name="plat_nomor" class="form-control text-center fw-bold text-uppercase" placeholder="Contoh: B 1234 XYZ" required autofocus>
            </div>
            
            <button type="submit" class="btn btn-primary w-100 py-2.5 rounded-pill fw-bold fs-6">
                Masuk
            </button>
            
            <p class="mt-4 mb-0 small text-muted">Belum punya akun? <a href="register.php" style="color: var(--accent-color);" class="text-decoration-none fw-bold">Daftar di sini</a></p>
        </form>
    </div>

</body>
</html>
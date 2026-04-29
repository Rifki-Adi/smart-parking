<?php
session_start();
require 'db_config.php';
date_default_timezone_set('Asia/Jakarta');

// Jika sudah login, lempar ke dashboard yang sesuai
if (isset($_SESSION['user_id'])) {
    if (isset($_SESSION['role']) && strtolower($_SESSION['role']) == 'admin') { 
        header("Location: admin_dashboard.php"); 
    } else { 
        header("Location: dashboard.php"); 
    }
    exit;
}

$error_msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email      = strtolower(trim($_POST['email']));
    $no_hp      = trim($_POST['no_hp']);
    $nama       = trim($_POST['nama']);
    $alamat     = trim($_POST['alamat']);
    $plat_nomor = strtoupper(trim($_POST['plat_nomor']));
    $password   = $_POST['password']; 

    try {
        $cek = $conn->prepare("SELECT id, email, plat_nomor FROM profiles WHERE email = ? OR plat_nomor = ?");
        $cek->execute([$email, $plat_nomor]);
        $duplikat = $cek->fetch();
        
        if ($duplikat) {
            if ($duplikat['email'] === $email) {
                $error_msg = "Pendaftaran Gagal: Email sudah terdaftar!";
            } else {
                $error_msg = "Pendaftaran Gagal: Plat Nomor sudah terdaftar!";
            }
        } else {
            $conn->beginTransaction();

            $qr_permanen = "STIKER-" . $plat_nomor;

            $ins_user = $conn->prepare("INSERT INTO profiles (email, no_hp, nama, alamat, plat_nomor, password, role, saldo, qr_token_permanen) VALUES (?, ?, ?, ?, ?, ?, 'user', 50000, ?) RETURNING id");
            $ins_user->execute([$email, $no_hp, $nama, $alamat, $plat_nomor, $password, $qr_permanen]);
            
            $new_user = $ins_user->fetch(PDO::FETCH_ASSOC);
            $new_uuid = $new_user['id'];

            $ins_trx = $conn->prepare("INSERT INTO transaksi (user_id, tipe, jumlah, keterangan) VALUES (?, 'topup', 50000, 'Bonus Saldo Awal Pengguna Baru')");
            $ins_trx->execute([$new_uuid]);

            $conn->commit();
            
            $_SESSION['success_msg'] = "Akun berhasil dibuat! Anda mendapat Bonus Saldo Rp 50.000. Silakan Login menggunakan Email Anda.";
            header("Location: login.php");
            exit;
        }
    } catch (Exception $e) {
        if ($conn->inTransaction()) { $conn->rollBack(); }
        $error_msg = "Gagal memproses data: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Smart Parking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="auth-bg d-flex align-items-center py-5" style="min-height: 100vh;">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-12 d-flex justify-content-center">
            
            <div class="auth-card" style="max-width: 600px; width: 100%;">
                <div class="text-center mb-4">
                    <img src="Logo.png" alt="Logo" style="height: 80px; width: auto;" class="mb-3">
                    <h4 class="fw-bold" style="color: var(--primary-color);">Daftar Akun Baru</h4>
                    <p class="text-muted small">Dapatkan Bonus Saldo Awal Rp 50.000!</p>
                </div>

                <form method="POST" action="register.php">
                    <div class="row g-3 mb-3">
                        <div class="col-12">
                            <label class="small fw-bold text-muted mb-1">Email <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0"><i class="fas fa-envelope text-muted"></i></span>
                                <input type="email" name="email" class="form-control border-start-0 ps-0" placeholder="contoh@email.com" required>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="small fw-bold text-muted mb-1">Nama Lengkap <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0"><i class="fas fa-user text-muted"></i></span>
                                <input type="text" name="nama" class="form-control border-start-0 ps-0" placeholder="Nama sesuai identitas" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold text-muted mb-1">No. HP <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0"><i class="fas fa-phone text-muted"></i></span>
                                <input type="text" inputmode="numeric" pattern="[0-9]*" name="no_hp" class="form-control border-start-0 ps-0" placeholder="0812..." required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold text-muted mb-1">Plat Nomor <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0"><i class="fas fa-car text-muted"></i></span>
                                <input type="text" name="plat_nomor" class="form-control border-start-0 ps-0 text-uppercase" placeholder="B 1234 ABC" required>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="small fw-bold text-muted mb-1">Alamat Domisili</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0"><i class="fas fa-map-marker-alt text-muted"></i></span>
                                <textarea name="alamat" class="form-control border-start-0 ps-0" rows="2" placeholder="Alamat lengkap"></textarea>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="small fw-bold text-muted mb-1">Kata Sandi <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0"><i class="fas fa-lock text-muted"></i></span>
                                <input type="password" name="password" class="form-control border-start-0 ps-0" placeholder="Buat kata sandi rahasia" required>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 rounded-pill fw-bold mb-3 mt-3 shadow-sm py-2">
                        DAFTAR SEKARANG
                    </button>
                </form>

                <div class="text-center mt-2">
                    <p class="small text-muted mb-0">Sudah punya akun? <a href="login.php" class="fw-bold text-decoration-none" style="color: var(--accent-color);">Masuk di sini</a></p>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    <?php if($error_msg): ?>
        Swal.fire({ 
            icon: 'error', 
            title: 'Oops...', 
            text: '<?= addslashes($error_msg) ?>', 
            confirmButtonColor: '#e74c3c' 
        });
    <?php endif; ?>
</script>
</body>
</html>
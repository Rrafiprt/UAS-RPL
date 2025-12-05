<?php
include 'config.php';

// Jika tidak ada session temp_email, redirect ke login
if (!isset($_SESSION['temp_email'])) {
    header("Location: login.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $otp_input = $_POST['otp'];
    $email = $_SESSION['temp_email'];
    
    // Ambil data user
    $query = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $query);
    $user = mysqli_fetch_assoc($result);
    
    // Cek apakah OTP sudah expired
    $now = date('Y-m-d H:i:s');
    if ($now > $user['otp_expired']) {
        $error = 'Kode OTP sudah kadaluarsa! Silakan login ulang.';
    } else if ($otp_input != $user['otp_code']) {
        $error = 'Kode OTP salah!';
    } else {
        // OTP benar, set session login
        $_SESSION['user_id'] = $user['id_user'];
        $_SESSION['user_name'] = $user['nama'];
        $_SESSION['user_email'] = $user['email'];
        
        // Update is_verified
        mysqli_query($conn, "UPDATE users SET is_verified = 1 WHERE id_user = " . $user['id_user']);
        
        // Hapus temp session
        unset($_SESSION['temp_email']);
        unset($_SESSION['temp_otp']);
        
        // Redirect ke homepage
        header("Location: index.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi OTP - Toko Online</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-box">
            <div class="auth-header">
                <div class="logo">🔐</div>
                <h1>Verifikasi Kode OTP</h1>
                <p>Masukkan kode 6 digit yang telah dikirim</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert error">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['temp_otp'])): ?>
                <div class="alert info">
                    <strong>Kode OTP Anda:</strong> <?php echo $_SESSION['temp_otp']; ?><br>
                    <small>Kode ini berlaku selama 5 menit</small>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label>Masukkan Kode OTP</label>
                    <input type="text" name="otp" placeholder="Contoh: 123456" maxlength="6" pattern="\d{6}" required style="text-align: center; font-size: 1.5em; letter-spacing: 10px; font-weight: 700;">
                </div>
                
                <button type="submit" class="btn btn-primary">
                    ✅ Verifikasi OTP
                </button>
                
                <div style="text-align: center; margin-top: 20px;">
                    <a href="login.php" class="btn btn-secondary">
                        ← Kembali ke Login
                    </a>
                </div>
            </form>
            
            <div class="auth-footer">
                Tidak menerima kode? <a href="login.php">Kirim ulang</a>
            </div>
        </div>
    </div>
</body>
</html>
<?php
include 'config.php';

// Jika sudah login, redirect ke index
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    
    // Validasi
    if (empty($email) || empty($password)) {
        $error = 'Email dan password harus diisi!';
    } else {
        // Cek user
        $query = "SELECT * FROM users WHERE email = '$email'";
        $result = mysqli_query($conn, $query);
        
        if (mysqli_num_rows($result) > 0) {
            $user = mysqli_fetch_assoc($result);
            
            // Verifikasi password
            if (password_verify($password, $user['password'])) {
                // Generate OTP (6 digit)
                $otp = rand(100000, 999999);
                
                // Set expired OTP (5 menit dari sekarang)
                $otp_expired = date('Y-m-d H:i:s', strtotime('+5 minutes'));
                
                // Update OTP ke database
                $update_query = "UPDATE users SET otp_code = '$otp', otp_expired = '$otp_expired' WHERE id_user = " . $user['id_user'];
                mysqli_query($conn, $update_query);
                
                // Simpan email di session untuk verifikasi OTP
                $_SESSION['temp_email'] = $email;
                $_SESSION['temp_otp'] = $otp; // Untuk demo, simpan di session (di production, kirim via email/SMS)
                
                $success = 'Kode OTP telah dikirim! Kode OTP Anda: <strong>' . $otp . '</strong>';
                
                // Redirect ke halaman verify OTP setelah 3 detik
                header("refresh:3;url=verify_otp.php");
            } else {
                $error = 'Password salah!';
            }
        } else {
            $error = 'Email tidak terdaftar!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Toko Online</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="auth-container">
        <!-- Floating Shapes -->
        <div class="floating-shapes">
            <span></span>
            <span></span>
            <span></span>
            <span></span>
            <span></span>
        </div>

        <div class="auth-box">
            <div class="auth-header">
                <div class="logo">🛒</div>
                <h1>Selamat Datang</h1>
                <p>Login untuk melanjutkan belanja</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert error">
                    ⚠️ <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert success">
                    ✅ <?php echo $success; ?>
                    <p style="margin-top: 10px; font-size: 0.9em; opacity: 0.9;">Redirect ke halaman verifikasi OTP...</p>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="contoh@email.com" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Masukkan password" required>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    🔐 Login
                </button>
            </form>
            
            <div class="auth-footer">
                Belum punya akun? <a href="signup.php">Daftar di sini</a>
            </div>
        </div>
    </div>
</body>
</html>
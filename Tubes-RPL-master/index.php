<?php
include 'config.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_name = $_SESSION['user_name'];
$user_email = $_SESSION['user_email'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Toko Online</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="nav-logo">🛒 TokoKu</a>
            
            <div class="nav-menu">
                <a href="index.php">Beranda</a>
                <a href="#">Produk</a>
                <a href="#">Kategori</a>
                <a href="#">Keranjang</a>
            </div>
            
            <div class="user-profile">
                <div class="user-avatar">
                    <?php echo strtoupper(substr($user_name, 0, 1)); ?>
                </div>
                <div style="text-align: left;">
                    <strong><?php echo htmlspecialchars($user_name); ?></strong><br>
                    <small style="color: #666;"><?php echo htmlspecialchars($user_email); ?></small>
                </div>
                <a href="logout.php" class="btn btn-primary" style="padding: 8px 16px; margin-left: 15px;">
                    Logout
                </a>
            </div>
        </div>
    </nav>
    
    <!-- MAIN CONTENT -->
    <div class="main-content">
        <!-- WELCOME BANNER -->
        <div class="welcome-banner">
            <h1>Selamat Datang, <?php echo htmlspecialchars($user_name); ?>! 🎉</h1>
            <p>Anda berhasil login ke sistem toko online kami</p>
        </div>
        
        <!-- INFO CARDS -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 25px; margin-top: 40px;">
            <div style="background: white; padding: 30px; border-radius: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                <div style="font-size: 2.5em; margin-bottom: 15px;">✅</div>
                <h3 style="margin-bottom: 10px; color: #222;">Login Berhasil</h3>
                <p style="color: #666; line-height: 1.6;">Anda telah berhasil login menggunakan sistem OTP yang aman.</p>
            </div>
            
            <div style="background: white; padding: 30px; border-radius: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                <div style="font-size: 2.5em; margin-bottom: 15px;">🔐</div>
                <h3 style="margin-bottom: 10px; color: #222;">Keamanan Terjamin</h3>
                <p style="color: #666; line-height: 1.6;">Akun Anda dilindungi dengan verifikasi OTP 2 faktor.</p>
            </div>
            
            <div style="background: white; padding: 30px; border-radius: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                <div style="font-size: 2.5em; margin-bottom: 15px;">🛒</div>
                <h3 style="margin-bottom: 10px; color: #222;">Siap Berbelanja</h3>
                <p style="color: #666; line-height: 1.6;">Mulai jelajahi produk-produk pilihan kami sekarang!</p>
            </div>
        </div>
        
        <!-- USER INFO -->
        <div style="background: white; padding: 30px; border-radius: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); margin-top: 40px;">
            <h2 style="margin-bottom: 20px; color: #222;">📋 Informasi Akun Anda</h2>
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="padding: 15px; border-bottom: 1px solid #e0e0e0; color: #666; width: 200px;"><strong>Nama Lengkap:</strong></td>
                    <td style="padding: 15px; border-bottom: 1px solid #e0e0e0; color: #222;"><?php echo htmlspecialchars($user_name); ?></td>
                </tr>
                <tr>
                    <td style="padding: 15px; border-bottom: 1px solid #e0e0e0; color: #666;"><strong>Email:</strong></td>
                    <td style="padding: 15px; border-bottom: 1px solid #e0e0e0; color: #222;"><?php echo htmlspecialchars($user_email); ?></td>
                </tr>
                <tr>
                    <td style="padding: 15px; border-bottom: 1px solid #e0e0e0; color: #666;"><strong>Status Akun:</strong></td>
                    <td style="padding: 15px; border-bottom: 1px solid #e0e0e0; color: #222;">
                        <span style="background: #d4edda; color: #155724; padding: 5px 12px; border-radius: 8px; font-weight: 600;">✓ Terverifikasi</span>
                    </td>
                </tr>
                <tr>
                    <td style="padding: 15px; color: #666;"><strong>Login Terakhir:</strong></td>
                    <td style="padding: 15px; color: #222;"><?php echo date('d F Y, H:i'); ?> WIB</td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>
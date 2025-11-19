<?php
// activate.php - File untuk aktivasi akun
session_start();
require_once 'controllers/auth.php';

// Ambil token dari URL
$token = isset($_GET['token']) ? $_GET['token'] : '';

if (empty($token)) {
    $message = "Token tidak valid atau tidak ditemukan.";
    $success = false;
} else {
    // Proses aktivasi
    $auth = new auth();
    $result = $auth->activateAccount($token);
    $success = $result['success'];
    $message = $result['message'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aktivasi Akun - Kumpulan Resep</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            max-width: 600px; 
            margin: 50px auto; 
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        .success { 
            color: #155724;
            background: #d4edda;
            border: 1px solid #c3e6cb;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .error { 
            color: #721c24;
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .icon {
            font-size: 48px;
            margin-bottom: 20px;
        }
        .btn {
            background: #4CAF50;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
            margin: 15px 0;
            border: none;
            cursor: pointer;
        }
        .btn:hover {
            background: #45a049;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php if ($success): ?>
            <div class="icon">✅</div>
            <h1>Aktivasi Berhasil!</h1>
            <div class="success">
                <?php echo $message; ?>
            </div>
            <p>Akun Anda sekarang sudah aktif dan bisa digunakan untuk login.</p>
            <a href="login.php" class="btn">Login Sekarang</a>
        <?php else: ?>
            <div class="icon">❌</div>
            <h1>Aktivasi Gagal</h1>
            <div class="error">
                <?php echo $message; ?>
            </div>
            <p>Silakan coba daftar ulang atau hubungi administrator.</p>
            <a href="register.php" class="btn">Daftar Ulang</a>
            <a href="login.php" class="btn" style="background: #6c757d;">Login</a>
        <?php endif; ?>
        
        <div style="margin-top: 30px; padding: 15px; background: #f8f9fa; border-radius: 5px;">
            <h3>Debug Info:</h3>
            <p><strong>Token:</strong> <code><?php echo htmlspecialchars($token); ?></code></p>
            <p><strong>Status:</strong> <?php echo $success ? 'Berhasil' : 'Gagal'; ?></p>
        </div>
    </div>
</body>
</html>
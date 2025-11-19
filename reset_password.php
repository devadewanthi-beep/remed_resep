<?php
// reset_password.php - Form reset password dengan token
session_start();

if(isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

require_once 'controllers/auth.php';

$message = '';
$success = false;
$token = isset($_GET['token']) ? $_GET['token'] : '';

if(empty($token)) {
    $message = "Token reset password tidak valid atau tidak ditemukan.";
    $success = false;
}

if(isset($_POST['reset_password'])) {
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    if(empty($new_password) || empty($confirm_password)) {
        $message = "Semua field harus diisi!";
    } elseif($new_password !== $confirm_password) {
        $message = "Password baru dan konfirmasi password tidak cocok!";
    } elseif(strlen($new_password) < 6) {
        $message = "Password baru harus minimal 6 karakter!";
    } else {
        $auth = new auth();
        $result = $auth->resetPassword($token, $new_password);
        $success = $result['success'];
        $message = $result['message'];
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Kumpulan Resep</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            width: 100%;
            max-width: 500px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            color: #2c3e50;
            margin-bottom: 10px;
            font-size: 2em;
        }

        .header p {
            color: #7f8c8d;
            font-size: 1.1em;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
        }

        input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        input[type="password"]:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }

        .btn {
            width: 100%;
            padding: 12px;
            background: #27ae60;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn:hover {
            background: #219a52;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: #95a5a6;
            margin-top: 10px;
            text-decoration: none;
            text-align: center;
        }

        .btn-secondary:hover {
            background: #7f8c8d;
        }

        .message {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 500;
        }

        .success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .warning {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .password-strength {
            margin-top: 5px;
            font-size: 12px;
            color: #7f8c8d;
        }

        .links {
            text-align: center;
            margin-top: 20px;
        }

        .links a {
            color: #3498db;
            text-decoration: none;
            font-weight: 500;
        }

        .links a:hover {
            text-decoration: underline;
        }

        .token-info {
            background: #f8f9fa;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-family: monospace;
            font-size: 12px;
            word-break: break-all;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔄 Reset Password</h1>
            <p>Buat password baru untuk akun Anda</p>
        </div>

        <?php if(empty($token)): ?>
            <div class="message error">
                <?php echo $message; ?>
                <p style="margin-top: 10px;">
                    <a href="forgot_password.php">← Kembali ke Lupa Password</a>
                </p>
            </div>
        <?php else: ?>
            
            <?php if($message): ?>
                <div class="message <?php echo $success ? 'success' : 'error'; ?>">
                    <?php echo $message; ?>
                    <?php if($success): ?>
                        <p style="margin-top: 10px;">Anda akan dialihkan ke halaman login...</p>
                        <script>
                            setTimeout(function() {
                                window.location.href = 'login.php';
                            }, 3000);
                        </script>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <div class="warning">
                <strong>⚠️ Perhatian:</strong>
                <p style="margin-top: 5px; font-size: 14px;">
                    Token reset password ini berlaku selama 1 jam. Pastikan untuk menyelesaikan proses reset sebelum token kadaluarsa.
                </p>
            </div>

            <?php if(!$success): ?>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="new_password">🆕 Password Baru</label>
                    <input type="password" id="new_password" name="new_password" required placeholder="Masukkan password baru (min. 6 karakter)" minlength="6">
                    <div class="password-strength">Password harus minimal 6 karakter</div>
                </div>

                <div class="form-group">
                    <label for="confirm_password">✅ Konfirmasi Password Baru</label>
                    <input type="password" id="confirm_password" name="confirm_password" required placeholder="Ulangi password baru">
                </div>

                <button type="submit" name="reset_password" class="btn">🔄 Reset Password</button>
                
                <a href="login.php" class="btn btn-secondary">← Kembali ke Login</a>
            </form>
            <?php endif; ?>

            <!-- Debug info (opsional) -->
            <div style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 5px; font-size: 12px;">
                <strong>Debug Info:</strong>
                <div class="token-info">Token: <?php echo htmlspecialchars($token); ?></div>
            </div>
        <?php endif; ?>

        <div class="links">
            <a href="forgot_password.php">Minta link reset baru</a> • 
            <a href="register.php">Daftar akun baru</a>
        </div>
    </div>

    <script>
        // Validasi real-time password match
        const newPassword = document.getElementById('new_password');
        const confirmPassword = document.getElementById('confirm_password');

        function validatePassword() {
            if (newPassword.value && confirmPassword.value) {
                if (newPassword.value !== confirmPassword.value) {
                    confirmPassword.style.borderColor = '#e74c3c';
                } else {
                    confirmPassword.style.borderColor = '#27ae60';
                }
            }
        }

        if(newPassword && confirmPassword) {
            newPassword.addEventListener('input', validatePassword);
            confirmPassword.addEventListener('input', validatePassword);
        }

        // Prevent form submission if passwords don't match
        const form = document.querySelector('form');
        if(form) {
            form.addEventListener('submit', function(e) {
                if (newPassword.value !== confirmPassword.value) {
                    e.preventDefault();
                    alert('Password baru dan konfirmasi password tidak cocok!');
                }
            });
        }
    </script>
</body>
</html>
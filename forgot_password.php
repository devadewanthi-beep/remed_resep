<?php
// forgot_password.php - Form lupa password

// Cek session status
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if(isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

require_once 'controllers/auth.php';

$message = '';
$success = false;

if(isset($_POST['request_reset'])) {
    $email = $_POST['email'] ?? '';
    
    if (!empty($email)) {
        $auth = new auth();
        
        // Debug: Cek apakah method exists
        if (method_exists($auth, 'requestPasswordReset')) {
            $result = $auth->requestPasswordReset($email);
            $success = $result['success'];
            $message = $result['message'];
        } else {
            $message = "Error: Method requestPasswordReset tidak ditemukan dalam class auth";
        }
    } else {
        $message = "Silakan masukkan email Anda";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - Kumpulan Resep</title>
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

        input[type="email"] {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        input[type="email"]:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }

        .btn {
            width: 100%;
            padding: 12px;
            background: #3498db;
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
            background: #2980b9;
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

        .info-box {
            background: #e3f2fd;
            border: 1px solid #bbdefb;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
            color: #1565c0;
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
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔑 Lupa Password</h1>
            <p>Masukkan email Anda untuk mereset password</p>
        </div>

        <?php if($message): ?>
            <div class="message <?php echo $success ? 'success' : 'error'; ?>">
                <?php echo $message; ?>
                <?php if($success): ?>
                    <p style="margin-top: 10px; font-size: 14px;">
                        <strong>Note:</strong> Jika email tidak ditemukan di inbox, cek folder spam Anda.
                    </p>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="info-box">
            <strong>📧 Informasi:</strong>
            <p style="margin-top: 5px; font-size: 14px;">
                Kami akan mengirimkan link reset password ke email Anda. Link berlaku selama 1 jam.
            </p>
        </div>

        <form method="POST" action="">
            <div class="form-group">
                <label for="email">📧 Alamat Email</label>
                <input type="email" id="email" name="email" required placeholder="Masukkan email yang terdaftar">
            </div>

            <button type="submit" name="request_reset" class="btn">🔐 Kirim Link Reset</button>
            
            <a href="login.php" class="btn btn-secondary">← Kembali ke Login</a>
        </form>

        <div class="links">
            <a href="register.php">Belum punya akun? Daftar di sini</a>
        </div>
    </div>
</body>
</html>
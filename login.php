<?php
// login.php - File di root folder resep

// Cek session status
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if(isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error_message = '';

if(isset($_POST['login'])) {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (!empty($email) && !empty($password)) {
        // Cek jika file auth.php ada
        if (!file_exists('controllers/auth.php')) {
            $error_message = "Error: File auth.php tidak ditemukan";
        } else {
            require_once 'controllers/auth.php';
            
            // Cek jika class auth ada
            if (!class_exists('auth')) {
                $error_message = "Error: Class auth tidak ditemukan";
            } else {
                try {
                    $auth = new auth();
                    
                    // Cek jika method login ada
                    if (!method_exists($auth, 'login')) {
                        $error_message = "Error: Method login tidak ditemukan dalam class auth";
                    } else {
                        $result = $auth->login($email, $password);
                        
                        if($result['success']) {
                            header("Location: dashboard.php");
                            exit();
                        } else {
                            $error_message = $result['message'];
                        }
                    }
                } catch (Exception $e) {
                    $error_message = "Terjadi kesalahan sistem: " . $e->getMessage();
                }
            }
        }
    } else {
        $error_message = "Silakan masukkan email dan password";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Kumpulan Resep</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 400px;
            margin: 50px auto;
            padding: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
        }
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        button {
            background: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .message {
            padding: 10px;
            margin: 10px 0;
            border-radius: 4px;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <h2>Login Chef</h2>
    
    <?php if(!empty($error_message)): ?>
        <div class="message error"><?php echo htmlspecialchars($error_message); ?></div>
    <?php endif; ?>
    
    <form method="POST" action="">
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
        </div>
        
        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
        </div>
        
        <button type="submit" name="login">Login</button>
    </form>
    
    <p style="margin-top: 15px;">
        <a href="forgot_password.php">Lupa Password?</a> | 
        <a href="register.php">Daftar Akun Baru</a>
    </p>
</body>
</html>
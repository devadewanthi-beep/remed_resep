<?php
// register.php - File di root folder resep

// Tambahkan error reporting untuk debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

if(isset($_POST['register'])) {
    try {
        // Cek apakah file auth.php ada
        $auth_file = 'controllers/auth.php';
        if (!file_exists($auth_file)) {
            throw new Exception("File auth.php tidak ditemukan di: " . realpath($auth_file));
        }
        
        require_once $auth_file;
        
        // Cek apakah class auth ada
        if (!class_exists('auth')) {
            throw new Exception("Class 'auth' tidak ditemukan dalam file auth.php");
        }
        
        $auth = new auth();
        $result = $auth->register($_POST['email'], $_POST['password'], $_POST['name']);
        
        echo '<div class="message ' . ($result['success'] ? 'success' : 'error') . '">' . $result['message'] . '</div>';
        
    } catch (Exception $e) {
        echo '<div class="message error">Error: ' . $e->getMessage() . '</div>';
        echo '<div class="message info">Current directory: ' . __DIR__ . '</div>';
        echo '<div class="message info">Auth file path: ' . realpath('controllers/auth.php') . '</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Chef - Kumpulan Resep</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 50px auto; padding: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input[type="text"], input[type="email"], input[type="password"] { 
            width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; 
        }
        button { background: #4CAF50; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; }
        .message { padding: 10px; margin: 10px 0; border-radius: 4px; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .info { background: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; }
    </style>
</head>
<body>
    <h2>Registrasi Chef Kontributor</h2>
    
    <form method="POST" action="">
        <div class="form-group">
            <label for="name">Nama Lengkap:</label>
            <input type="text" id="name" name="name" required>
        </div>
        
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
        </div>
        
        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
        </div>
        
        <button type="submit" name="register">Daftar</button>
    </form>
    
    <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
    
    <div class="message info">
        <strong>Debug Info:</strong><br>
        Current Dir: <?php echo __DIR__; ?><br>
        Auth File: <?php echo realpath('controllers/auth.php') ?: 'File tidak ditemukan'; ?>
    </div>
</body>
</html>
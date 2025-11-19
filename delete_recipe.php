<?php
// delete_recipe.php - Versi sederhana dan aman
session_start();

// Cek jika user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'config/database.php';

// Cek jika parameter id ada
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['error'] = "Resep tidak valid";
    header("Location: dashboard.php");
    exit();
}

$recipe_id = $_GET['id'];
$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['user_role'];

try {
    // Buat koneksi database
    $database = new Database();
    $db = $database->getConnection();
    
    // Cek ownership terlebih dahulu
    $query = "SELECT user_id FROM recipes WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(":id", $recipe_id);
    $stmt->execute();
    
    if ($stmt->rowCount() == 0) {
        $_SESSION['error'] = "Resep tidak ditemukan";
        header("Location: dashboard.php");
        exit();
    }
    
    $recipe = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Cek apakah user adalah pemilik atau admin
    if ($recipe['user_id'] != $user_id && $user_role != 'admin') {
        $_SESSION['error'] = "Anda tidak memiliki akses untuk menghapus resep ini";
        header("Location: dashboard.php");
        exit();
    }
    
    // Hapus resep
    $delete_query = "DELETE FROM recipes WHERE id = :id";
    $delete_stmt = $db->prepare($delete_query);
    $delete_stmt->bindParam(":id", $recipe_id);
    
    if ($delete_stmt->execute()) {
        $_SESSION['success'] = "Resep berhasil dihapus";
    } else {
        $_SESSION['error'] = "Gagal menghapus resep";
    }
    
} catch (Exception $e) {
    $_SESSION['error'] = "Terjadi error: " . $e->getMessage();
}

// Redirect kembali ke dashboard
header("Location: dashboard.php");
exit();
?>
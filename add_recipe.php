<?php
// add_recipe.php - Untuk tambah resep baru
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'config/database.php';

$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $ingredients = $_POST['ingredients'] ?? '';
    $steps = $_POST['steps'] ?? '';
    $cooking_time = $_POST['cooking_time'] ?? '';
    $difficulty = $_POST['difficulty'] ?? '';
    $portions = $_POST['portions'] ?? '';
    $status = $_POST['status'] ?? 'draft';
    $user_id = $_SESSION['user_id'];
    
    if (empty($title) || empty($ingredients) || empty($steps)) {
        $error_message = "Judul, bahan, dan langkah masak harus diisi";
    } else {
        try {
            $database = new Database();
            $db = $database->getConnection();
            
            $query = "INSERT INTO recipes (user_id, title, description, ingredients, steps, cooking_time, difficulty, portions, status, created_at) 
                      VALUES (:user_id, :title, :description, :ingredients, :steps, :cooking_time, :difficulty, :portions, :status, NOW())";
            
            $stmt = $db->prepare($query);
            $stmt->bindParam(":user_id", $user_id);
            $stmt->bindParam(":title", $title);
            $stmt->bindParam(":description", $description);
            $stmt->bindParam(":ingredients", $ingredients);
            $stmt->bindParam(":steps", $steps);
            $stmt->bindParam(":cooking_time", $cooking_time);
            $stmt->bindParam(":difficulty", $difficulty);
            $stmt->bindParam(":portions", $portions);
            $stmt->bindParam(":status", $status);
            
            if ($stmt->execute()) {
                $_SESSION['success'] = "Resep berhasil ditambahkan";
                header("Location: dashboard.php");
                exit();
            } else {
                $error_message = "Gagal menambahkan resep";
            }
            
        } catch (Exception $e) {
            $error_message = "Terjadi error: " . $e->getMessage();
        }
    }
}
?>

<!-- HTML form sama seperti edit_recipe.php, tapi tanpa value dan action untuk create -->
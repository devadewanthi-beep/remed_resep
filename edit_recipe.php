<?php
// edit_recipe.php
session_start();

// Cek jika user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'config/database.php';

$success_message = '';
$error_message = '';

// Cek jika parameter id ada
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['error'] = "Resep tidak valid";
    header("Location: dashboard.php");
    exit();
}

$recipe_id = $_GET['id'];
$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['user_role'];

// Ambil data resep yang akan diedit
try {
    $database = new Database();
    $db = $database->getConnection();
    
    $query = "SELECT * FROM recipes WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(":id", $recipe_id);
    $stmt->execute();
    
    if ($stmt->rowCount() == 0) {
        $_SESSION['error'] = "Resep tidak ditemukan";
        header("Location: dashboard.php");
        exit();
    }
    
    $recipe = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Cek ownership
    if ($recipe['user_id'] != $user_id && $user_role != 'admin') {
        $_SESSION['error'] = "Anda tidak memiliki akses untuk mengedit resep ini";
        header("Location: dashboard.php");
        exit();
    }
    
} catch (Exception $e) {
    $_SESSION['error'] = "Terjadi error: " . $e->getMessage();
    header("Location: dashboard.php");
    exit();
}

// Function untuk safely get array value
function getSafeValue($array, $key, $default = '') {
    return isset($array[$key]) ? $array[$key] : $default;
}

// Proses update data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $ingredients = $_POST['ingredients'] ?? '';
    $steps = $_POST['steps'] ?? '';
    $cooking_time = $_POST['cooking_time'] ?? '';
    $difficulty = $_POST['difficulty'] ?? '';
    $portions = $_POST['portions'] ?? '';
    $status = $_POST['status'] ?? 'draft';
    
    // Validasi
    if (empty($title) || empty($ingredients)) {
        $error_message = "Judul dan bahan harus diisi";
    } else {
        try {
            // Siapkan query update berdasarkan kolom yang ada
            $update_fields = [
                'title' => $title,
                'description' => $description,
                'ingredients' => $ingredients,
                'cooking_time' => $cooking_time,
                'difficulty' => $difficulty,
                'status' => $status,
                'updated_at' => date('Y-m-d H:i:s')
            ];
            
            // Tambahkan field steps jika ada di database
            if (array_key_exists('steps', $recipe)) {
                $update_fields['steps'] = $steps;
            }
            
            // Tambahkan field portions jika ada di database
            if (array_key_exists('portions', $recipe)) {
                $update_fields['portions'] = $portions;
            }
            
            // Build dynamic query
            $set_parts = [];
            foreach ($update_fields as $field => $value) {
                $set_parts[] = "$field = :$field";
            }
            
            $update_query = "UPDATE recipes SET " . implode(', ', $set_parts) . 
                           " WHERE id = :id AND (user_id = :user_id OR :is_admin = 1)";
            
            $update_stmt = $db->prepare($update_query);
            $is_admin = ($user_role == 'admin') ? 1 : 0;
            
            // Bind parameters
            foreach ($update_fields as $field => &$value) {
                $update_stmt->bindParam(":$field", $value);
            }
            $update_stmt->bindParam(":id", $recipe_id);
            $update_stmt->bindParam(":user_id", $user_id);
            $update_stmt->bindParam(":is_admin", $is_admin);
            
            if ($update_stmt->execute()) {
                $_SESSION['success'] = "Resep berhasil diperbarui";
                header("Location: dashboard.php");
                exit();
            } else {
                $error_message = "Gagal memperbarui resep";
            }
            
        } catch (Exception $e) {
            $error_message = "Terjadi error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Resep - Kumpulan Resep</title>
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
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            color: #2c3e50;
            margin-bottom: 10px;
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

        input[type="text"],
        input[type="number"],
        select,
        textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
            font-family: inherit;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .btn {
            padding: 12px 25px;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-right: 10px;
        }

        .btn:hover {
            background: #2980b9;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: #95a5a6;
            text-decoration: none;
            display: inline-block;
            padding: 12px 25px;
            border-radius: 8px;
            color: white;
        }

        .btn-secondary:hover {
            background: #7f8c8d;
            color: white;
            text-decoration: none;
        }

        .message {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 500;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 15px;
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✏️ Edit Resep</h1>
            <p>Perbarui informasi resep Anda</p>
        </div>

        <?php if (!empty($error_message)): ?>
            <div class="message error"><?php echo htmlspecialchars($error_message); ?></div>
        <?php endif; ?>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="message success"><?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="title">🍳 Judul Resep</label>
                <input type="text" id="title" name="title" required 
                       value="<?php echo htmlspecialchars(getSafeValue($recipe, 'title')); ?>">
            </div>

            <div class="form-group">
                <label for="description">📝 Deskripsi</label>
                <textarea id="description" name="description" 
                          placeholder="Deskripsi singkat tentang resep ini"><?php echo htmlspecialchars(getSafeValue($recipe, 'description', '')); ?></textarea>
            </div>

            <div class="form-group">
                <label for="ingredients">🛒 Bahan-bahan</label>
                <textarea id="ingredients" name="ingredients" required 
                          placeholder="Masukkan bahan-bahan (pisahkan dengan enter)"><?php echo htmlspecialchars(getSafeValue($recipe, 'ingredients', '')); ?></textarea>
            </div>

            <?php if (array_key_exists('steps', $recipe)): ?>
            <div class="form-group">
                <label for="steps">👨‍🍳 Langkah-langkah</label>
                <textarea id="steps" name="steps" required 
                          placeholder="Masukkan langkah-langkah memasak (pisahkan dengan enter)"><?php echo htmlspecialchars(getSafeValue($recipe, 'steps', '')); ?></textarea>
            </div>
            <?php endif; ?>

            <div class="form-row">
                <div class="form-group">
                    <label for="cooking_time">⏰ Waktu Memasak</label>
                    <input type="text" id="cooking_time" name="cooking_time" 
                           value="<?php echo htmlspecialchars(getSafeValue($recipe, 'cooking_time', '')); ?>" 
                           placeholder="Contoh: 30 menit">
                </div>

                <div class="form-group">
                    <label for="difficulty">📊 Tingkat Kesulitan</label>
                    <select id="difficulty" name="difficulty" required>
                        <option value="Mudah" <?php echo (getSafeValue($recipe, 'difficulty') == 'Mudah') ? 'selected' : ''; ?>>Mudah</option>
                        <option value="Sedang" <?php echo (getSafeValue($recipe, 'difficulty') == 'Sedang') ? 'selected' : ''; ?>>Sedang</option>
                        <option value="Sulit" <?php echo (getSafeValue($recipe, 'difficulty') == 'Sulit') ? 'selected' : ''; ?>>Sulit</option>
                    </select>
                </div>

                <?php if (array_key_exists('portions', $recipe)): ?>
                <div class="form-group">
                    <label for="portions">🍽️ Porsi</label>
                    <input type="text" id="portions" name="portions" 
                           value="<?php echo htmlspecialchars(getSafeValue($recipe, 'portions', '')); ?>" 
                           placeholder="Contoh: 2 porsi">
                </div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="status">📢 Status</label>
                <select id="status" name="status">
                    <option value="draft" <?php echo (getSafeValue($recipe, 'status') == 'draft') ? 'selected' : ''; ?>>Draft</option>
                    <option value="published" <?php echo (getSafeValue($recipe, 'status') == 'published') ? 'selected' : ''; ?>>Published</option>
                </select>
            </div>

            <div style="text-align: center; margin-top: 30px;">
                <button type="submit" class="btn">💾 Update Resep</button>
                <a href="dashboard.php" class="btn btn-secondary">← Kembali</a>
            </div>
        </form>
    </div>
</body>
</html>
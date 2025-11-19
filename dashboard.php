<?php
// dashboard.php - Dashboard dengan desain yang diperbaiki
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'config/database.php';
require_once 'models/Recipe.php';
require_once 'models/User.php';

$database = new Database();
$db = $database->getConnection();
$recipe = new Recipe($db);
$user = new User($db);
$user->id = $_SESSION['user_id'];

// Ambil resep user
$stmt = $recipe->readByUser($_SESSION['user_id']);
$recipes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Hitung statistik
$total_recipes = count($recipes);
$published_recipes = count(array_filter($recipes, function($recipe) {
    return $recipe['status'] === 'published';
}));
$draft_recipes = $total_recipes - $published_recipes;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Chef - Kumpulan Resep</title>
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
            color: #333;
        }

        .dashboard-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        /* Header Styles */
        .header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .header h1 {
            color: #2c3e50;
            margin-bottom: 10px;
            font-size: 2.2em;
        }

        .user-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .welcome-text {
            font-size: 1.1em;
            color: #7f8c8d;
        }

        .logout-btn {
            background: #e74c3c;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .logout-btn:hover {
            background: #c0392b;
            transform: translateY(-2px);
        }

        /* Navigation Styles */
        .nav {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 25px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .nav a {
            background: #3498db;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nav a:hover {
            background: #2980b9;
            transform: translateY(-2px);
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-number {
            font-size: 2.5em;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .stat-label {
            color: #7f8c8d;
            font-size: 1.1em;
        }

        /* Section Styles */
        .section {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 25px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .section h2 {
            color: #2c3e50;
            margin-bottom: 20px;
            font-size: 1.8em;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Button Styles */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-primary {
            background: #27ae60;
            color: white;
        }

        .btn-primary:hover {
            background: #219a52;
            transform: translateY(-2px);
        }

        /* Table Styles */
        .table-container {
            overflow-x: auto;
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
        }

        th {
            background: #34495e;
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #ecf0f1;
        }

        tr:hover {
            background: #f8f9fa;
        }

        /* Status Badges */
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-draft {
            background: #fff3cd;
            color: #856404;
        }

        .status-published {
            background: #d1edff;
            color: #004085;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .btn-edit {
            background: #3498db;
            color: white;
            padding: 6px 12px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 12px;
            transition: all 0.3s ease;
        }

        .btn-edit:hover {
            background: #2980b9;
            transform: translateY(-1px);
        }

        .btn-delete {
            background: #e74c3c;
            color: white;
            padding: 6px 12px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 12px;
            transition: all 0.3s ease;
        }

        .btn-delete:hover {
            background: #c0392b;
            transform: translateY(-1px);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 50px 20px;
            color: #7f8c8d;
        }

        .empty-state h3 {
            margin-bottom: 15px;
            font-size: 1.5em;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .dashboard-container {
                padding: 10px;
            }
            
            .nav {
                flex-direction: column;
            }
            
            .nav a {
                justify-content: center;
            }
            
            .user-info {
                flex-direction: column;
                text-align: center;
            }
            
            table {
                font-size: 14px;
            }
            
            th, td {
                padding: 10px 8px;
            }
        }

        /* Difficulty Colors */
        .difficulty-easy { color: #27ae60; font-weight: 600; }
        .difficulty-medium { color: #f39c12; font-weight: 600; }
        .difficulty-hard { color: #e74c3c; font-weight: 600; }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Header -->
        <div class="header">
            <h1>👨‍🍳 Dashboard Chef</h1>
            <div class="user-info">
                <div class="welcome-text">
                    Selamat datang, <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong>! 
                    Mari berkreasi dengan resep-resep lezat.
                </div>
                <a href="logout.php" class="logout-btn">🚪 Logout</a>
            </div>
        </div>

        <!-- Navigation -->
        <div class="nav">
            <a href="#recipes">📖 Kelola Resep</a>
            <a href="#profile">👤 Profil Saya</a>
            <a href="#change-password">🔒 Ubah Password</a>
            <a href="add_recipe.php">➕ Resep Baru</a>
        </div>

        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo $total_recipes; ?></div>
                <div class="stat-label">Total Resep</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $published_recipes; ?></div>
                <div class="stat-label">Resep Published</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $draft_recipes; ?></div>
                <div class="stat-label">Resep Draft</div>
            </div>
        </div>

        <!-- Recipes Section -->
        <div id="recipes" class="section">
            <h2>📚 Kelola Resep Anda</h2>
            <a href="add_recipe.php" class="btn btn-primary">➕ Tambah Resep Baru</a>
            
            <?php if(count($recipes) > 0): ?>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Judul Resep</th>
                            <th>Status</th>
                            <th>Tingkat Kesulitan</th>
                            <th>Waktu</th>
                            <th>Porsi</th>
                            <th>Tanggal Dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($recipes as $recipe_item): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($recipe_item['title']); ?></strong></td>
                            <td>
                                <span class="status-badge status-<?php echo $recipe_item['status']; ?>">
                                    <?php echo ucfirst($recipe_item['status']); ?>
                                </span>
                            </td>
                            <td>
                                <span class="difficulty-<?php echo $recipe_item['difficulty']; ?>">
                                    <?php echo ucfirst($recipe_item['difficulty']); ?>
                                </span>
                            </td>
                            <td><?php echo $recipe_item['cooking_time']; ?> menit</td>
                            <td><?php echo $recipe_item['servings']; ?> porsi</td>
                            <td><?php echo date('d/m/Y H:i', strtotime($recipe_item['created_at'])); ?></td>
                            <td>
                                <div class="action-buttons">
                                    <a href="edit_recipe.php?id=<?php echo $recipe_item['id']; ?>" class="btn-edit">✏️ Edit</a>
                                    <a href="delete_recipe.php?id=<?php echo $recipe_item['id']; ?>" class="btn-delete" onclick="return confirm('Yakin ingin menghapus resep ini?')">🗑️ Hapus</a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="empty-state">
                <h3>📝 Belum Ada Resep</h3>
                <p>Anda belum memiliki resep. Mulai berkreasi dengan menambahkan resep pertama Anda!</p>
                <a href="add_recipe.php" class="btn btn-primary" style="margin-top: 15px;">➕ Buat Resep Pertama</a>
            </div>
            <?php endif; ?>
        </div>

        <!-- Profile Section -->
        <div id="profile" class="section">
            <h2>👤 Profil Saya</h2>
            <div style="background: #f8f9fa; padding: 20px; border-radius: 10px;">
                <p><strong>Nama:</strong> <?php echo htmlspecialchars($_SESSION['user_name']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['user_email']); ?></p>
                <p><strong>Role:</strong> <?php echo ucfirst($_SESSION['user_role']); ?></p>
                <p><strong>Bergabung sejak:</strong> <?php echo date('d F Y', strtotime($_SESSION['user_created_at'] ?? 'now')); ?></p>
            </div>
        </div>

       <!-- Change Password Section -->
<div id="change-password" class="section">
    <h2>🔒 Ubah Password</h2>
    <div style="background: #f8f9fa; padding: 25px; border-radius: 10px;">
        <p style="margin-bottom: 20px; color: #7f8c8d;">
            Untuk keamanan akun Anda, disarankan untuk mengganti password secara berkala.
        </p>
        <a href="change_password.php" class="btn btn-primary" style="text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
            🔑 Ubah Password Saya
        </a>
    </div>
</div>

    <script>
        // Smooth scroll untuk navigasi
        document.querySelectorAll('.nav a').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Animasi untuk stat cards
        const statCards = document.querySelectorAll('.stat-card');
        statCards.forEach((card, index) => {
            card.style.animationDelay = `${index * 0.1}s`;
        });
        <!-- Di dashboard.php, pada bagian daftar resep -->
<td>
    <a href="edit_recipe.php?id=<?php echo $recipe['id']; ?>" style="color: #3498db; margin-right: 10px;">✏️ Edit</a>
    <a href="delete_recipe.php?id=<?php echo $recipe['id']; ?>" 
       onclick="return confirm('Yakin ingin menghapus resep ini?')" 
       style="color: #e74c3c;">🗑️ Hapus</a>
       <!-- Di dashboard.php, pada bagian daftar resep -->
<td>
    <a href="edit_recipe.php?id=<?php echo $recipe['id']; ?>" style="color: #3498db; margin-right: 10px;">✏️ Edit</a>
    <a href="delete_recipe.php?id=<?php echo $recipe['id']; ?>" 
       onclick="return confirm('Yakin ingin menghapus resep ini?')" 
       style="color: #e74c3c;">🗑️ Hapus</a>
</td>
</td>
    </script>
</body>
</html>
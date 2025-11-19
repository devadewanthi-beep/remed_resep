<?php
// debug_recipe_structure.php
session_start();
require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

// Debug structure
echo "<h2>Recipe Structure Debug</h2>";

// Get table structure
$stmt = $db->query("DESCRIBE recipes");
$columns = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<h3>Table Columns:</h3>";
echo "<pre>";
print_r($columns);
echo "</pre>";

// Get sample data
$stmt = $db->query("SELECT * FROM recipes LIMIT 1");
$sample = $stmt->fetch(PDO::FETCH_ASSOC);

echo "<h3>Sample Recipe Data:</h3>";
echo "<pre>";
print_r($sample);
echo "</pre>";

// Check specific fields
echo "<h3>Field Existence Check:</h3>";
$fields_to_check = ['steps', 'portions', 'cooking_time', 'difficulty', 'status'];
foreach ($fields_to_check as $field) {
    $exists = array_key_exists($field, $sample) ? '✅ EXISTS' : '❌ NOT EXISTS';
    echo "$field: $exists<br>";
}
?>
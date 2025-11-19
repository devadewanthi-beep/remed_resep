<?php
// debug_auth.php
echo "<h2>Debug Auth Class</h2>";

// Cek jika file auth.php ada
if (file_exists('controllers/auth.php')) {
    echo "✅ File controllers/auth.php EXISTS<br>";
    
    // Include dan cek class
    require_once 'controllers/auth.php';
    
    // Cek jika class auth ada
    if (class_exists('auth')) {
        echo "✅ Class 'auth' EXISTS<br>";
        
        // Get all methods in auth class
        $methods = get_class_methods('auth');
        echo "<h3>Methods in auth class:</h3>";
        echo "<pre>";
        print_r($methods);
        echo "</pre>";
        
        // Test instantiation
        try {
            $auth = new auth();
            echo "✅ Auth object created successfully<br>";
            
            // Check if login method exists
            if (method_exists($auth, 'login')) {
                echo "✅ Method 'login' EXISTS<br>";
            } else {
                echo "❌ Method 'login' NOT FOUND<br>";
            }
            
        } catch (Exception $e) {
            echo "❌ Error creating auth object: " . $e->getMessage() . "<br>";
        }
        
    } else {
        echo "❌ Class 'auth' NOT FOUND<br>";
    }
} else {
    echo "❌ File controllers/auth.php NOT FOUND<br>";
    echo "Current directory: " . __DIR__ . "<br>";
}
?>
<?php
// models/user.php - File ini ada di folder models/ di root
class User {
    private $conn;
    private $table_name = "users";

    public $id;
    public $email;
    public $password;
    public $name;
    public $role;
    public $status;
    public $activation_token;
    public $activation_expires;
    public $reset_token;
    public $reset_expires;
    public $created_at;
    public $updated_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Registrasi pengguna baru
    public function register() {
        $query = "INSERT INTO " . $this->table_name . " 
                 SET email=:email, password=:password, name=:name, 
                     activation_token=:activation_token, activation_expires=:activation_expires";
        
        $stmt = $this->conn->prepare($query);
        
        // Hash password
        $this->password = password_hash($this->password, PASSWORD_DEFAULT);
        
        // Generate token aktivasi
        $this->activation_token = bin2hex(random_bytes(32));
        $this->activation_expires = date('Y-m-d H:i:s', strtotime('+24 hours'));
        
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":password", $this->password);
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":activation_token", $this->activation_token);
        $stmt->bindParam(":activation_expires", $this->activation_expires);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Cek apakah email sudah terdaftar
    public function emailExists() {
        $query = "SELECT id, email FROM " . $this->table_name . " WHERE email = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->email);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            return true;
        }
        return false;
    }

    // Aktivasi akun
    public function activateAccount($token) {
        $query = "SELECT id, activation_expires FROM " . $this->table_name . " 
                 WHERE activation_token = ? AND status = 'pending'";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $token);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Cek masa berlaku token
            if(strtotime($row['activation_expires']) > time()) {
                $update_query = "UPDATE " . $this->table_name . " 
                               SET status = 'active', activation_token = NULL, activation_expires = NULL 
                               WHERE id = ?";
                $update_stmt = $this->conn->prepare($update_query);
                $update_stmt->bindParam(1, $row['id']);
                
                if($update_stmt->execute()) {
                    return true;
                }
            }
        }
        return false;
    }

    // Login
    public function login() {
        $query = "SELECT id, email, password, name, status, role 
                 FROM " . $this->table_name . " 
                 WHERE email = ? AND status = 'active'";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->email);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if(password_verify($this->password, $row['password'])) {
                $this->id = $row['id'];
                $this->name = $row['name'];
                $this->role = $row['role'];
                return true;
            }
        }
        return false;
    }

    // Request reset password
    public function requestPasswordReset() {
        $query = "SELECT id FROM " . $this->table_name . " WHERE email = ? AND status = 'active'";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->email);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            $this->reset_token = bin2hex(random_bytes(32));
            $this->reset_expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
            
            $update_query = "UPDATE " . $this->table_name . " 
                           SET reset_token = ?, reset_expires = ? 
                           WHERE id = ?";
            $update_stmt = $this->conn->prepare($update_query);
            $update_stmt->bindParam(1, $this->reset_token);
            $update_stmt->bindParam(2, $this->reset_expires);
            $update_stmt->bindParam(3, $row['id']);
            
            if($update_stmt->execute()) {
                return true;
            }
        }
        return false;
    }

    // Reset password
    public function resetPassword($token, $new_password) {
        $query = "SELECT id, reset_expires FROM " . $this->table_name . " 
                 WHERE reset_token = ? AND status = 'active'";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $token);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Cek masa berlaku token
            if(strtotime($row['reset_expires']) > time()) {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                
                $update_query = "UPDATE " . $this->table_name . " 
                               SET password = ?, reset_token = NULL, reset_expires = NULL 
                               WHERE id = ?";
                $update_stmt = $this->conn->prepare($update_query);
                $update_stmt->bindParam(1, $hashed_password);
                $update_stmt->bindParam(2, $row['id']);
                
                if($update_stmt->execute()) {
                    return true;
                }
            }
        }
        return false;
    }

    // Update profil
    public function updateProfile() {
        $query = "UPDATE " . $this->table_name . " 
                 SET name = :name 
                 WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":id", $this->id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Ubah password - HANYA SATU METHOD INI
    public function changePassword($current_password, $new_password) {
        // Verifikasi password saat ini
        $query = "SELECT password FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if(password_verify($current_password, $row['password'])) {
                // Hash password baru
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                
                // Update password
                $update_query = "UPDATE " . $this->table_name . " SET password = ? WHERE id = ?";
                $update_stmt = $this->conn->prepare($update_query);
                $update_stmt->bindParam(1, $hashed_password);
                $update_stmt->bindParam(2, $this->id);
                
                if($update_stmt->execute()) {
                    return true;
                }
            }
        }
        return false;
    }
}
?>
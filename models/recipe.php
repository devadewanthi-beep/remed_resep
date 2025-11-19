<?php
// models/Recipe.php - Model untuk data resep
class Recipe {
    private $conn;
    private $table_name = "recipes";

    public $id;
    public $user_id;
    public $title;
    public $description;
    public $ingredients;
    public $instructions;
    public $cooking_time;
    public $difficulty;
    public $servings;
    public $image_url;
    public $status;
    public $created_at;
    public $updated_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Create new recipe
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                 SET user_id=:user_id, title=:title, description=:description, 
                     ingredients=:ingredients, instructions=:instructions, 
                     cooking_time=:cooking_time, difficulty=:difficulty, 
                     servings=:servings, status=:status";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":user_id", $this->user_id);
        $stmt->bindParam(":title", $this->title);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":ingredients", $this->ingredients);
        $stmt->bindParam(":instructions", $this->instructions);
        $stmt->bindParam(":cooking_time", $this->cooking_time);
        $stmt->bindParam(":difficulty", $this->difficulty);
        $stmt->bindParam(":servings", $this->servings);
        $stmt->bindParam(":status", $this->status);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Read all recipes by user
    public function readByUser($user_id) {
        $query = "SELECT * FROM " . $this->table_name . " 
                 WHERE user_id = ? 
                 ORDER BY created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $user_id);
        $stmt->execute();
        
        return $stmt;
    }

    // Read single recipe
    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " 
                 WHERE id = ? 
                 LIMIT 0,1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            $this->title = $row['title'];
            $this->description = $row['description'];
            $this->ingredients = $row['ingredients'];
            $this->instructions = $row['instructions'];
            $this->cooking_time = $row['cooking_time'];
            $this->difficulty = $row['difficulty'];
            $this->servings = $row['servings'];
            $this->status = $row['status'];
            $this->created_at = $row['created_at'];
            
            return true;
        }
        return false;
    }

    // Update recipe
    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                 SET title=:title, description=:description, ingredients=:ingredients, 
                     instructions=:instructions, cooking_time=:cooking_time, 
                     difficulty=:difficulty, servings=:servings, status=:status,
                     updated_at=NOW()
                 WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":title", $this->title);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":ingredients", $this->ingredients);
        $stmt->bindParam(":instructions", $this->instructions);
        $stmt->bindParam(":cooking_time", $this->cooking_time);
        $stmt->bindParam(":difficulty", $this->difficulty);
        $stmt->bindParam(":servings", $this->servings);
        $stmt->bindParam(":status", $this->status);
        $stmt->bindParam(":id", $this->id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Delete recipe
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>
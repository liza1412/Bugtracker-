<?php
/**
 * Category Model
 * 
 * Handles all category-related database operations
 */

class Category {
    private $pdo;
    
    /**
     * Constructor
     * 
     * @param PDO $pdo Database connection
     */
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    /**
     * Get all categories
     * 
     * @return array Array of categories
     */
    public function getAll() {
        try {
            $sql = "SELECT * FROM category ORDER BY title ASC";
            $stmt = $this->pdo->query($sql);
            
            return $stmt->fetchAll();
            
        } catch (PDOException $e) {
            error_log("Error getting all categories: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Find category by ID
     * 
     * @param int $id Category ID
     * @return array|false Category data or false if not found
     */
    public function findById($id) {
        try {
            $sql = "SELECT * FROM category WHERE id_category = :id LIMIT 1";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id' => $id]);
            
            return $stmt->fetch();
            
        } catch (PDOException $e) {
            error_log("Error finding category by ID: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Create a new category
     * 
     * @param string $title Category title
     * @return int|false Category ID if successful, false otherwise
     */
    public function create($title) {
        try {
            $sql = "INSERT INTO category (title) VALUES (:title)";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':title' => $title]);
            
            return $this->pdo->lastInsertId();
            
        } catch (PDOException $e) {
            error_log("Error creating category: " . $e->getMessage());
            return false;
        }
    }
}
?>

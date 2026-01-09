<?php
/**
 * User Model
 * 
 * Handles all user-related database operations
 */

class User {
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
     * Create a new user
     * 
     * @param string $email User email
     * @param string $password Plain text password (will be hashed)
     * @param string $name User name
     * @return int|false User ID if successful, false otherwise
     */
    public function create($email, $password, $name) {
        try {
            // Hash password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            
            $sql = "INSERT INTO user (email, password, name) VALUES (:email, :password, :name)";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':email' => $email,
                ':password' => $hashedPassword,
                ':name' => $name
            ]);
            
            return $this->pdo->lastInsertId();
            
        } catch (PDOException $e) {
            error_log("Error creating user: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Find user by email
     * 
     * @param string $email User email
     * @return array|false User data or false if not found
     */
    public function findByEmail($email) {
        try {
            $sql = "SELECT * FROM user WHERE email = :email LIMIT 1";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':email' => $email]);
            
            return $stmt->fetch();
            
        } catch (PDOException $e) {
            error_log("Error finding user by email: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Find user by ID
     * 
     * @param int $id User ID
     * @return array|false User data or false if not found
     */
    public function findById($id) {
        try {
            $sql = "SELECT * FROM user WHERE id_user = :id LIMIT 1";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id' => $id]);
            
            return $stmt->fetch();
            
        } catch (PDOException $e) {
            error_log("Error finding user by ID: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get all users
     * 
     * @return array Array of users
     */
    public function getAll() {
        try {
            $sql = "SELECT id_user, name, email, created_at FROM user ORDER BY name ASC";
            $stmt = $this->pdo->query($sql);
            
            return $stmt->fetchAll();
            
        } catch (PDOException $e) {
            error_log("Error getting all users: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Verify user credentials
     * 
     * @param string $email User email
     * @param string $password Plain text password
     * @return array|false User data if credentials are valid, false otherwise
     */
    public function verifyCredentials($email, $password) {
        $user = $this->findByEmail($email);
        
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        
        return false;
    }
    
    /**
     * Check if email already exists
     * 
     * @param string $email Email to check
     * @return bool True if email exists
     */
    public function emailExists($email) {
        return $this->findByEmail($email) !== false;
    }
    
    /**
     * Update user information
     * 
     * @param int $id User ID
     * @param string $name User name
     * @param string $email User email
     * @return bool True if successful
     */
    public function update($id, $name, $email) {
        try {
            $sql = "UPDATE user SET name = :name, email = :email WHERE id_user = :id";
            $stmt = $this->pdo->prepare($sql);
            
            return $stmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':id' => $id
            ]);
            
        } catch (PDOException $e) {
            error_log("Error updating user: " . $e->getMessage());
            return false;
        }
    }
}
?>

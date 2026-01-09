<?php
/**
 * Ticket Model
 * 
 * Handles all ticket-related database operations
 */

class Ticket {
    private $pdo;
    
    // Constants for ticket status
    const STATUS_OPEN = 0;
    const STATUS_IN_PROGRESS = 1;
    const STATUS_CLOSED = 2;
    
    // Constants for priority
    const PRIORITY_LOW = 0;
    const PRIORITY_STANDARD = 1;
    const PRIORITY_HIGH = 2;
    
    /**
     * Constructor
     * 
     * @param PDO $pdo Database connection
     */
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    /**
     * Create a new ticket
     * 
     * @param string $title Ticket title
     * @param string $description Ticket description
     * @param int $priority Priority level (0=low, 1=standard, 2=high)
     * @param int $categoryId Category ID
     * @param int $creatorId Creator user ID
     * @param int|null $assigneeId Assignee user ID (optional)
     * @return int|false Ticket ID if successful, false otherwise
     */
    public function create($title, $description, $priority, $categoryId, $creatorId, $assigneeId = null) {
        try {
            $sql = "INSERT INTO ticket (title, description, priority, id_category, id_creator, id_assignee) 
                    VALUES (:title, :description, :priority, :category_id, :creator_id, :assignee_id)";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':title' => $title,
                ':description' => $description,
                ':priority' => $priority,
                ':category_id' => $categoryId,
                ':creator_id' => $creatorId,
                ':assignee_id' => $assigneeId
            ]);
            
            return $this->pdo->lastInsertId();
            
        } catch (PDOException $e) {
            error_log("Error creating ticket: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get all tickets with complete information
     * 
     * @return array Array of tickets with user and category info
     */
    public function getAll() {
        try {
            $sql = "SELECT 
                        t.id_ticket,
                        t.title,
                        t.description,
                        t.priority,
                        t.status,
                        t.created_at,
                        t.resolved_at,
                        c.title AS category_name,
                        c.id_category,
                        creator.name AS creator_name,
                        creator.id_user AS creator_id,
                        assignee.name AS assignee_name,
                        assignee.id_user AS assignee_id
                    FROM ticket t
                    INNER JOIN category c ON t.id_category = c.id_category
                    INNER JOIN user creator ON t.id_creator = creator.id_user
                    LEFT JOIN user assignee ON t.id_assignee = assignee.id_user
                    ORDER BY t.created_at DESC";
            
            $stmt = $this->pdo->query($sql);
            return $stmt->fetchAll();
            
        } catch (PDOException $e) {
            error_log("Error getting all tickets: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get tickets assigned to a specific user
     * 
     * @param int $userId User ID
     * @return array Array of tickets
     */
    public function getByAssignee($userId) {
        try {
            $sql = "SELECT 
                        t.id_ticket,
                        t.title,
                        t.description,
                        t.priority,
                        t.status,
                        t.created_at,
                        t.resolved_at,
                        c.title AS category_name,
                        c.id_category,
                        creator.name AS creator_name,
                        creator.id_user AS creator_id,
                        assignee.name AS assignee_name,
                        assignee.id_user AS assignee_id
                    FROM ticket t
                    INNER JOIN category c ON t.id_category = c.id_category
                    INNER JOIN user creator ON t.id_creator = creator.id_user
                    LEFT JOIN user assignee ON t.id_assignee = assignee.id_user
                    WHERE t.id_assignee = :user_id
                    ORDER BY t.created_at DESC";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':user_id' => $userId]);
            
            return $stmt->fetchAll();
            
        } catch (PDOException $e) {
            error_log("Error getting tickets by assignee: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get tickets by category
     * 
     * @param int $categoryId Category ID
     * @return array Array of tickets
     */
    public function getByCategory($categoryId) {
        try {
            $sql = "SELECT 
                        t.id_ticket,
                        t.title,
                        t.description,
                        t.priority,
                        t.status,
                        t.created_at,
                        t.resolved_at,
                        c.title AS category_name,
                        c.id_category,
                        creator.name AS creator_name,
                        creator.id_user AS creator_id,
                        assignee.name AS assignee_name,
                        assignee.id_user AS assignee_id
                    FROM ticket t
                    INNER JOIN category c ON t.id_category = c.id_category
                    INNER JOIN user creator ON t.id_creator = creator.id_user
                    LEFT JOIN user assignee ON t.id_assignee = assignee.id_user
                    WHERE t.id_category = :category_id
                    ORDER BY t.created_at DESC";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':category_id' => $categoryId]);
            
            return $stmt->fetchAll();
            
        } catch (PDOException $e) {
            error_log("Error getting tickets by category: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Find ticket by ID
     * 
     * @param int $id Ticket ID
     * @return array|false Ticket data or false if not found
     */
    public function findById($id) {
        try {
            $sql = "SELECT 
                        t.*,
                        c.title AS category_name,
                        creator.name AS creator_name,
                        assignee.name AS assignee_name
                    FROM ticket t
                    INNER JOIN category c ON t.id_category = c.id_category
                    INNER JOIN user creator ON t.id_creator = creator.id_user
                    LEFT JOIN user assignee ON t.id_assignee = assignee.id_user
                    WHERE t.id_ticket = :id
                    LIMIT 1";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id' => $id]);
            
            return $stmt->fetch();
            
        } catch (PDOException $e) {
            error_log("Error finding ticket by ID: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update ticket
     * 
     * @param int $id Ticket ID
     * @param string $title Title
     * @param string $description Description
     * @param int $priority Priority
     * @param int $status Status
     * @param int $categoryId Category ID
     * @param int|null $assigneeId Assignee ID (optional)
     * @return bool True if successful
     */
    public function update($id, $title, $description, $priority, $status, $categoryId, $assigneeId = null) {
        try {
            // If status is changed to closed, set resolved_at
            $resolvedAt = ($status == self::STATUS_CLOSED) ? date('Y-m-d H:i:s') : null;
            
            $sql = "UPDATE ticket 
                    SET title = :title,
                        description = :description,
                        priority = :priority,
                        status = :status,
                        id_category = :category_id,
                        id_assignee = :assignee_id,
                        resolved_at = :resolved_at
                    WHERE id_ticket = :id";
            
            $stmt = $this->pdo->prepare($sql);
            
            return $stmt->execute([
                ':title' => $title,
                ':description' => $description,
                ':priority' => $priority,
                ':status' => $status,
                ':category_id' => $categoryId,
                ':assignee_id' => $assigneeId,
                ':resolved_at' => $resolvedAt,
                ':id' => $id
            ]);
            
        } catch (PDOException $e) {
            error_log("Error updating ticket: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update ticket status only
     * 
     * @param int $id Ticket ID
     * @param int $status New status
     * @return bool True if successful
     */
    public function updateStatus($id, $status) {
        try {
            // If status is changed to closed, set resolved_at
            $resolvedAt = ($status == self::STATUS_CLOSED) ? date('Y-m-d H:i:s') : null;
            
            $sql = "UPDATE ticket 
                    SET status = :status,
                        resolved_at = :resolved_at
                    WHERE id_ticket = :id";
            
            $stmt = $this->pdo->prepare($sql);
            
            return $stmt->execute([
                ':status' => $status,
                ':resolved_at' => $resolvedAt,
                ':id' => $id
            ]);
            
        } catch (PDOException $e) {
            error_log("Error updating ticket status: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Delete ticket
     * 
     * @param int $id Ticket ID
     * @return bool True if successful
     */
    public function delete($id) {
        try {
            $sql = "DELETE FROM ticket WHERE id_ticket = :id";
            $stmt = $this->pdo->prepare($sql);
            
            return $stmt->execute([':id' => $id]);
            
        } catch (PDOException $e) {
            error_log("Error deleting ticket: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get ticket statistics
     * 
     * @return array Statistics array with counts
     */
    public function getStats() {
        try {
            $sql = "SELECT 
                        COUNT(*) as total,
                        SUM(CASE WHEN status = " . self::STATUS_OPEN . " THEN 1 ELSE 0 END) as open,
                        SUM(CASE WHEN status = " . self::STATUS_IN_PROGRESS . " THEN 1 ELSE 0 END) as in_progress,
                        SUM(CASE WHEN status = " . self::STATUS_CLOSED . " THEN 1 ELSE 0 END) as closed
                    FROM ticket";
            
            $stmt = $this->pdo->query($sql);
            return $stmt->fetch();
            
        } catch (PDOException $e) {
            error_log("Error getting ticket stats: " . $e->getMessage());
            return [
                'total' => 0,
                'open' => 0,
                'in_progress' => 0,
                'closed' => 0
            ];
        }
    }
    
    /**
     * Get status label
     * 
     * @param int $status Status code
     * @return string Status label
     */
    public static function getStatusLabel($status) {
        switch ($status) {
            case self::STATUS_OPEN:
                return 'Open';
            case self::STATUS_IN_PROGRESS:
                return 'In Progress';
            case self::STATUS_CLOSED:
                return 'Closed';
            default:
                return 'Unknown';
        }
    }
    
    /**
     * Get priority label
     * 
     * @param int $priority Priority code
     * @return string Priority label
     */
    public static function getPriorityLabel($priority) {
        switch ($priority) {
            case self::PRIORITY_LOW:
                return 'Low';
            case self::PRIORITY_STANDARD:
                return 'Standard';
            case self::PRIORITY_HIGH:
                return 'High';
            default:
                return 'Unknown';
        }
    }
}
?>

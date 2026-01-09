<?php
/**
 * Delete Ticket Controller
 * Handles AJAX requests to delete tickets
 */

header('Content-Type: application/json');

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Ticket.php';

// Check authentication
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

// Check if POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// Get and validate input
$ticketId = intval($_POST['ticket_id'] ?? 0);

if ($ticketId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid ticket ID']);
    exit;
}

try {
    $pdo = getConnection();
    $ticketModel = new Ticket($pdo);
    
    // Delete ticket
    $result = $ticketModel->delete($ticketId);
    
    if ($result) {
        echo json_encode([
            'success' => true,
            'message' => 'Ticket deleted successfully'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Failed to delete ticket'
        ]);
    }
    
} catch (Exception $e) {
    error_log("Delete ticket error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'An error occurred'
    ]);
}
?>

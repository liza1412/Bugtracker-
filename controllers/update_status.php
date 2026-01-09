<?php
/**
 * Update Status Controller
 * Handles AJAX requests to update ticket status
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
$status = intval($_POST['status'] ?? -1);

if ($ticketId <= 0 || $status < 0 || $status > 2) {
    echo json_encode(['success' => false, 'message' => 'Invalid parameters']);
    exit;
}

try {
    $pdo = getConnection();
    $ticketModel = new Ticket($pdo);
    
    // Update status
    $result = $ticketModel->updateStatus($ticketId, $status);
    
    if ($result) {
        echo json_encode([
            'success' => true,
            'message' => 'Status updated successfully'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Failed to update status'
        ]);
    }
    
} catch (Exception $e) {
    error_log("Update status error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'An error occurred'
    ]);
}
?>

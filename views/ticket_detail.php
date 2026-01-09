<?php
/**
 * Ticket Detail Page
 * Shows full ticket information
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Ticket.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../models/User.php';

// Require authentication
requireAuth();

$ticketId = intval($_GET['id'] ?? 0);

if ($ticketId <= 0) {
    header('Location: /views/dashboard.php');
    exit;
}

try {
    $pdo = getConnection();
    $ticketModel = new Ticket($pdo);
    $categoryModel = new Category($pdo);
    $userModel = new User($pdo);
    
    // Get ticket details
    $ticket = $ticketModel->findById($ticketId);
    
    if (!$ticket) {
        header('Location: /views/dashboard.php');
        exit;
    }
    
    // Get all users for assignee dropdown
    $users = $userModel->getAll();
    
} catch (Exception $e) {
    error_log("Ticket detail error: " . $e->getMessage());
    die("An error occurred while loading the ticket");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket #<?php echo $ticket['id_ticket']; ?> - BugTracker</title>
    <link rel="stylesheet" href="/public/css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="nav">
        <div class="nav-content">
            <a href="/views/dashboard.php" class="nav-brand">BugTracker</a>
            <div class="nav-user">
                <span>Welcome, <?php echo htmlspecialchars(getCurrentUserName()); ?></span>
                <a href="/views/logout.php" class="btn btn-secondary btn-small">Logout</a>
            </div>
        </div>
    </nav>
    
    <!-- Main Content -->
    <div class="container-wide">
        <!-- Back Button -->
        <div style="margin-bottom: 20px;">
            <a href="/views/dashboard.php" style="color: #48e5c2; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 8px;">
                ← Back to Dashboard
            </a>
        </div>
        
        <!-- Ticket Header -->
        <div style="background: #fcfaf9; border: 2px solid #333333; border-radius: 12px; padding: 24px; margin-bottom: 24px; box-shadow: 0 2px 8px rgba(51,51,51,0.08);">
            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 20px;">
                <div>
                    <h1 style="color: #333333; margin: 0 0 8px 0; font-size: 28px;">
                        Ticket #<?php echo $ticket['id_ticket']; ?> - <?php echo htmlspecialchars($ticket['title']); ?>
                    </h1>
                    <span style="background: #48e5c2; color: #333333; padding: 6px 12px; border-radius: 6px; font-size: 0.9rem; font-weight: 600; display: inline-block;">
                        <?php echo htmlspecialchars($ticket['category_name']); ?>
                    </span>
                </div>
                <div style="display: flex; gap: 12px;">
                    <a href="/views/ticket_form.php?id=<?php echo $ticket['id_ticket']; ?>" 
                       class="btn btn-secondary btn-small" style="background: #48e5c2; color: #333333; border: none; border-radius: 4px; font-weight: 600; padding: 10px 16px;">Edit</a>
                    <button class="btn btn-danger btn-small delete-ticket" 
                            data-ticket-id="<?php echo $ticket['id_ticket']; ?>" 
                            style="background: #333333; color: #48e5c2; border: none; border-radius: 4px; font-weight: 600; padding: 10px 16px;">Delete</button>
                </div>
            </div>
        </div>
        
        <!-- Content Grid -->
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px;">
            
            <!-- Main Content -->
            <div>
                <!-- Description -->
                <div style="background: #fcfaf9; border: 2px solid #e0dcd9; border-radius: 12px; padding: 20px; margin-bottom: 24px;">
                    <h2 style="color: #333333; margin: 0 0 16px 0; font-size: 18px; border-bottom: 2px solid #48e5c2; padding-bottom: 12px;">Description</h2>
                    <p style="color: #333333; line-height: 1.6; margin: 0; white-space: pre-wrap;">
                        <?php echo htmlspecialchars($ticket['description'] ?? 'No description provided'); ?>
                    </p>
                </div>
            </div>
            
            <!-- Sidebar -->
            <div>
                <!-- Status -->
                <div style="background: #fcfaf9; border: 2px solid #e0dcd9; border-radius: 12px; padding: 20px; margin-bottom: 20px;">
                    <h3 style="color: #333333; margin: 0 0 12px 0; font-size: 14px; font-weight: 600; text-transform: uppercase;">Status</h3>
                    <select class="form-select status-select" 
                            data-ticket-id="<?php echo $ticket['id_ticket']; ?>"
                            data-original-value="<?php echo $ticket['status']; ?>"
                            style="width: 100%; padding: 10px 12px; border-radius: 6px; border: 2px solid #48e5c2; font-weight: 500; cursor: pointer; background: #fcfaf9; color: #333333;">
                        <option value="0" <?php echo $ticket['status'] == 0 ? 'selected' : ''; ?>>🔴 Open</option>
                        <option value="1" <?php echo $ticket['status'] == 1 ? 'selected' : ''; ?>>🟡 In Progress</option>
                        <option value="2" <?php echo $ticket['status'] == 2 ? 'selected' : ''; ?>>🟢 Closed</option>
                    </select>
                </div>
                
                <!-- Priority -->
                <div style="background: #fcfaf9; border: 2px solid #e0dcd9; border-radius: 12px; padding: 20px; margin-bottom: 20px;">
                    <h3 style="color: #333333; margin: 0 0 12px 0; font-size: 14px; font-weight: 600; text-transform: uppercase;">Priority</h3>
                    <span style="background: #333333; color: #48e5c2; padding: 10px 16px; border-radius: 6px; font-weight: 600; display: inline-block;">
                        <?php echo Ticket::getPriorityLabel($ticket['priority']); ?>
                    </span>
                </div>
                
                <!-- Creator -->
                <div style="background: #fcfaf9; border: 2px solid #e0dcd9; border-radius: 12px; padding: 20px; margin-bottom: 20px;">
                    <h3 style="color: #333333; margin: 0 0 12px 0; font-size: 14px; font-weight: 600; text-transform: uppercase;">Created By</h3>
                    <p style="color: #333333; margin: 0; font-weight: 500;">
                        <?php echo htmlspecialchars($ticket['creator_name']); ?>
                    </p>
                    <p style="color: #999; margin: 4px 0 0 0; font-size: 0.9rem;">
                        <?php echo date('Y-m-d H:i', strtotime($ticket['created_at'])); ?>
                    </p>
                </div>
                
                <!-- Assignee -->
                <div style="background: #fcfaf9; border: 2px solid #e0dcd9; border-radius: 12px; padding: 20px; margin-bottom: 20px;">
                    <h3 style="color: #333333; margin: 0 0 12px 0; font-size: 14px; font-weight: 600; text-transform: uppercase;">Assignee</h3>
                    <p style="color: #333333; margin: 0; font-weight: 500;">
                        <?php echo $ticket['assignee_name'] ? htmlspecialchars($ticket['assignee_name']) : '<span style="color: #999;">Not assigned</span>'; ?>
                    </p>
                </div>
                
                <!-- Resolved Date -->
                <?php if ($ticket['resolved_at']): ?>
                <div style="background: #fcfaf9; border: 2px solid #e0dcd9; border-radius: 12px; padding: 20px; margin-bottom: 20px;">
                    <h3 style="color: #333333; margin: 0 0 12px 0; font-size: 14px; font-weight: 600; text-transform: uppercase;">Resolved</h3>
                    <p style="color: #333333; margin: 0; font-weight: 500;">
                        <?php echo date('Y-m-d H:i', strtotime($ticket['resolved_at'])); ?>
                    </p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script src="/public/js/main.js"></script>
</body>
</html>

<?php
/**
 * Dashboard Page
 * Main page showing all tickets with filters
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Ticket.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../models/User.php';

// Require authentication
requireAuth();

try {
    $pdo = getConnection();
    $ticketModel = new Ticket($pdo);
    $categoryModel = new Category($pdo);
    $userModel = new User($pdo);
    
    // Get filter
    $filter = $_GET['filter'] ?? 'all';
    $categoryFilter = $_GET['category'] ?? '';
    
    // Get tickets based on filter
    if ($filter === 'my_tickets') {
        $tickets = $ticketModel->getByAssignee(getCurrentUserId());
    } elseif ($categoryFilter) {
        $tickets = $ticketModel->getByCategory($categoryFilter);
    } else {
        $tickets = $ticketModel->getAll();
    }
    
    // Get statistics
    $stats = $ticketModel->getStats();
    
    // Get all categories for filter
    $categories = $categoryModel->getAll();
    
    // Get all users for assignee dropdown
    $users = $userModel->getAll();
    
} catch (Exception $e) {
    error_log("Dashboard error: " . $e->getMessage());
    die("An error occurred while loading the dashboard");
}

// Helper function to get status badge class
function getStatusBadgeClass($status) {
    return "badge badge-status-" . $status;
}

// Helper function to get priority badge class
function getPriorityBadgeClass($priority) {
    return "badge badge-priority-" . $priority;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - BugTracker</title>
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
        <!-- Header -->
        <div class="dashboard-header">
            <h1 class="dashboard-title">Dashboard</h1>
            <div class="dashboard-actions">
                <select id="filter" class="form-select" style="width: auto;" onchange="applyFilter()">
                    <option value="all" <?php echo $filter === 'all' ? 'selected' : ''; ?>>All Tickets</option>
                    <option value="my_tickets" <?php echo $filter === 'my_tickets' ? 'selected' : ''; ?>>My Tickets</option>
                    <optgroup label="Categories">
                        <?php foreach ($categories as $cat): ?>
                            <option value="category_<?php echo $cat['id_category']; ?>" 
                                    <?php echo $categoryFilter == $cat['id_category'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat['title']); ?>
                            </option>
                        <?php endforeach; ?>
                    </optgroup>
                </select>
                <a href="/views/ticket_form.php" class="btn btn-primary">+ New Ticket</a>
            </div>
        </div>
        
        <!-- Statistics -->
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-value"><?php echo $stats['total']; ?></div>
                <div class="stat-label">Total Tickets</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo $stats['open']; ?></div>
                <div class="stat-label">Open</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo $stats['in_progress']; ?></div>
                <div class="stat-label">In Progress</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo $stats['closed']; ?></div>
                <div class="stat-label">Closed</div>
            </div>
        </div>
        
        <!-- Tickets Table -->
        <?php if (empty($tickets)): ?>
            <div class="card">
                <div class="empty-state">
                    <div class="empty-state-icon">📋</div>
                    <div class="empty-state-text">No tickets found</div>
                    <a href="/views/ticket_form.php" class="btn btn-primary">Create your first ticket</a>
                </div>
            </div>
        <?php else: ?>
            <div class="table-container" style="background: #fcfaf9; border-radius: 12px; padding: 20px; box-shadow: 0 4px 15px rgba(51,51,51,0.1);">
                <table class="table" style="background: #fcfaf9; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(51,51,51,0.08);">
                    <thead style="background: #333333; color: #48e5c2;">
                        <tr>
                            <th style="padding: 16px; text-align: left; font-weight: 600;">#</th>
                            <th style="padding: 16px; text-align: left; font-weight: 600;">Title</th>
                            <th style="padding: 16px; text-align: left; font-weight: 600;">Category</th>
                            <th style="padding: 16px; text-align: center; font-weight: 600;">Priority</th>
                            <th style="padding: 16px; text-align: center; font-weight: 600;">Status</th>
                            <th style="padding: 16px; text-align: left; font-weight: 600;">Assignee</th>
                            <th style="padding: 16px; text-align: center; font-weight: 600;">Created</th>
                            <th style="padding: 16px; text-align: center; font-weight: 600;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tickets as $ticket): ?>
                            <tr style="border-bottom: 1px solid #e0dcd9; transition: all 0.3s ease; cursor: pointer;" onclick="window.location.href='/views/ticket_detail.php?id=<?php echo $ticket['id_ticket']; ?>';" onmouseover="this.style.background='#f0ebe7';" onmouseout="this.style.background='transparent';">
                                <td style="padding: 14px 16px; font-weight: 600; color: #48e5c2;"><?php echo $ticket['id_ticket']; ?></td>
                                <td style="padding: 14px 16px;"><strong style="color: #333333;"><?php echo htmlspecialchars(substr($ticket['title'], 0, 40)); ?><?php echo strlen($ticket['title']) > 40 ? '...' : ''; ?></strong></td>
                                <td style="padding: 14px 16px;"><span style="background: #48e5c2; color: #333333; padding: 6px 12px; border-radius: 6px; font-size: 0.85rem; font-weight: 600;"><?php echo htmlspecialchars($ticket['category_name']); ?></span></td>
                                <td style="padding: 14px 16px; text-align: center;">
                                    <span class="<?php echo getPriorityBadgeClass($ticket['priority']); ?>" style="padding: 6px 12px; border-radius: 6px; font-size: 0.85rem; font-weight: 600; display: inline-block; background: #333333; color: #48e5c2;">
                                        <?php echo Ticket::getPriorityLabel($ticket['priority']); ?>
                                    </span>
                                </td>
                                <td style="padding: 14px 16px; text-align: center;">
                                    <select class="form-select status-select" 
                                            data-ticket-id="<?php echo $ticket['id_ticket']; ?>"
                                            data-original-value="<?php echo $ticket['status']; ?>"
                                            style="width: auto; padding: 8px 12px; border-radius: 6px; border: 2px solid #48e5c2; font-weight: 500; cursor: pointer; background: #fcfaf9; color: #333333; transition: all 0.3s;">
                                        <option value="0" <?php echo $ticket['status'] == 0 ? 'selected' : ''; ?>>🔴 Open</option>
                                        <option value="1" <?php echo $ticket['status'] == 1 ? 'selected' : ''; ?>>🟡 In Progress</option>
                                        <option value="2" <?php echo $ticket['status'] == 2 ? 'selected' : ''; ?>>🟢 Closed</option>
                                    </select>
                                </td>
                                <td style="padding: 14px 16px;"><?php echo $ticket['assignee_name'] ? '<span style="background: #e0dcd9; color: #333333; padding: 6px 12px; border-radius: 6px; font-size: 0.9rem; font-weight: 500;">' . htmlspecialchars($ticket['assignee_name']) . '</span>' : '<span style="color: #999;">-</span>'; ?></td>
                                <td style="padding: 14px 16px; text-align: center; color: #333333; font-size: 0.9rem;"><?php echo date('Y-m-d', strtotime($ticket['created_at'])); ?></td>
                                <td style="padding: 14px 16px; text-align: center;">
                                    <a href="/views/ticket_form.php?id=<?php echo $ticket['id_ticket']; ?>" 
                                       class="btn btn-secondary btn-small" style="padding: 6px 10px; margin: 0 2px; background: #48e5c2; color: #333333; border: none; border-radius: 4px; font-weight: 600;">Edit</a>
                                    <button class="btn btn-danger btn-small delete-ticket" 
                                            data-ticket-id="<?php echo $ticket['id_ticket']; ?>" 
                                            style="padding: 6px 10px; margin: 0 2px; background: #333333; color: #48e5c2; border: none; border-radius: 4px; font-weight: 600;">Delete</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
    
    <script src="/public/js/main.js"></script>
    <script>
        function applyFilter() {
            const select = document.getElementById('filter');
            const value = select.value;
            
            if (value.startsWith('category_')) {
                const categoryId = value.replace('category_', '');
                window.location.href = '/views/dashboard.php?category=' + categoryId;
            } else {
                window.location.href = '/views/dashboard.php?filter=' + value;
            }
        }
    </script>
</body>
</html>

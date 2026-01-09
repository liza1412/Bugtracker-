<?php
/**
 * Ticket Form Page
 * Create or edit a ticket
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Ticket.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../models/User.php';

requireAuth();

$pdo = getConnection();
$ticketModel = new Ticket($pdo);
$categoryModel = new Category($pdo);
$userModel = new User($pdo);

$isEdit = false;
$ticket = null;
$error = '';
$success = '';

// Check if editing existing ticket
if (isset($_GET['id'])) {
    $isEdit = true;
    $ticket = $ticketModel->findById($_GET['id']);
    
    if (!$ticket) {
        header('Location: /views/dashboard.php');
        exit;
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitizeInput($_POST['title'] ?? '');
    $description = sanitizeInput($_POST['description'] ?? '');
    $priority = intval($_POST['priority'] ?? 1);
    $status = intval($_POST['status'] ?? 0);
    $categoryId = intval($_POST['category_id'] ?? 0);
    $assigneeId = !empty($_POST['assignee_id']) ? intval($_POST['assignee_id']) : null;
    
    if (empty($title) || empty($categoryId)) {
        $error = 'Title and category are required';
    } else {
        try {
            if ($isEdit) {
                $result = $ticketModel->update(
                    $ticket['id_ticket'],
                    $title,
                    $description,
                    $priority,
                    $status,
                    $categoryId,
                    $assigneeId
                );
                
                if ($result) {
                    setFlashMessage('Ticket updated successfully', 'success');
                    header('Location: /views/dashboard.php');
                    exit;
                } else {
                    $error = 'Failed to update ticket';
                }
            } else {
                $ticketId = $ticketModel->create(
                    $title,
                    $description,
                    $priority,
                    $categoryId,
                    getCurrentUserId(),
                    $assigneeId
                );
                
                if ($ticketId) {
                    setFlashMessage('Ticket created successfully', 'success');
                    header('Location: /views/dashboard.php');
                    exit;
                } else {
                    $error = 'Failed to create ticket';
                }
            }
        } catch (Exception $e) {
            $error = 'An error occurred. Please try again.';
            error_log("Ticket form error: " . $e->getMessage());
        }
    }
}

$categories = $categoryModel->getAll();
$users = $userModel->getAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $isEdit ? 'Edit' : 'New'; ?> Ticket - BugTracker</title>
    <link rel="stylesheet" href="/public/css/style.css">
</head>
<body>
    <nav class="nav">
        <div class="nav-content">
            <a href="/views/dashboard.php" class="nav-brand">BugTracker</a>
            <div class="nav-user">
                <span>Welcome, <?php echo htmlspecialchars(getCurrentUserName()); ?></span>
                <a href="/views/logout.php" class="btn btn-secondary btn-small">Logout</a>
            </div>
        </div>
    </nav>
    
    <div class="container">
        <div style="margin-bottom: 2rem;">
            <a href="/views/dashboard.php" style="color: #666; text-decoration: none;">
                ← Back to Dashboard
            </a>
        </div>
        
        <div class="card">
            <h2 class="card-title"><?php echo $isEdit ? 'Edit' : 'Create New'; ?> Ticket</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <form method="POST" action="" data-validate>
                <div class="form-group">
                    <label for="title" class="form-label">Title *</label>
                    <input 
                        type="text" 
                        id="title" 
                        name="title" 
                        class="form-input" 
                        required
                        value="<?php echo htmlspecialchars($ticket['title'] ?? ''); ?>"
                    >
                </div>
                
                <div class="form-group">
                    <label for="description" class="form-label">Description</label>
                    <textarea 
                        id="description" 
                        name="description" 
                        class="form-textarea"
                    ><?php echo htmlspecialchars($ticket['description'] ?? ''); ?></textarea>
                </div>
                
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                    <div class="form-group">
                        <label for="category_id" class="form-label">Category *</label>
                        <select id="category_id" name="category_id" class="form-select" required>
                            <option value="">Select category</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id_category']; ?>"
                                        <?php echo ($ticket['id_category'] ?? '') == $cat['id_category'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['title']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="priority" class="form-label">Priority</label>
                        <select id="priority" name="priority" class="form-select">
                            <option value="0" <?php echo ($ticket['priority'] ?? 1) == 0 ? 'selected' : ''; ?>>Low</option>
                            <option value="1" <?php echo ($ticket['priority'] ?? 1) == 1 ? 'selected' : ''; ?>>Standard</option>
                            <option value="2" <?php echo ($ticket['priority'] ?? 1) == 2 ? 'selected' : ''; ?>>High</option>
                        </select>
                    </div>
                    
                    <?php if ($isEdit): ?>
                    <div class="form-group">
                        <label for="status" class="form-label">Status</label>
                        <select id="status" name="status" class="form-select">
                            <option value="0" <?php echo $ticket['status'] == 0 ? 'selected' : ''; ?>>Open</option>
                            <option value="1" <?php echo $ticket['status'] == 1 ? 'selected' : ''; ?>>In Progress</option>
                            <option value="2" <?php echo $ticket['status'] == 2 ? 'selected' : ''; ?>>Closed</option>
                        </select>
                    </div>
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="assignee_id" class="form-label">Assign To</label>
                        <select id="assignee_id" name="assignee_id" class="form-select">
                            <option value="">Unassigned</option>
                            <?php foreach ($users as $user): ?>
                                <option value="<?php echo $user['id_user']; ?>"
                                        <?php echo ($ticket['id_assignee'] ?? '') == $user['id_user'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($user['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                    <button type="submit" class="btn btn-primary">Save Ticket</button>
                    <a href="/views/dashboard.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
    
    <script src="/public/js/main.js"></script>
</body>
</html>


<?php
require_once '../config/db.php';
session_start();


// Handle notification actions
if (isset($_POST['action'])) {
    // Send a new notification
    if ($_POST['action'] === 'create') {
        $message = $_POST['message'];
        
        // Check if we're sending to all users or a specific user
        if (isset($_POST['send_to_all']) && $_POST['send_to_all'] === 'true') {
            // Send to all users
            try {
                // Get all user IDs
                $userStmt = $pdo->query("SELECT id FROM users");
                $users = $userStmt->fetchAll(PDO::FETCH_COLUMN);
                
                // Insert a notification for each user
                $stmt = $pdo->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)");
                $successCount = 0;
                
                foreach ($users as $user_id) {
                    $stmt->execute([$user_id, $message]);
                    $successCount++;
                }
                
                $success_message = "Notification sent successfully to {$successCount} users!";
            } catch (PDOException $e) {
                $error_message = "Error sending notifications: " . $e->getMessage();
            }
        } else {
            // Send to specific user
            $user_id = isset($_POST['user_id']) ? $_POST['user_id'] : null;
            
            if ($user_id) {
                try {
                    $stmt = $pdo->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)");
                    $stmt->execute([$user_id, $message]);
                    $success_message = "Notification sent successfully!";
                } catch (PDOException $e) {
                    $error_message = "Error sending notification: " . $e->getMessage();
                }
            } else {
                $error_message = "Please select a user to send the notification to.";
            }
        }
    }
    
    // Delete a notification
    if ($_POST['action'] === 'delete') {
        $notification_id = $_POST['notification_id'];
        
        try {
            $stmt = $pdo->prepare("DELETE FROM notifications WHERE id = ?");
            $stmt->execute([$notification_id]);
            $success_message = "Notification deleted successfully!";
        } catch (PDOException $e) {
            $error_message = "Error deleting notification: " . $e->getMessage();
        }
    }
    
    // Mark as read
    if ($_POST['action'] === 'mark_read') {
        $notification_id = $_POST['notification_id'];
        
        try {
            $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE id = ?");
            $stmt->execute([$notification_id]);
            $success_message = "Notification marked as read!";
        } catch (PDOException $e) {
            $error_message = "Error updating notification: " . $e->getMessage();
        }
    }
    
    // Bulk actions
    if ($_POST['action'] === 'bulk_delete' && isset($_POST['notification_ids'])) {
        $ids = implode(',', array_map('intval', $_POST['notification_ids']));
        
        try {
            $stmt = $pdo->prepare("DELETE FROM notifications WHERE id IN ($ids)");
            $stmt->execute();
            $success_message = "Selected notifications deleted successfully!";
        } catch (PDOException $e) {
            $error_message = "Error deleting notifications: " . $e->getMessage();
        }
    }
}

// Fetch all notifications with user information
$notifications = $pdo->query("
    SELECT n.*, u.name as user_name 
    FROM notifications n
    JOIN users u ON n.user_id = u.id
    ORDER BY n.created_at DESC
")->fetchAll(PDO::FETCH_ASSOC);

// Fetch all users for the dropdown
$users = $pdo->query("SELECT id, name FROM users ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);

// Count unread notifications
$unread_count = 0;
foreach ($notifications as $notification) {
    if (!$notification['is_read']) {
        $unread_count++;
    }
}
?> 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flexity Admin - Notifications</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/admin-notifications.css">
    <link rel="stylesheet" href="../assets/css/admin-common.css">
   
   
<link rel="icon" type="image/png" href="../assets/images/logo/favicon.png">
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-logo">
            <h1 class="logo"><img src="../assets/images/logo/flexity-light.png" alt="Flexity" style="height:28px;width:auto;max-width:100%;vertical-align:middle"></h1>
        </div>
        <ul class="sidebar-menu">
            <li><a href="admin_dashboard.php"><i class="fas fa-tachometer-alt"></i> <span>Dashboard</span></a></li>
            <li><a href="admin_users.php"><i class="fas fa-users"></i> <span>Users</span></a></li>
            <li><a href="admin_classes.php"><i class="fas fa-calendar-alt"></i> <span>Classes</span></a></li>
            <li><a href="admin_trainers.php"><i class="fas fa-user-tie"></i> <span>Trainers</span></a></li>
            <li><a href="admin_notifications.php" class="active"><i class="fas fa-bell"></i> <span>Notifications</span></a></li>
            <li><a href="admin_payments.php"><i class="fas fa-credit-card"></i> <span>Payments</span></a></li>
            <li><a href="../auth/admin-logout.php"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="topbar">
            <h1 class="page-title">Notifications Management</h1>
            <div class="admin-profile">
                <div class="admin-avatar">A</div>
                <div class="admin-info">
                    <strong>Admin</strong>
                </div>
            </div>
        </div>

        <!-- Success or Error Messages -->
        <?php if (isset($success_message)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?= $success_message ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($error_message)): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> <?= $error_message ?>
            </div>
        <?php endif; ?>

        <!-- Statistics -->
        <div class="dashboard-grid">
            <div class="stat-card">
                <div class="stat-card-header">
                    <div class="stat-card-title">TOTAL NOTIFICATIONS</div>
                    <div class="stat-card-icon"><i class="fas fa-bell"></i></div>
                </div>
                <div class="stat-card-value"><?= count($notifications) ?></div>
                <div class="stat-card-desc">Notifications in system</div>
            </div>
            <div class="stat-card">
                <div class="stat-card-header">
                    <div class="stat-card-title">UNREAD NOTIFICATIONS</div>
                    <div class="stat-card-icon"><i class="fas fa-envelope"></i></div>
                </div>
                <div class="stat-card-value"><?= $unread_count ?></div>
                <div class="stat-card-desc">Waiting to be read</div>
            </div>
            <div class="stat-card">
                <div class="stat-card-header">
                    <div class="stat-card-title">USERS</div>
                    <div class="stat-card-icon"><i class="fas fa-users"></i></div>
                </div>
                <div class="stat-card-value"><?= count($users) ?></div>
                <div class="stat-card-desc">Total registered users</div>
            </div>
        </div>

        <!-- Create New Notification -->
        <div class="data-card">
            <div class="data-card-header">
                <h2 class="data-card-title">Send New Notification</h2>
            </div>
            <form method="POST" action="">
                <input type="hidden" name="action" value="create">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="user_id">Select User</label>
                        <select name="user_id" id="user_id" class="form-control" required>
                            <option value="">Select a user</option>
                            <?php foreach ($users as $user): ?>
                                <option value="<?= $user['id'] ?>"><?= $user['name'] ?></option>
                            <?php endforeach; ?>
                            <option value="all">All Users</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="message">Notification Message</label>
                        <textarea name="message" id="message" class="form-control" rows="4" required placeholder="Enter notification message..."></textarea>
                    </div>
                </div>
                <div class="form-buttons">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Send Notification
                    </button>
                </div>
            </form>
        </div>

        <!-- All Notifications -->
        <div class="data-card">
            <div class="data-card-header">
                <h2 class="data-card-title">All Notifications</h2>
            </div>
            
            <?php if (count($notifications) > 0): ?>
                <!-- Bulk Actions -->
                <div class="bulk-actions">
                    <form id="bulkForm" method="POST" action="">
                        <input type="hidden" name="action" value="bulk_delete">
                        <button type="button" id="bulkDelete" class="btn btn-secondary" disabled>
                            <i class="fas fa-trash"></i> Delete Selected
                        </button>
                    </form>
                </div>
                
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th style="width: 50px;">
                                <input type="checkbox" id="selectAll">
                            </th>
                            <th>User</th>
                            <th>Message</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($notifications as $notification): ?>
                            <tr class="<?= !$notification['is_read'] ? 'notification-unread' : '' ?>">
                                <td>
                                    <input type="checkbox" class="notification-checkbox" name="notification_ids[]" form="bulkForm" value="<?= $notification['id'] ?>">
                                </td>
                                <td><?= $notification['user_name'] ?></td>
                                <td><?= htmlspecialchars($notification['message']) ?></td>
                                <td>
                                    <?php if ($notification['is_read']): ?>
                                        <span class="badge badge-success">Read</span>
                                    <?php else: ?>
                                        <span class="badge badge-warning">Unread</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= date('M d, Y H:i', strtotime($notification['created_at'])) ?></td>
                                <td class="action-buttons">
                                    <?php if (!$notification['is_read']): ?>
                                        <form method="POST" action="" style="display: inline;">
                                            <input type="hidden" name="action" value="mark_read">
                                            <input type="hidden" name="notification_id" value="<?= $notification['id'] ?>">
                                            <button type="submit" class="btn-read" title="Mark as Read">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                    <form method="POST" action="" style="display: inline;">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="notification_id" value="<?= $notification['id'] ?>">
                                        <button type="submit" class="btn-delete" title="Delete" onclick="return confirm('Are you sure you want to delete this notification?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No notifications found.</p>
            <?php endif; ?>
        </div>
    </div>

  <script src="../assets/js/admin-common.js"></script>
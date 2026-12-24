<?php
require_once '../config/db.php';
session_start();
include '../user/header.php';


$user_id = $_SESSION['user_id'];

// Handle marking notifications as read
if (isset($_GET['mark_read']) && is_numeric($_GET['mark_read'])) {
    $notification_id = $_GET['mark_read'];
    $mark_read = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?");
    $mark_read->execute([$notification_id, $user_id]);
    
    // Redirect to remove the query parameter
    header("Location: notification.php");
    exit();
}

// Handle marking all notifications as read
if (isset($_GET['mark_all_read'])) {
    $mark_all_read = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = ?");
    $mark_all_read->execute([$user_id]);
    
    // Redirect to remove the query parameter
    header("Location: notification.php");
    exit();
}

// Get user notifications with pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$notifications_per_page = 10;
$offset = ($page - 1) * $notifications_per_page;

// Get total count for pagination
$count_query = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ?");
$count_query->execute([$user_id]);
$total_notifications = $count_query->fetchColumn();
$total_pages = ceil($total_notifications / $notifications_per_page);

// Get notifications for current page
$notifications_query = $pdo->prepare("
    SELECT id, message, is_read, created_at
    FROM notifications
    WHERE user_id = ?
    ORDER BY created_at DESC
    LIMIT ? OFFSET ?
");
$notifications_query->execute([$user_id, $notifications_per_page, $offset]);
$notifications = $notifications_query->fetchAll();

// Count unread notifications
$unread_query = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0");
$unread_query->execute([$user_id]);
$unread_count = $unread_query->fetchColumn();

// Get user info for navbar
$user_query = $pdo->prepare("SELECT name FROM users WHERE id = ?");
$user_query->execute([$user_id]);
$user = $user_query->fetch();

// Function to format date for notifications
function formatNotificationDate($date) {
    $notification_date = new DateTime($date);
    $now = new DateTime();
    $interval = $notification_date->diff($now);
    
    if ($interval->days == 0) {
        if ($interval->h == 0) {
            if ($interval->i == 0) {
                return "Just now";
            }
            return $interval->i . " minute" . ($interval->i != 1 ? "s" : "") . " ago";
        }
        return $interval->h . " hour" . ($interval->h != 1 ? "s" : "") . " ago";
    } elseif ($interval->days == 1) {
        return "Yesterday";
    } elseif ($interval->days < 7) {
        return $interval->days . " days ago";
    } else {
        return $notification_date->format('M j, Y');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications | Flexity Gym</title>
    <link rel="stylesheet" href="../assets/css/notifications.css">
   
<link rel="icon" type="image/png" href="../assets/images/logo/favicon.png">
</head>
<body>
   <!-- Main Content -->
    <div class="container">
        <div class="page-header">
            <h2>Notifications</h2>
            <p>Stay updated with important gym information</p>
        </div>
        
        <div class="notification-container">
            <div class="notification-header">
                <div class="notification-count">
                    <?php if ($unread_count > 0): ?>
                        You have <?= $unread_count ?> unread notification<?= $unread_count != 1 ? 's' : '' ?>
                    <?php else: ?>
                        All caught up!
                    <?php endif; ?>
                </div>
                
                <?php if ($unread_count > 0): ?>
                    <a href="?mark_all_read=1" class="mark-all-read">Mark all as read</a>
                <?php endif; ?>
            </div>
            
            <div class="notification-list">
                <?php if (count($notifications) > 0): ?>
                    <?php foreach ($notifications as $notification): ?>
                        <div class="notification-item <?= $notification['is_read'] ? '' : 'unread' ?>">
                            <div class="notification-content">
                                <div class="notification-message">
                                    <?= htmlspecialchars($notification['message']) ?>
                                </div>
                                <div class="notification-time">
                                    <?= formatNotificationDate($notification['created_at']) ?>
                                </div>
                            </div>
                            <div class="notification-actions">
                                <?php if (!$notification['is_read']): ?>
                                    <a href="?mark_read=<?= $notification['id'] ?>" class="mark-read">Mark as read</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    
                    <?php if ($total_pages > 1): ?>
                        <div class="pagination">
                            <?php if ($page > 1): ?>
                                <a href="?page=<?= $page - 1 ?>">Previous</a>
                            <?php else: ?>
                                <span class="disabled">Previous</span>
                            <?php endif; ?>
                            
                            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                <?php if ($i == $page): ?>
                                    <span class="current"><?= $i ?></span>
                                <?php else: ?>
                                    <a href="?page=<?= $i ?>"><?= $i ?></a>
                                <?php endif; ?>
                            <?php endfor; ?>
                            
                            <?php if ($page < $total_pages): ?>
                                <a href="?page=<?= $page + 1 ?>">Next</a>
                            <?php else: ?>
                                <span class="disabled">Next</span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    
                <?php else: ?>
                    <div class="notification-empty">
                        <p>You don't have any notifications yet.</p>
                        <div>Check back later for updates about your membership, classes, and more.</div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php
include '../user/footer.php';
?>  
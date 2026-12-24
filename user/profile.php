<?php  
require_once '../config/db.php';
// Start session
session_start();
include '../user/header.php';

// Get user data
$userId = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Get user's membership
$membershipStmt = $pdo->prepare("
    SELECT m.*, mt.name as membership_name, mt.price, mt.benefits 
    FROM memberships m 
    JOIN membership_types mt ON m.membership_type_id = mt.id 
    WHERE m.user_id = ? AND m.status = 'active' 
    ORDER BY m.end_date DESC 
    LIMIT 1
");
$membershipStmt->execute([$userId]);
$membership = $membershipStmt->fetch(PDO::FETCH_ASSOC);

// Get user's booked classes
$classesStmt = $pdo->prepare("
    SELECT c.*, t.name as trainer_name 
    FROM classes c 
    JOIN class_bookings cb ON c.id = cb.class_id 
    LEFT JOIN trainers t ON c.trainer_id = t.id 
    WHERE cb.user_id = ? 
    ORDER BY c.date, c.time
");
$classesStmt->execute([$userId]);
$classes = $classesStmt->fetchAll(PDO::FETCH_ASSOC);

// Get user's health stats
$healthStatsStmt = $pdo->prepare("
    SELECT * FROM health_stats 
    WHERE user_id = ? 
    ORDER BY recorded_at DESC 
    LIMIT 5
");
$healthStatsStmt->execute([$userId]);
$healthStats = $healthStatsStmt->fetchAll(PDO::FETCH_ASSOC);

// Get user's payment history
$paymentsStmt = $pdo->prepare("
    SELECT * FROM payments 
    WHERE user_id = ? 
    ORDER BY date DESC
");
$paymentsStmt->execute([$userId]);
$payments = $paymentsStmt->fetchAll(PDO::FETCH_ASSOC);

// Get unread notifications
$notificationsStmt = $pdo->prepare("
    SELECT * FROM notifications 
    WHERE user_id = ? AND is_read = 0 
    ORDER BY created_at DESC
");
$notificationsStmt->execute([$userId]);
$notifications = $notificationsStmt->fetchAll(PDO::FETCH_ASSOC);

// Mark notifications as read
if (count($notifications) > 0) {
    $markReadStmt = $pdo->prepare("
        UPDATE notifications 
        SET is_read = 1 
        WHERE user_id = ? AND is_read = 0
    ");
    $markReadStmt->execute([$userId]);
}

// Function to format date
function formatDate($date) {
    return date('M d, Y', strtotime($date));
}

// Function to format time
function formatTime($time) {
    return date('h:i A', strtotime($time));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Flexity</title>
    <link rel="stylesheet" href="../assets/css/profile.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="icon" type="image/png" href="../assets/images/logo/favicon.png">
</head>
<body>
    <!-- Profile Container -->
    <div class="profile-container">
        <div class="profile-header">
            <h1 class="profile-title">Welcome, <?php echo htmlspecialchars($user['name']); ?></h1>
            <?php if ($user['role'] == 'admin'): ?>
                <div class="badge badge-success">Admin</div>
            <?php endif; ?>
        </div>

        <?php if (count($notifications) > 0): ?>
            <div class="profile-section">
                <div class="section-header">
                    <h2 class="section-title">New Notifications</h2>
                </div>
                <?php foreach ($notifications as $notification): ?>
                    <div class="notification-item">
                        <div class="notification-message"><?php echo htmlspecialchars($notification['message']); ?></div>
                        <div class="notification-time"><?php echo date('M d, Y h:i A', strtotime($notification['created_at'])); ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Personal Information -->
        <div class="profile-section">
            <div class="section-header">
                <h2 class="section-title">Personal Information</h2>
            </div>
            <div class="profile-info">
                <div class="info-item">
                    <div class="info-label">Name</div>
                    <div class="info-value"><?php echo htmlspecialchars($user['name']); ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Email</div>
                    <div class="info-value"><?php echo htmlspecialchars($user['email']); ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Account Type</div>
                    <div class="info-value"><?php echo ucfirst($user['role']); ?></div>
                </div>
            </div>
        </div>

        <!-- Membership Information -->
        <div class="profile-section">
            <div class="section-header">
                <h2 class="section-title">Membership Details</h2>
                <?php if (!$membership): ?>
                    <a href="payments.php" class="btn btn-primary">Get Membership</a>
                <?php endif; ?>
            </div>
            <?php if ($membership): ?>
                <div class="profile-info">
                    <div class="info-item">
                        <div class="info-label">Plan</div>
                        <div class="info-value"><?php echo htmlspecialchars($membership['membership_name']); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Status</div>
                        <div class="info-value">
                            <?php if ($membership['status'] == 'active'): ?>
                                <span class="badge badge-success">Active</span>
                            <?php elseif ($membership['status'] == 'expired'): ?>
                                <span class="badge badge-danger">Expired</span>
                            <?php else: ?>
                                <span class="badge badge-warning">Canceled</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Price</div>
                        <div class="info-value"><?php echo rupiah($membership['price']); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Start Date</div>
                        <div class="info-value"><?php echo formatDate($membership['start_date']); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">End Date</div>
                        <div class="info-value"><?php echo formatDate($membership['end_date']); ?></div>
                    </div>
                </div>
                <div class="info-item" style="margin-top: 20px;">
                    <div class="info-label">Benefits</div>
                    <div class="info-value"><?php echo nl2br(htmlspecialchars($membership['benefits'])); ?></div>
                </div>
            <?php else: ?>
                <p>You don't have an active membership. Purchase a membership to access gym facilities and classes.</p>
            <?php endif; ?>
        </div>

        <!-- Booked Classes -->
        <div class="profile-section">
            <div class="section-header">
                <h2 class="section-title">My Classes</h2>
                <a href="book_class.php" class="btn btn-secondary">Book More Classes</a>
            </div>
            <?php if (count($classes) > 0): ?>
                <?php foreach ($classes as $class): ?>
                    <div class="class-card">
                        <div class="class-header">
                            <h3 class="class-title"><?php echo htmlspecialchars($class['class_name']); ?></h3>
                            <span class="class-date">
                                <?php echo formatDate($class['date']); ?> at <?php echo formatTime($class['time']); ?>
                            </span>
                        </div>
                        <div class="class-details">
                            <p><?php echo htmlspecialchars($class['description']); ?></p>
                            <p>Trainer: <?php echo htmlspecialchars($class['trainer_name']); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>You haven't booked any classes yet. Check out our class schedule to book your first class!</p>
            <?php endif; ?>
        </div>

        <!-- Health Stats -->
        <?php if (count($healthStats) > 0): ?>
            <div class="profile-section">
                <div class="section-header">
                    <h2 class="section-title">Health Statistics</h2>
                    <a href="health_stats.php" class="btn btn-secondary">Add New</a>
                </div>
                <div class="health-stats-grid">
                    <?php foreach ($healthStats as $stat): ?>
                        <div class="stat-card">
                             <div class="stat-value"><?php echo $stat['weight']; ?> kg</div>
                            <div class="stat-label">Weight</div>
                            <div class="stat-date"><?php echo date('M d, Y', strtotime($stat['recorded_at'])); ?></div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-value"><?php echo $stat['bmi']; ?></div>
                            <div class="stat-label">BMI</div>
                            <div class="stat-date"><?php echo date('M d, Y', strtotime($stat['recorded_at'])); ?></div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-value"><?php echo $stat['heart_rate']; ?> bpm</div>
                            <div class="stat-label">Heart Rate</div>
                            <div class="stat-date"><?php echo date('M d, Y', strtotime($stat['recorded_at'])); ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Payment History -->
        <div class="profile-section">
            <div class="section-header">
                <h2 class="section-title">Payment History</h2>
            </div>
            <?php if (count($payments) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Description</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($payments as $payment): ?>
                            <tr>
                                <td><?php echo date('M d, Y', strtotime($payment['date'])); ?></td>
                                <td><?php echo rupiah($payment['amount']); ?></td>
                                <td>
                                    <?php 
                                    echo $payment['description'] 
                                        ? htmlspecialchars($payment['description']) 
                                        : 'Membership Payment'; 
                                    ?>
                                </td>
                                <td>
                                    <?php if ($payment['status'] == 'paid'): ?>
                                        <span class="badge badge-success">Paid</span>
                                    <?php elseif ($payment['status'] == 'pending'): ?>
                                        <span class="badge badge-warning">Pending</span>
                                    <?php else: ?>
                                        <span class="badge badge-danger">Failed</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No payment history found.</p>
            <?php endif; ?>
        </div>

    </div>
</body>
</html>
<?php
include '../user/footer.php';
?>

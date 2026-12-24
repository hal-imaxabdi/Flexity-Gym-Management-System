<?php
require_once '../config/db.php';
session_start();
include '../user/header.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user bookings
$bookings = $pdo->prepare("
    SELECT cb.id, c.class_name, c.date, c.time
    FROM class_bookings cb
    JOIN classes c ON cb.class_id = c.id
    WHERE cb.user_id = ?
    ORDER BY c.date, c.time
");
$bookings->execute([$user_id]);
$results = $bookings->fetchAll();

/// Get user info
$user_query = $pdo->prepare("SELECT name FROM users WHERE id = ?");
$user_query->execute([$user_id]);
$user = $user_query->fetch();

$name = $user['name'] ?? 'Member';
// Check for success message
$success_message = $_SESSION['success_message'] ?? '';
unset($_SESSION['success_message']);
?>
<!DOCTYPE html> 
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Flexity Gym</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
        <link rel="stylesheet" href="../assets/css/dashboard.css">
<link rel="icon" type="image/png" href="../assets/images/logo/favicon.png">
</head>
<body>
   <!-- Image Slider -->
   <div class="slider-container">
        <div class="slider-arrow prev" onclick="changeSlide(-1)">
            <i class="fas fa-chevron-left"></i>
        </div>
        <div class="slider">
            <div class="slide" style="background-image: url('../assets/images/3.jpg');">
                <div class="slide-content">
                    <h2>Transform Your Body, Transform Your Life</h2>
                    <p>Join our expert-led fitness classes designed to help you reach your goals faster.</p>
                    <a href="book_class.php" class="slider-btn">Book a Class Now</a>
                </div>
            </div>
            <div class="slide" style="background-image: url('../assets/images/2.jpg');">
                <div class="slide-content">
                    <h2>Strength Comes From Within</h2>
                    <p>Our state-of-the-art equipment and personalized training sessions can help you build muscle and confidence.</p>
                    <a href="health_stats.php" class="slider-btn">Track Your Progress</a>
                </div>
            </div>
            <div class="slide" style="background-image: url('../assets/images/4.jpg');">
                <div class="slide-content">
                    <h2>Fitness Is Not a Destination, It's a Way of Life</h2>
                    <p>Embrace the journey with our supportive community and expert trainers.</p>
                    <a href="book_class.php" class="slider-btn">Explore Classes</a>
                </div>
            </div>
        </div>
        <div class="slider-arrow next" onclick="changeSlide(1)">
            <i class="fas fa-chevron-right"></i>
        </div>
        <div class="slider-controls">
            <div class="slider-dot active" onclick="goToSlide(0)"></div>
            <div class="slider-dot" onclick="goToSlide(1)"></div>
            <div class="slider-dot" onclick="goToSlide(2)"></div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container">
        <div class="page-header">
            <h2>Welcome, <?= htmlspecialchars($name) ?></h2>
            <p>Manage your fitness journey</p>
        </div>

        <?php if (!empty($success_message)): ?>
            <div class="alert alert-success">
                <p><?= $success_message ?></p>
            </div>
        <?php endif; ?>

        <div class="card">
            <h3><i class="fas fa-calendar-check"></i> My Upcoming Classes</h3>
            <?php if ($results): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Class</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($results as $r): ?>
                            <tr>
                                <td><?= htmlspecialchars($r['class_name']) ?></td>
                                <td><?= date('F j, Y', strtotime($r['date'])) ?></td>
                                <td><?= date('g:i A', strtotime($r['time'])) ?></td>
                                <td>
                                    <a href="book_class.php?booking_id=<?= $r['id'] ?>" class="btn btn-danger" data-confirm="Are you sure you want to cancel this class?">Cancel</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="no-data">
                    <p>You don't have any upcoming classes.</p>
                    <a href="book_class.php" class="btn btn-primary">Book a Class</a>
                </div>
            <?php endif; ?>
        </div>

        <div class="dashboard-actions">
            <div class="action-grid">
                <a href="book_class.php" class="card">
                    <i class="fas fa-dumbbell"></i>
                    <h3>Book a Class</h3>
                    <p>Browse and reserve your spot in our fitness classes.</p>
                </a>
                
                <a href="health_stats.php" class="card">
                    <i class="fas fa-chart-line"></i>
                    <h3>Health Statistics</h3>
                    <p>Track your fitness progress and health metrics.</p>
                </a>
                <a href="payments.php" class="card">
                    <i class="fas fa-credit-card"></i>
                    <h3>Payment History</h3>
                    <p>View your payment records and membership details.</p>
                </a>
            </div>
        </div>
    </div>
 <?php
include '../user/footer.php';
?>
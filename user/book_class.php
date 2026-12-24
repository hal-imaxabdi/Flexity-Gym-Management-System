<?php
require_once '../config/db.php';
session_start();
include '../user/header.php';

$user_id = $_SESSION['user_id'];
$message = '';
$message_type = '';

// Handle class booking
if (isset($_POST['book_class'])) {
    $class_id = $_POST['class_id'];

    // Prevent duplicate booking
    $check = $pdo->prepare("SELECT * FROM class_bookings WHERE user_id = ? AND class_id = ?");
    $check->execute([$user_id, $class_id]);
    
    if (!$check->fetch()) {
        $stmt = $pdo->prepare("INSERT INTO class_bookings (user_id, class_id) VALUES (?, ?)");
        if ($stmt->execute([$user_id, $class_id])) {
            $message = "Class booked successfully!";
            $message_type = "success";
        } else {
            $message = "Error booking class. Please try again.";
            $message_type = "error";
        }
    } else {
        $message = "You have already booked this class.";
        $message_type = "error";
    }
}

// Handle class cancellation
if (isset($_POST['cancel_booking'])) {
    $booking_id = $_POST['booking_id'];
    
    $stmt = $pdo->prepare("DELETE FROM class_bookings WHERE id = ? AND user_id = ?");
    if ($stmt->execute([$booking_id, $user_id])) {
        $message = "Class booking cancelled successfully!";
        $message_type = "success";
    } else {
        $message = "Error cancelling booking. Please try again.";
        $message_type = "error";
    }
}

// Get available classes with trainer info and seats count
$classes_query = "
    SELECT 
        c.id, 
        c.class_name, 
        c.description,
        c.date, 
        c.time, 
        t.name AS trainer_name,
        t.specialization AS trainer_specialization,
        (SELECT COUNT(*) FROM class_bookings WHERE class_id = c.id) AS booked_seats,
        30 - (SELECT COUNT(*) FROM class_bookings WHERE class_id = c.id) AS seats_left
    FROM 
        classes c
    LEFT JOIN 
        trainers t ON c.trainer_id = t.id
    WHERE 
        c.date >= CURDATE()
    ORDER BY 
        c.date, c.time
";
$classes = $pdo->query($classes_query)->fetchAll();

// Get user's booked classes
$bookings_query = "
    SELECT 
        cb.id AS booking_id,
        c.id AS class_id,
        c.class_name, 
        c.date, 
        c.time, 
        t.name AS trainer_name
    FROM 
        class_bookings cb
    JOIN 
        classes c ON cb.class_id = c.id
    LEFT JOIN 
        trainers t ON c.trainer_id = t.id
    WHERE 
        cb.user_id = ?
    ORDER BY 
        c.date, c.time
";
$stmt = $pdo->prepare($bookings_query);
$stmt->execute([$user_id]);
$user_bookings = $stmt->fetchAll();

// Get user info for header
$user_query = $pdo->prepare("SELECT name FROM users WHERE id = ?");
$user_query->execute([$user_id]);
$user = $user_query->fetch();
$first_name = explode(' ', $user['name'])[0] ?? 'Member';
?>
<!DOCTYPE html> 
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Book a Class | Flexity Gym</title>
    <link rel="stylesheet" href="../assets/css/book-class.css">
<link rel="icon" type="image/png" href="../assets/images/logo/favicon.png">
</head>
<body>
    
    <!-- Main Content -->
    <div class="container">
        <div class="page-header">
            <h2>Fitness Classes</h2>
            <p>Welcome, <?= $first_name ?>! Browse and manage your fitness classes</p>
        </div>

        <?php if (!empty($message)): ?>
            <div class="alert alert-<?= $message_type ?>">
                <p><?= $message ?></p>
            </div>
        <?php endif; ?>

        <div class="tab-container">
            <div class="tab-buttons">
                <button class="tab-button active" data-tab="available-classes">Available Classes</button>
                <button class="tab-button" data-tab="my-bookings">My Bookings</button>
            </div>

            <!-- Available Classes Tab -->
            <div class="tab-content active" id="available-classes">
                <?php if (empty($classes)): ?>
                    <div class="no-data">
                        <i>📅</i>
                        <p>No classes currently available.</p>
                    </div>
                <?php else: ?>
                    <div class="classes-container">
                        <?php foreach ($classes as $class): 
                            $is_booked = false;
                            foreach ($user_bookings as $booking) {
                                if ($booking['class_id'] == $class['id']) {
                                    $is_booked = true;
                                    break;
                                }
                            }
                            
                            $today = date('Y-m-d');
                            $class_date = $class['date'];
                            $badge_class = ($class_date == $today) ? 'badge-today' : 'badge-upcoming';
                            $badge_text = ($class_date == $today) ? 'Today' : 'Upcoming';
                            
                            // Calculate capacity percentage
                            $capacity_percent = ($class['booked_seats'] / 30) * 100;
                            
                            // Get trainer initials for avatar
                            $trainer_name = $class['trainer_name'];
                            $trainer_initials = '';
                            $name_parts = explode(' ', $trainer_name);
                            if (count($name_parts) >= 2) {
                                $trainer_initials = strtoupper(substr($name_parts[0], 0, 1) . substr($name_parts[1], 0, 1));
                            } else {
                                $trainer_initials = strtoupper(substr($trainer_name, 0, 2));
                            }
                        ?>
                            <div class="class-card">
                                <div class="class-card-header">
                                    <span class="class-badge <?= $badge_class ?>"><?= $badge_text ?></span>
                                    <h3 class="class-title"><?= htmlspecialchars($class['class_name']) ?></h3>
                                    <div class="class-time">
                                        <?= date('l, F j, Y', strtotime($class['date'])) ?> at <?= date('g:i A', strtotime($class['time'])) ?>
                                    </div>
                                </div>
                                <div class="class-card-body">
                                    <div class="class-description">
                                        <?= htmlspecialchars($class['description']) ?>
                                    </div>
                                    <div class="trainer-info">
                                        <div class="trainer-avatar"><?= $trainer_initials ?></div>
                                        <div class="trainer-details">
                                            <div class="trainer-name"><?= htmlspecialchars($class['trainer_name']) ?></div>
                                            <?php if (!empty($class['trainer_specialization'])): ?>
                                                <div class="trainer-spec"><?= htmlspecialchars($class['trainer_specialization']) ?></div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    
                                    <div class="seats-info">
                                        <?php if ($class['seats_left'] > 10): ?>
                                            <span class="seats-left seats-available"><?= $class['seats_left'] ?> seats available</span>
                                        <?php elseif ($class['seats_left'] > 0): ?>
                                            <span class="seats-left seats-limited">Only <?= $class['seats_left'] ?> seats left!</span>
                                        <?php else: ?>
                                            <span class="seats-left seats-full">Class Full</span>
                                        <?php endif; ?>
                                        <span><?= $class['booked_seats'] ?>/30 booked</span>
                                    </div>
                                    
                                    <div class="capacity-bar">
                                        <div class="capacity-fill" style="width: <?= $capacity_percent ?>%"></div>
                                    </div>
                                    
                                    <?php if ($is_booked): ?>
                                        <button class="btn btn-disabled" disabled>Already Booked</button>
                                    <?php elseif ($class['seats_left'] > 0): ?>
                                        <button class="btn btn-primary book-now-btn" 
                                                data-class-id="<?= $class['id'] ?>" 
                                                data-class-name="<?= htmlspecialchars($class['class_name']) ?>"
                                                data-class-date="<?= date('l, F j, Y', strtotime($class['date'])) ?>"
                                                data-class-time="<?= date('g:i A', strtotime($class['time'])) ?>">
                                            Book Now
                                        </button>
                                    <?php else: ?>
                                        <button class="btn btn-disabled" disabled>Class Full</button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- My Bookings Tab -->
            <div class="tab-content" id="my-bookings">
                <?php if (empty($user_bookings)): ?>
                    <div class="no-data">
                        <i>📋</i>
                        <p>You haven't booked any classes yet.</p>
                    </div>
                <?php else: ?>
                    <div class="bookings-section">
                        <h3>Your Upcoming Classes</h3>
                        <table class="bookings-table">
                            <thead>
                                <tr>
                                    <th>Class</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Trainer</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($user_bookings as $booking): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($booking['class_name']) ?></td>
                                        <td><?= date('l, F j, Y', strtotime($booking['date'])) ?></td>
                                        <td><?= date('g:i A', strtotime($booking['time'])) ?></td>
                                        <td><?= htmlspecialchars($booking['trainer_name']) ?></td>
                                        <td>
                                            <button class="btn btn-danger cancel-booking-btn" 
                                                    data-booking-id="<?= $booking['booking_id'] ?>"
                                                    data-class-name="<?= htmlspecialchars($booking['class_name']) ?>"
                                                    data-class-date="<?= date('l, F j, Y', strtotime($booking['date'])) ?>"
                                                    data-class-time="<?= date('g:i A', strtotime($booking['time'])) ?>">
                                                Cancel
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Booking Confirmation Modal -->
    <div class="modal" id="bookingModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Confirm Booking</h3>
                <button class="close-modal">&times;</button>
            </div>
            <p>Are you sure you want to book this class?</p>
            <div id="bookingDetails">
                <p><strong>Class:</strong> <span id="modalClassName"></span></p>
                <p><strong>Date:</strong> <span id="modalClassDate"></span></p>
                <p><strong>Time:</strong> <span id="modalClassTime"></span></p>
            </div>
            <div class="modal-buttons">
                <button class="btn" id="cancelBookingBtn" style="background-color: #333; color: #fff;">Cancel</button>
                <form method="post" id="bookingForm">
                    <input type="hidden" name="class_id" id="bookingClassId">
                    <button type="submit" class="btn btn-primary" name="book_class">Confirm Booking</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Cancel Booking Confirmation Modal -->
    <div class="modal" id="cancelModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Cancel Booking</h3>
                <button class="close-modal">&times;</button>
            </div>
            <p>Are you sure you want to cancel your booking for this class?</p>
            <div id="cancelDetails">
                <p><strong>Class:</strong> <span id="modalCancelClassName"></span></p>
                <p><strong>Date:</strong> <span id="modalCancelClassDate"></span></p>
                <p><strong>Time:</strong> <span id="modalCancelClassTime"></span></p>
            </div>
            <div class="modal-buttons">
                <button class="btn" id="cancelCancelBtn" style="background-color: #333; color: #fff;">No, Keep Booking</button>
                <form method="post" id="cancelForm">
                    <input type="hidden" name="booking_id" id="cancelBookingId">
                    <button type="submit" class="btn btn-danger" name="cancel_booking">Yes, Cancel Booking</button>
                </form>
            </div>
        </div>
    </div> 
<script src="../assets/js/book-class.js"></script>    
<?php
// Include footer
include '../user/footer.php';
?>

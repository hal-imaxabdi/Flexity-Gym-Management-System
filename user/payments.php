<?php
require_once '../config/db.php';
session_start();
// Include header
include '../user/header.php';

$user_id = $_SESSION['user_id'];
$error_message = '';
$success_message = '';

// Fetch user info
$user_query = $pdo->prepare("SELECT id, name, email FROM users WHERE id = ?");
$user_query->execute([$user_id]);
$user = $user_query->fetch();

// Fetch membership types
$membership_types_query = $pdo->query("SELECT * FROM membership_types ORDER BY price ASC");
$membership_types = $membership_types_query->fetchAll();

// Check for active membership
$membership_query = $pdo->prepare("
    SELECT m.*, mt.name as membership_name, mt.price, mt.benefits
    FROM memberships m
    JOIN membership_types mt ON m.membership_type_id = mt.id
    WHERE m.user_id = ? AND m.status = 'active'
    ORDER BY m.end_date DESC 
    LIMIT 1
");
$membership_query->execute([$user_id]);
$active_membership = $membership_query->fetch();

// Fetch payment history
$payment_history_query = $pdo->prepare("
    SELECT p.*, mt.name as membership_name 
    FROM payments p
    LEFT JOIN memberships m ON p.id = (
        SELECT mb.id FROM memberships mb WHERE mb.user_id = p.user_id AND 
        DATE(mb.created_at) = DATE(p.date) LIMIT 1
    )
    LEFT JOIN membership_types mt ON m.membership_type_id = mt.id
    WHERE p.user_id = ?
    ORDER BY p.date DESC
");
$payment_history_query->execute([$user_id]);
$payment_history = $payment_history_query->fetchAll();

// Process new membership purchase
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['purchase_membership'])) {
    $membership_type_id = $_POST['membership_type_id'];
    $payment_method = $_POST['payment_method'];
    
    // Validate inputs
    if (empty($membership_type_id) || empty($payment_method)) {
        $error_message = "All fields are required.";
    } else {
        // Get membership details
        $membership_query = $pdo->prepare("SELECT * FROM membership_types WHERE id = ?");
        $membership_query->execute([$membership_type_id]);
        $membership_type = $membership_query->fetch();
        
        if (!$membership_type) {
            $error_message = "Invalid membership selected.";
        } else {
            // Start transaction
            $pdo->beginTransaction();
            
            try {
                // Calculate dates
                $start_date = date('Y-m-d');
                $end_date = date('Y-m-d', strtotime("+{$membership_type['duration_months']} months"));
                
                // Check if user already has an active membership
                if ($active_membership) {
                    // Update the status of the existing membership to 'expired'
                    $update_old_membership = $pdo->prepare("
                        UPDATE memberships 
                        SET status = 'expired' 
                        WHERE user_id = ? AND status = 'active'
                    ");
                    $update_old_membership->execute([$user_id]);
                }
                
                // Create new membership
                $create_membership = $pdo->prepare("
                    INSERT INTO memberships 
                    (user_id, membership_type_id, start_date, end_date, status) 
                    VALUES (?, ?, ?, ?, 'active')
                ");
                $create_membership->execute([$user_id, $membership_type_id, $start_date, $end_date]);
                
                // Record payment
                $create_payment = $pdo->prepare("
                    INSERT INTO payments 
                    (user_id, amount, status, date) 
                    VALUES (?, ?, 'paid', NOW())
                ");
                $create_payment->execute([$user_id, $membership_type['price']]);
                
                // Create notification
                $notification_message = "Your {$membership_type['name']} membership has been successfully activated.";
                $create_notification = $pdo->prepare("
                    INSERT INTO notifications 
                    (user_id, message, is_read, created_at) 
                    VALUES (?, ?, 0, NOW())
                ");
                $create_notification->execute([$user_id, $notification_message]);
                
                $pdo->commit();
                $success_message = "Membership purchased successfully!";
                
                // Refresh active membership data
                $membership_query->execute([$user_id]);
                $active_membership = $membership_query->fetch();
                
                // Refresh payment history
                $payment_history_query->execute([$user_id]);
                $payment_history = $payment_history_query->fetchAll();
                
            } catch (Exception $e) {
                $pdo->rollBack();
                $error_message = "An error occurred: " . $e->getMessage();
            }
        }
    }
}

// Process payment for a specific service or product (e.g., personal training, supplement, etc.)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['make_payment'])) {
    $payment_amount = floatval($_POST['payment_amount']);
    $payment_description = trim($_POST['payment_description']);
    $payment_method = $_POST['payment_method'];
    
    // Validate inputs
    if ($payment_amount <= 0 || empty($payment_description) || empty($payment_method)) {
        $error_message = "Please enter a valid amount and description.";
    } else {
        // Start transaction
        $pdo->beginTransaction();
        
        try {
            // Record payment
            $create_payment = $pdo->prepare("
                INSERT INTO payments 
                (user_id, amount, status, date, description) 
                VALUES (?, ?, 'paid', NOW(), ?)
            ");
            $create_payment->execute([$user_id, $payment_amount, $payment_description]);
            
            // Create notification
            $notification_message = "Your payment of " . rupiah($payment_amount) . " for {$payment_description} has been processed successfully.";
            $create_notification = $pdo->prepare("
                INSERT INTO notifications 
                (user_id, message, is_read, created_at) 
                VALUES (?, ?, 0, NOW())
            ");
            $create_notification->execute([$user_id, $notification_message]);
            
            $pdo->commit();
            $success_message = "Payment processed successfully!";
            
            // Refresh payment history
            $payment_history_query->execute([$user_id]);
            $payment_history = $payment_history_query->fetchAll();
            
        } catch (Exception $e) {
            $pdo->rollBack();
            $error_message = "An error occurred: " . $e->getMessage();
        }
    }
}

// Add the description column to payments table if it doesn't exist
try {
    $check_column = $pdo->query("SHOW COLUMNS FROM payments LIKE 'description'");
    if ($check_column->rowCount() == 0) {
        $pdo->exec("ALTER TABLE payments ADD COLUMN description TEXT DEFAULT NULL AFTER status");
    }
} catch (Exception $e) {
    // Silently handle this, as it's just a schema modification check
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payments | Flexity Gym</title>
    <link rel="stylesheet" href="../assets/css/payments.css">  
<link rel="icon" type="image/png" href="../assets/images/logo/favicon.png">
</head>
<body>
     <!-- Main Content -->
    <div class="container">
         <div class="page-header">
            <h2>Payments</h2>
            <p>Manage your payments and membership subscriptions</p>
        </div>
        
        <?php if (!empty($error_message)): ?>
            <div class="alert alert-danger">
                <p><?= htmlspecialchars($error_message) ?></p>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($success_message)): ?>
            <div class="alert alert-success">
                <p><?= htmlspecialchars($success_message) ?></p>
            </div>
        <?php endif; ?>
        
        <div class="payments-container">
            <div class="payment-section">
                <?php if ($active_membership): ?>
                <div class="active-membership">
                    <h4>Active Membership</h4>
                    <div class="membership-info">
                        <p>
                            <span class="label">Membership:</span>
                            <span class="value"><?= htmlspecialchars($active_membership['membership_name']) ?></span>
                        </p>
                        <p>
                            <span class="label">Valid Until:</span>
                            <span class="value"><?= date('F j, Y', strtotime($active_membership['end_date'])) ?></span>
                        </p>
                    </div>
                </div>
                <?php endif; ?>
                
                <div class="tab-container">
                    <div class="tabs">
                        <div class="tab active" data-tab="membership">Memberships</div>
                        <div class="tab" data-tab="other-payment">Other Payments</div>
                    </div>
                    
                    <!-- Membership Tab -->
                    <div id="membership-tab" class="tab-content active">
                        <div class="payment-card">
                            <h3>Choose a Membership Plan</h3>
                            <form method="POST" action="" id="membership-form">
                                <input type="hidden" name="membership_type_id" id="selected_membership_id" value="">
                                <input type="hidden" name="payment_method" id="membership_payment_method" value="">
                                
                                <div class="membership-plans">
                                    <?php foreach ($membership_types as $type): ?>
                                    <div class="membership-plan" data-id="<?= $type['id'] ?>">
                                        <div class="plan-header">
                                            <div class="plan-name"><?= htmlspecialchars($type['name']) ?></div>
                                            <div class="plan-price"><?= rupiah($type['price']) ?></div>
                                        </div>
                                        <div class="plan-duration"><?= $type['duration_months'] ?> Month<?= $type['duration_months'] > 1 ? 's' : '' ?></div>
                                        <div class="plan-benefits"><?= nl2br(htmlspecialchars($type['benefits'])) ?></div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                                
                                <div class="form-group" style="margin-top: 20px;">
                                    <label>Payment Method</label>
                                    <div class="payment-methods" id="membership-payment-methods">
                                        <div class="payment-method" data-method="credit_card">
                                            <div class="payment-method-icon">💳</div>
                                            <div class="payment-method-name">Credit Card</div>
                                        </div>
                                        <div class="payment-method" data-method="paypal">
                                            <div class="payment-method-icon">🅿</div>
                                            <div class="payment-method-name">PayPal</div>
                                        </div>
                                        <div class="payment-method" data-method="bank_transfer">
                                            <div class="payment-method-icon">🏦</div>
                                            <div class="payment-method-name">Bank Transfer</div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-actions">
                                    <button type="submit" name="purchase_membership" class="btn-payment">Purchase Membership</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Other Payments Tab -->
                    <div id="other-payment-tab" class="tab-content">
                        <div class="payment-card">
                            <h3>Make a Payment</h3>
                            <form method="POST" action="" id="payment-form">
                                <div class="form-group">
                                    <label for="payment_amount">Amount (Rp)</label>
                                    <input type="number" id="payment_amount" name="payment_amount" step="0.01" min="0.01" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="payment_description">Description</label>
                                    <textarea id="payment_description" name="payment_description" required></textarea>
                                </div>
                                
                                <div class="form-group">
                                    <label>Payment Method</label>
                                    <div class="payment-methods" id="other-payment-methods">
                                        <div class="payment-method" data-method="credit_card">
                                            <div class="payment-method-icon">💳</div>
                                            <div class="payment-method-name">Credit Card</div>
                                        </div>
                                        <div class="payment-method" data-method="paypal">
                                            <div class="payment-method-icon">🅿</div>
                                            <div class="payment-method-name">PayPal</div>
                                        </div>
                                        <div class="payment-method" data-method="bank_transfer">
                                            <div class="payment-method-icon">🏦</div>
                                            <div class="payment-method-name">Bank Transfer</div>
                                        </div>
                                    </div>
                                    <input type="hidden" name="payment_method" id="other_payment_method" value="">
                                </div>
                                
                                <div class="form-actions">
                                    <button type="submit" name="make_payment" class="btn-payment">Process Payment</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="payment-section">
                <div class="payment-card">
                    <h3>Payment History</h3>
                    <?php if (count($payment_history) > 0): ?>
                    <table class="payment-history">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Description</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($payment_history as $payment): ?>
                            <tr>
                                <td><?= date('M d, Y', strtotime($payment['date'])) ?></td>
                                <td>
                                    <?php 
                                    if (!empty($payment['description'])) {
                                        echo htmlspecialchars($payment['description']);
                                    } elseif (!empty($payment['membership_name'])) {
                                        echo htmlspecialchars($payment['membership_name']) . ' Membership';
                                    } else {
                                        echo 'Payment';
                                    }
                                    ?>
                                </td>
                                <td class="payment-amount"><?= rupiah($payment['amount']) ?></td>
                                <td>
                                    <span class="payment-status status-<?= strtolower($payment['status']) ?>">
                                        <?= ucfirst($payment['status']) ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php else: ?>
                    <div class="empty-state">
                        <p>No payment history available.</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<script src="../assets/js/payment.js"></script>
</body>
</html>
<?php
// Include footer
include '../user/footer.php';
?>

<?php
include "../config/db.php";
session_start();


// Initialize variables
$success_message = '';
$error_message = '';

// Handle payment actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Add new payment
    if (isset($_POST['add_payment'])) {
        $user_id = $_POST['user_id'];
        $amount = $_POST['amount'];
        $status = $_POST['status'];
        $description = $_POST['description'];
        
        try {
            $stmt = $pdo->prepare("INSERT INTO payments (user_id, amount, status, description) VALUES (?, ?, ?, ?)");
            $stmt->execute([$user_id, $amount, $status, $description]);
            $success_message = "Payment added successfully!";
        } catch (PDOException $e) {
            $error_message = "Error adding payment: " . $e->getMessage();
        }
    }
    
    // Edit payment
    if (isset($_POST['edit_payment'])) {
        $payment_id = $_POST['payment_id'];
        $user_id = $_POST['user_id'];
        $amount = $_POST['amount'];
        $status = $_POST['status'];
        $description = $_POST['description'];
        
        try {
            $stmt = $pdo->prepare("UPDATE payments SET user_id = ?, amount = ?, status = ?, description = ? WHERE id = ?");
            $stmt->execute([$user_id, $amount, $status, $description, $payment_id]);
            $success_message = "Payment updated successfully!";
        } catch (PDOException $e) {
            $error_message = "Error updating payment: " . $e->getMessage();
        }
    }
    
    // Delete payment
    if (isset($_POST['delete_payment'])) {
        $payment_id = $_POST['payment_id'];
        
        try {
            $stmt = $pdo->prepare("DELETE FROM payments WHERE id = ?");
            $stmt->execute([$payment_id]);
            $success_message = "Payment deleted successfully!";
        } catch (PDOException $e) {
            $error_message = "Error deleting payment: " . $e->getMessage();
        }
    }
}

// Get payment to edit
$payment_to_edit = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $payment_id = $_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM payments WHERE id = ?");
    $stmt->execute([$payment_id]);
    $payment_to_edit = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Fetch all payments with user information
$stmt = $pdo->query("
    SELECT p.*, u.name as user_name 
    FROM payments p
    JOIN users u ON p.user_id = u.id
    ORDER BY p.date DESC
");
$payments = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch all users for dropdown
$stmt = $pdo->query("SELECT id, name FROM users ORDER BY name");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate total revenue
$stmt = $pdo->query("SELECT SUM(amount) as total FROM payments WHERE status = 'paid'");
$total_revenue = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

// Get payment stats
$stmt = $pdo->query("SELECT COUNT(*) as count, status FROM payments GROUP BY status");
$payment_stats = $stmt->fetchAll(PDO::FETCH_ASSOC);
$payment_stats_array = [];
foreach ($payment_stats as $stat) {
    $payment_stats_array[$stat['status']] = $stat['count'];
}
$paid_count = $payment_stats_array['paid'] ?? 0;
$pending_count = $payment_stats_array['pending'] ?? 0;
$failed_count = $payment_stats_array['failed'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flexity Admin - Payments</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/admin_payments.css">
    <link rel="stylesheet" href="../assets/css/admin-common.css">
   
<link rel="icon" type="image/png" href="../assets/images/logo/favicon.png">
</head> 
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-logo">
            <div class="logo"><img src="../assets/images/logo/flexity-light.png" alt="Flexity" style="height:28px;width:auto;max-width:100%;vertical-align:middle"></div>
        </div>
        <ul class="sidebar-menu">
            <li><a href="../admin/admin_dashboard.php"><i class="fas fa-tachometer-alt"></i> <span>Dashboard</span></a></li>
            <li><a href="../admin/admin_users.php"><i class="fas fa-users"></i> <span>Users</span></a></li>
            <li><a href="../admin/admin_classes.php" class="active"><i class="fas fa-calendar-alt"></i> <span>Classes</span></a></li>
            <li><a href="../admin/admin_trainers.php"><i class="fas fa-user-tie"></i> <span>Trainers</span></a></li>
            <li><a href="../admin/admin_notifications.php"><i class="fas fa-bell"></i> <span>Notifications</span></a></li>
            <li><a href="../admin/admin_payments.php"><i class="fas fa-credit-card"></i> <span>Payments</span></a></li>
            <li><a href="../auth/admin-logout.php"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Topbar -->
        <div class="topbar">
            <h1 class="page-title">Payments Management</h1>
            <div class="admin-profile">
                <div class="admin-avatar">
                    <?php echo substr($_SESSION['name'] ?? 'A', 0, 1); ?>
                </div>
                <div class="admin-name">
                    <?php echo $_SESSION['name'] ?? 'Admin'; ?>
                </div>
            </div>
        </div>

        <!-- Alert Messages -->
        <?php if (!empty($success_message)): ?>
            <div class="alert alert-success">
                <?php echo $success_message; ?>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($error_message)): ?>
            <div class="alert alert-danger">
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <!-- Stats Overview -->
        <div class="dashboard-grid">
            <div class="stat-card">
                <div class="stat-card-header">
                    <div class="stat-card-title">TOTAL REVENUE</div>
                    <div class="stat-card-icon">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                </div>
                <div class="stat-card-value"><?php echo rupiah($total_revenue); ?></div>
                <div class="stat-card-desc">All time payment revenue</div>
            </div>
            <div class="stat-card">
                <div class="stat-card-header">
                    <div class="stat-card-title">PAID PAYMENTS</div>
                    <div class="stat-card-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
                <div class="stat-card-value"><?php echo $paid_count; ?></div>
                <div class="stat-card-desc">Successfully processed payments</div>
            </div>
            <div class="stat-card">
                <div class="stat-card-header">
                    <div class="stat-card-title">PENDING PAYMENTS</div>
                    <div class="stat-card-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
                <div class="stat-card-value"><?php echo $pending_count; ?></div>
                <div class="stat-card-desc">Awaiting confirmation</div>
            </div>
            <div class="stat-card">
                <div class="stat-card-header">
                    <div class="stat-card-title">FAILED PAYMENTS</div>
                    <div class="stat-card-icon">
                        <i class="fas fa-times-circle"></i>
                    </div>
                </div>
                <div class="stat-card-value"><?php echo $failed_count; ?></div>
                <div class="stat-card-desc">Payment processing issues</div>
            </div>
        </div>

        <!-- Payments Table -->
        <div class="data-table-container">
            <div class="table-header">
                <h2 class="table-title">Payment Records</h2>
                <div class="table-actions">
                    <button class="action-button" id="openAddModal">
                        <i class="fas fa-plus"></i> Add Payment
                    </button>
                </div>
            </div>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Member Name</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Description</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($payments as $payment): ?>
                        <tr>
                            <td><?php echo $payment['id']; ?></td>
                            <td><?php echo htmlspecialchars($payment['user_name']); ?></td>
                            <td><?php echo rupiah($payment['amount']); ?></td>
                            <td>
                                <span class="table-status status-<?php echo $payment['status']; ?>">
                                    <?php echo ucfirst($payment['status']); ?>
                                </span>
                            </td>
                            <td><?php echo htmlspecialchars($payment['description'] ?? 'N/A'); ?></td>
                            <td><?php echo date('M d, Y', strtotime($payment['date'])); ?></td>
                            <td class="table-actions-cell">
                                <a href="?edit=<?php echo $payment['id']; ?>" class="table-action-btn edit-btn">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this payment?');">
                                    <input type="hidden" name="payment_id" value="<?php echo $payment['id']; ?>">
                                    <button type="submit" name="delete_payment" class="table-action-btn delete-btn">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($payments)): ?>
                        <tr>
                            <td colspan="7" style="text-align: center;">No payment records found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Payment Modal -->
    <div class="modal-container" id="addPaymentModal">
        <div class="modal">
            <div class="modal-header">
                <h3 class="modal-title">Add New Payment</h3>
                <button class="close-modal" id="closeAddModal">&times;</button>
            </div>
            <form method="POST" action="">
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Member</label>
                        <select name="user_id" class="form-select" required>
                            <option value="">Select Member</option>
                            <?php foreach ($users as $user): ?>
                                <option value="<?php echo $user['id']; ?>"><?php echo htmlspecialchars($user['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Amount (Rp)</label>
                        <input type="number" name="amount" class="form-control" step="0.01" min="0" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="paid">Paid</option>
                            <option value="pending">Pending</option>
                            <option value="failed">Failed</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" id="cancelAddPayment">Cancel</button>
                    <button type="submit" name="add_payment" class="btn btn-primary">Add Payment</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Payment Modal -->
    <?php if ($payment_to_edit): ?>
    <div class="modal-container show" id="editPaymentModal">
        <div class="modal">
            <div class="modal-header">
                <h3 class="modal-title">Edit Payment</h3>
                <a href="../admin/admin_payments.php" class="close-modal">&times;</a>
            </div>
            <form method="POST" action="">
                <div class="modal-body">
                    <input type="hidden" name="payment_id" value="<?php echo $payment_to_edit['id']; ?>">
                    <div class="form-group">
                        <label class="form-label">Member</label>
                        <select name="user_id" class="form-select" required>
                            <?php foreach ($users as $user): ?>
                                <option value="<?php echo $user['id']; ?>" <?php echo ($user['id'] == $payment_to_edit['user_id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($user['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Amount (Rp)</label>
                        <input type="number" name="amount" class="form-control" step="0.01" min="0" value="<?php echo $payment_to_edit['amount']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="paid" <?php echo ($payment_to_edit['status'] == 'paid') ? 'selected' : ''; ?>>Paid</option>
                            <option value="pending" <?php echo ($payment_to_edit['status'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                            <option value="failed" <?php echo ($payment_to_edit['status'] == 'failed') ? 'selected' : ''; ?>>Failed</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3"><?php echo htmlspecialchars($payment_to_edit['description'] ?? ''); ?></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <a href="../admin/admin_payments.php" class="btn btn-secondary">Cancel</a>
                    <button type="submit" name="edit_payment" class="btn btn-primary">Update Payment</button>
                </div>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <script>
        // Modal control for Add Payment
        const addPaymentModal = document.getElementById('addPaymentModal');
        const openAddModalBtn = document.getElementById('openAddModal');
        const closeAddModalBtn = document.getElementById('closeAddModal');
        const cancelAddPaymentBtn = document.getElementById('cancelAddPayment');
        
        openAddModalBtn.addEventListener('click', () => {
            addPaymentModal.classList.add('show');
        });
        
        closeAddModalBtn.addEventListener('click', () => {
            addPaymentModal.classList.remove('show');
        });
        
        cancelAddPaymentBtn.addEventListener('click', () => {
            addPaymentModal.classList.remove('show');
        });
        
        // Auto-hide alert messages after 5 seconds
        const alertMessages = document.querySelectorAll('.alert');
        if (alertMessages.length > 0) {
            setTimeout(() => {
                alertMessages.forEach(alert => {
                    alert.style.display = 'none';
                });
            }, 5000);
        }
    </script>
</body>
</html>

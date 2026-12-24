<?php
include "../config/db.php";

// Initialize variables
$edit_user = null;
$error_message = null;
$success_message = null;
$action = $_GET['action'] ?? null;
$user_id = $_GET['id'] ?? null;

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    
    if ($action === 'add') {
        $password = $_POST['password'];
        if (empty($name) || empty($email) || empty($password)) {
            $error_message = "All fields are required";
        } else {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $error_message = "Email already exists";
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
                $success_message = $stmt->execute([$name, $email, $hashed_password, $role]) ? "User added successfully" : "Error adding user";
            }
        }
    } elseif ($action === 'update') {
        $user_id = $_POST['user_id'];
        if (empty($name) || empty($email)) {
            $error_message = "Name and email are required";
        } else {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
            $stmt->execute([$email, $user_id]);
            if ($stmt->fetch()) {
                $error_message = "Email already exists";
            } else {
                $query = "UPDATE users SET name = ?, email = ?, role = ?" . (!empty($_POST['password']) ? ", password = ?" : "") . " WHERE id = ?";
                $params = !empty($_POST['password']) ? [$name, $email, $role, password_hash($_POST['password'], PASSWORD_DEFAULT), $user_id] : [$name, $email, $role, $user_id];
                $stmt = $pdo->prepare($query);
                $success_message = $stmt->execute($params) ? "User updated successfully" : "Error updating user";
                $action = $stmt->execute($params) ? null : $action;
            }
        }
    }
}

// Handle delete action
if ($action === 'delete' && $user_id) {
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $success_message = $stmt->execute([$user_id]) ? "User successfully deleted." : "Error deleting user.";
    header("Location: admin_users.php");
    exit;
}

// Get user data for edit/view
if ($action === 'edit' && $user_id) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $edit_user = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$edit_user) {
        $error_message = "User not found";
        $action = null;
    }
} elseif ($action === 'view' && $user_id) {
    $stmt = $pdo->prepare("SELECT u.*, m.id AS membership_id, mt.name AS membership_name, m.start_date, m.end_date, m.status AS membership_status
                           FROM users u LEFT JOIN memberships m ON u.id = m.user_id LEFT JOIN membership_types mt ON m.membership_type_id = mt.id WHERE u.id = ?");
    $stmt->execute([$user_id]);
    $view_user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $stmt = $pdo->prepare("SELECT cb.*, c.class_name, c.date, c.time FROM class_bookings cb JOIN classes c ON cb.class_id = c.id WHERE cb.user_id = ? ORDER BY c.date DESC, c.time DESC");
    $stmt->execute([$user_id]);
    $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $stmt = $pdo->prepare("SELECT * FROM payments WHERE user_id = ? ORDER BY date DESC");
    $stmt->execute([$user_id]);
    $payments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (!$view_user) {
        $error_message = "User not found";
        $action = null;
    }
}

// Get all users
$users = $pdo->query("SELECT * FROM users ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
$admin_count = count(array_filter($users, fn($user) => $user['role'] === 'admin'));

// Common form fields function
function renderFormFields($edit_user = null, $action = 'add') {
    ?>
    <div class="form-grid">
        <div class="form-group">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" class="form-control" value="<?php echo $edit_user ? htmlspecialchars($edit_user['name']) : ''; ?>" required>
        </div>
        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" class="form-control" value="<?php echo $edit_user ? htmlspecialchars($edit_user['email']) : ''; ?>" required>
        </div>
    </div>
    <div class="form-grid">
        <div class="form-group">
            <label for="password"><?php echo $action === 'add' ? 'Password' : 'New Password (leave blank to keep current)'; ?></label>
            <input type="password" id="password" name="password" class="form-control" <?php echo $action === 'add' ? 'required' : ''; ?>>
        </div>
        <div class="form-group">
            <label for="role">Role</label>
            <select id="role" name="role" class="form-control">
                <option value="user" <?php echo ($edit_user && $edit_user['role'] === 'user') ? 'selected' : ''; ?>>Member</option>
                <option value="admin" <?php echo ($edit_user && $edit_user['role'] === 'admin') ? 'selected' : ''; ?>>Admin</option>
            </select>
        </div>
    </div>
    <?php
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flexity Admin - Users</title>
    <link rel="stylesheet" href="../assets/css/admin-users.css">
    <link rel="stylesheet" href="../assets/css/admin-common.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<link rel="icon" type="image/png" href="../assets/images/logo/favicon.png">
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-logo"><h1 class="logo"><img src="../assets/images/logo/flexity-light.png" alt="Flexity" style="height:28px;width:auto;max-width:100%;vertical-align:middle"></h1></div>
        <ul class="sidebar-menu">
            <li><a href="admin_dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="admin_users.php" class="active"><i class="fas fa-users"></i> Users</a></li>
            <li><a href="admin_classes.php"><i class="fas fa-calendar-alt"></i> Classes</a></li>
            <li><a href="admin_trainers.php"><i class="fas fa-user-tie"></i> Trainers</a></li>
            <li><a href="admin_notifications.php"><i class="fas fa-bell"></i> Notifications</a></li>
            <li><a href="admin_payments.php"><i class="fas fa-credit-card"></i> Payments</a></li>
            <li><a href="../auth/admin-logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="topbar">
            <h1 class="page-title">Users Management</h1>
            <div class="admin-profile">
                <div class="admin-avatar">A</div>
                <div class="admin-info"><strong>Admin</strong></div>
            </div>
        </div>

        <?php if ($success_message): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $success_message; ?></div>
        <?php endif; ?>
        <?php if ($error_message): ?>
        <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo $error_message; ?></div>
        <?php endif; ?>

        <?php if ($action === 'add' || ($action === 'edit' && $edit_user)): ?>
        <div class="data-card">
            <div class="data-card-header"><h2 class="data-card-title"><?php echo $action === 'add' ? 'Add New User' : 'Edit User'; ?></h2></div>
            <form method="POST" action="admin_users.php">
                <input type="hidden" name="action" value="<?php echo $action === 'add' ? 'add' : 'update'; ?>">
                <?php if ($action === 'edit'): ?>
                <input type="hidden" name="user_id" value="<?php echo $edit_user['id']; ?>">
                <?php endif; ?>
                <?php renderFormFields($edit_user, $action); ?>
                <div class="form-buttons">
                    <a href="admin_users.php" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary"><?php echo $action === 'add' ? 'Add User' : 'Update User'; ?></button>
                </div>
            </form>
        </div>
        <?php elseif ($action === 'view' && isset($view_user)): ?>
        <div class="data-card">
            <div class="data-card-header">
                <h2 class="data-card-title">User Profile: <?php echo htmlspecialchars($view_user['name']); ?></h2>
                <div class="data-card-action"><a href="admin_users.php?action=edit&id=<?php echo $view_user['id']; ?>">Edit User</a></div>
            </div>
            <div class="user-profile">
                <div>
                    <div class="user-info">
                        <h3>Account Information</h3>
                        <div class="info-row"><div class="info-label">Name:</div><div class="info-value"><?php echo htmlspecialchars($view_user['name']); ?></div></div>
                        <div class="info-row"><div class="info-label">Email:</div><div class="info-value"><?php echo htmlspecialchars($view_user['email']); ?></div></div>
                        <div class="info-row"><div class="info-label">Role:</div><div class="info-value"><?php echo $view_user['role'] == 'admin' ? '<span class="badge badge-danger">Admin</span>' : '<span class="badge badge-success">Member</span>'; ?></div></div>
                    </div>
                    <div class="user-info">
                        <h3>Membership Details</h3>
                        <?php if (isset($view_user['membership_id'])): ?>
                        <div class="info-row"><div class="info-label">Type:</div><div class="info-value"><?php echo htmlspecialchars($view_user['membership_name']); ?></div></div>
                        <div class="info-row"><div class="info-label">Start Date:</div><div class="info-value"><?php echo date('M d, Y', strtotime($view_user['start_date'])); ?></div></div>
                        <div class="info-row"><div class="info-label">End Date:</div><div class="info-value"><?php echo date('M d, Y', strtotime($view_user['end_date'])); ?></div></div>
                        <div class="info-row"><div class="info-label">Status:</div><div class="info-value"><?php echo $view_user['membership_status'] == 'active' ? '<span class="badge badge-success">Active</span>' : ($view_user['membership_status'] == 'expired' ? '<span class="badge badge-danger">Expired</span>' : '<span class="badge badge-warning">Canceled</span>'); ?></div></div>
                        <?php else: ?>
                        <p>No active membership found.</p>
                        <?php endif; ?>
                    </div>
                </div>
                <div>
                    <div class="tabs">
                        <div class="tab active" data-tab="bookings">Class Bookings</div>
                        <div class="tab" data-tab="payments">Payment History</div>
                    </div>
                    <div class="tab-content active" id="bookings-tab">
                        <?php if ($bookings): ?>
                        <table class="admin-table">
                            <thead><tr><th>Class</th><th>Date</th><th>Time</th><th>Booked On</th></tr></thead>
                            <tbody>
                                <?php foreach ($bookings as $booking): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($booking['class_name']); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($booking['date'])); ?></td>
                                    <td><?php echo date('h:i A', strtotime($booking['time'])); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($booking['booked_at'])); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <?php else: ?>
                        <p>No class bookings found.</p>
                        <?php endif; ?>
                    </div>
                    <div class="tab-content" id="payments-tab">
                        <?php if ($payments): ?>
                        <table class="admin-table">
                            <thead><tr><th>Date</th><th>Amount</th><th>Description</th><th>Status</th></tr></thead>
                            <tbody>
                                <?php foreach ($payments as $payment): ?>
                                <tr>
                                    <td><?php echo date('M d, Y', strtotime($payment['date'])); ?></td>
                                    <td><?php echo rupiah($payment['amount']); ?></td>
                                    <td><?php echo $payment['description'] ? htmlspecialchars($payment['description']) : 'Membership payment'; ?></td>
                                    <td><?php echo $payment['status'] == 'paid' ? '<span class="badge badge-success">Paid</span>' : ($payment['status'] == 'pending' ? '<span class="badge badge-warning">Pending</span>' : '<span class="badge badge-danger">Failed</span>'); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <?php else: ?>
                        <p>No payment records found.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php else: ?>
        <div class="dashboard-grid">
            <div class="stat-card">
                <div class="stat-card-header"><div class="stat-card-title">Total Users</div><div class="stat-card-icon"><i class="fas fa-users"></i></div></div>
                <div class="stat-card-value"><?php echo count($users); ?></div>
                <div class="stat-card-desc">Registered users</div>
            </div>
            <div class="stat-card">
                <div class="stat-card-header"><div class="stat-card-title">Admins</div><div class="stat-card-icon"><i class="fas fa-user-shield"></i></div></div>
                <div class="stat-card-value"><?php echo $admin_count; ?></div>
                <div class="stat-card-desc">Administrator accounts</div>
            </div>
        </div>
        <div class="data-card">
            <div class="data-card-header"><h2 class="data-card-title">All Users</h2><div class="data-card-action"><a href="admin_users.php?action=add">Add New User</a></div></div>
            <table class="admin-table">
                <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?php echo $user['id']; ?></td>
                        <td><?php echo htmlspecialchars($user['name']); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td><?php echo $user['role'] == 'admin' ? '<span class="badge badge-danger">Admin</span>' : '<span class="badge badge-success">Member</span>'; ?></td>
                        <td><div class="action-buttons">
                            <a href="admin_users.php?action=view&id=<?php echo $user['id']; ?>" class="btn-view">View</a>
                            <a href="admin_users.php?action=edit&id=<?php echo $user['id']; ?>" class="btn-edit">Edit</a>
                            <a href="admin_users.php?action=delete&id=<?php echo $user['id']; ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this user?');">Delete</a>
                        </div></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.tab').forEach(tab => {
                tab.addEventListener('click', () => {
                    document.querySelectorAll('.tab, .tab-content').forEach(el => el.classList.remove('active'));
                    tab.classList.add('active');
                    document.getElementById(`${tab.dataset.tab}-tab`).classList.add('active');
                });
            });
        });
    </script>
</body>
</html>

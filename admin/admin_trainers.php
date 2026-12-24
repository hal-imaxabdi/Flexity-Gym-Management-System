<?php
require_once '../config/db.php';
session_start();


// Handle form submission for creating or updating trainer
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // If we have an ID, it's an update operation
    if (!empty($_POST['id'])) {
        $stmt = $pdo->prepare("UPDATE trainers SET name = ?, specialization = ?, phone = ?, email = ? WHERE id = ?");
        $stmt->execute([$_POST['name'], $_POST['specialization'], $_POST['phone'], $_POST['email'], $_POST['id']]);
        $_SESSION['message'] = "Trainer updated successfully!";
    } else {
        // It's a create operation
        $stmt = $pdo->prepare("INSERT INTO trainers (name, specialization, phone, email) VALUES (?, ?, ?, ?)");
        $stmt->execute([$_POST['name'], $_POST['specialization'], $_POST['phone'], $_POST['email']]);
        $_SESSION['message'] = "Trainer added successfully!";
    }
    header("Location: admin_trainers.php");
    exit;
}

// Delete trainer
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM trainers WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $_SESSION['message'] = "Trainer deleted successfully!";
    header("Location: admin_trainers.php");
    exit;
}

// Get trainer for editing
$trainer = null;
if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM trainers WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $trainer = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Get all trainers
$stmt = $pdo->query("SELECT * FROM trainers ORDER BY name");
$trainers = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flexity Admin - Trainers</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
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
            <li><a href="admin_trainers.php" class="active"><i class="fas fa-user-tie"></i> <span>Trainers</span></a></li>
            <li><a href="admin_notifications.php"><i class="fas fa-bell"></i> <span>Notifications</span></a></li>
            <li><a href="admin_payments.php"><i class="fas fa-credit-card"></i> <span>Payments</span></a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="topbar">
            <h1 class="page-title">Trainers Management</h1>
            <div class="admin-profile">
                <div class="admin-avatar">A</div>
                <div class="admin-info">
                    <strong>Admin</strong>
                </div>
            </div>
        </div>

        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-success">
                <?= $_SESSION['message'] ?>
                <?php unset($_SESSION['message']); ?>
            </div>
        <?php endif; ?>

        <!-- Trainer Form -->
        <div class="data-card">
            <div class="data-card-header">
                <h2 class="data-card-title"><?= $trainer ? 'Edit Trainer' : 'Add New Trainer' ?></h2>
            </div>
            <form method="POST" action="admin_trainers.php">
                <?php if ($trainer): ?>
                    <input type="hidden" name="id" value="<?= $trainer['id'] ?>">
                <?php endif; ?>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" class="form-control" id="name" name="name" value="<?= $trainer ? $trainer['name'] : '' ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="specialization">Specialization</label>
                        <input type="text" class="form-control" id="specialization" name="specialization" value="<?= $trainer ? $trainer['specialization'] : '' ?>">
                    </div>
                </div>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="phone">Phone</label>
                        <input type="text" class="form-control" id="phone" name="phone" value="<?= $trainer ? $trainer['phone'] : '' ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?= $trainer ? $trainer['email'] : '' ?>">
                    </div>
                </div>
                
                <div class="form-buttons">
                    <a href="admin_trainers.php" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary"><?= $trainer ? 'Update Trainer' : 'Add Trainer' ?></button>
                </div>
            </form>
        </div>

        <!-- Trainers List -->
        <div class="data-card">
            <div class="data-card-header">
                <h2 class="data-card-title">Trainers List</h2>
            </div>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Specialization</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($trainers as $t): ?>
                    <tr>
                        <td><?= $t['id'] ?></td>
                        <td><?= $t['name'] ?></td>
                        <td><?= $t['specialization'] ?></td>
                        <td><?= $t['phone'] ?></td>
                        <td><?= $t['email'] ?></td>
                        <td class="action-buttons">
                            <a href="admin_trainers.php?action=edit&id=<?= $t['id'] ?>" class="btn-edit">Edit</a>
                            <a href="admin_trainers.php?action=delete&id=<?= $t['id'] ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this trainer?')">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var currentPage = window.location.pathname.split("/").pop();
            var navLinks = document.querySelectorAll(".sidebar-menu a");
            
            navLinks.forEach(function(link) {
                var linkPage = link.getAttribute("href");
                if (linkPage === currentPage) {
                    link.classList.add("active");
                } else {
                    link.classList.remove("active");
                }
            });
        });
    </script>
</body>
</html>
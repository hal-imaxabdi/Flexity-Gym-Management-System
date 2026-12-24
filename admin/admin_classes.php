<?php
include "../config/db.php";

// Initialize variables
$error = "";
$success = "";

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'create' || $_POST['action'] === 'update') {
            // Get form data
            $class_name = htmlspecialchars($_POST['class_name']);
            $description = htmlspecialchars($_POST['description']);
            $date = $_POST['date'];
            $time = $_POST['time'];
            $trainer_id = $_POST['trainer_id'];
            
           
                if ($_POST['action'] === 'create') {
                    // Insert new class
                    $stmt = $pdo->prepare("INSERT INTO classes (class_name, description, date, time, trainer_id) VALUES (?, ?, ?, ?, ?)");
                    $stmt->execute([$class_name, $description, $date, $time, $trainer_id]);
                    $success = "Class created successfully!";
                } else {
                    // Update existing class
                    $id = $_POST['id'];
                    $stmt = $pdo->prepare("UPDATE classes SET class_name = ?, description = ?, date = ?, time = ?, trainer_id = ? WHERE id = ?");
                    $stmt->execute([$class_name, $description, $date, $time, $trainer_id, $id]);
                    $success = "Class updated successfully!";
                }
        
            }
        } elseif ($_POST['action'] === 'delete' && isset($_POST['id'])) {
            // Delete class
            $id = $_POST['id'];
            
          
                $stmt = $pdo->prepare("DELETE FROM classes WHERE id = ?");
                $stmt->execute([$id]);
                $success = "Class deleted successfully!";
            } 
        }
    


// Fetch trainers for select dropdown

    $stmt = $pdo->prepare("SELECT id, name FROM trainers ORDER BY name");
    $stmt->execute();
    $trainers = $stmt->fetchAll(PDO::FETCH_ASSOC);


// Fetch all classes with trainer names

    $stmt = $pdo->prepare("SELECT c.*, t.name as trainer_name FROM classes c 
                          LEFT JOIN trainers t ON c.trainer_id = t.id 
                          ORDER BY c.date DESC, c.time ASC");
    $stmt->execute();
    $classes = $stmt->fetchAll(PDO::FETCH_ASSOC);



// Check if edit mode
$edit_mode = false;
$edit_class = null;
if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
    $edit_mode = true;
    $id = $_GET['id'];
    
    
        $stmt = $pdo->prepare("SELECT * FROM classes WHERE id = ?");
        $stmt->execute([$id]);
        $edit_class = $stmt->fetch(PDO::FETCH_ASSOC);
   
}
?>

<!DOCTYPE html>
<html lang="en"> 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flexity Admin - Classes</title>
    <link rel="stylesheet" href="../assets/css/admin-common.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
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
            <li><a href="admin_classes.php" class="active"><i class="fas fa-calendar-alt"></i> <span>Classes</span></a></li>
            <li><a href="admin_trainers.php"><i class="fas fa-user-tie"></i> <span>Trainers</span></a></li>
            <li><a href="admin_notifications.php"><i class="fas fa-bell"></i> <span>Notifications</span></a></li>
            <li><a href="admin_payments.php"><i class="fas fa-credit-card"></i> <span>Payments</span></a></li>
            <li><a href="../auth/admin-logout.php"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="topbar">
            <h1 class="page-title">Manage Classes</h1>
            <div class="admin-profile">
                <div class="admin-avatar">A</div>
                <div class="admin-info">
                    <strong>Admin</strong>
                </div>
            </div>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if (!empty($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <!-- Class Form -->
        <div class="data-card">
            <div class="data-card-header">
                <h2 class="data-card-title"><?php echo $edit_mode ? 'Edit Class' : 'Add New Class'; ?></h2>
                <?php if ($edit_mode): ?>
                    <div class="data-card-action">
                        <a href="admin_classes.php">Cancel Editing</a>
                    </div>
                <?php endif; ?>
            </div>
            <form method="POST" action="admin_classes.php">
                <input type="hidden" name="action" value="<?php echo $edit_mode ? 'update' : 'create'; ?>">
                <?php if ($edit_mode): ?>
                    <input type="hidden" name="id" value="<?php echo $edit_class['id']; ?>">
                <?php endif; ?>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="class_name">Class Name</label>
                        <input type="text" id="class_name" name="class_name" class="form-control" value="<?php echo $edit_mode ? $edit_class['class_name'] : ''; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="trainer_id">Trainer</label>
                        <select id="trainer_id" name="trainer_id" class="form-control" required>
                            <option value="">Select Trainer</option>
                            <?php foreach ($trainers as $trainer): ?>
                                <option value="<?php echo $trainer['id']; ?>" <?php echo ($edit_mode && $edit_class['trainer_id'] == $trainer['id']) ? 'selected' : ''; ?>>
                                    <?php echo $trainer['name']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="date">Date</label>
                        <input type="date" id="date" name="date" class="form-control" value="<?php echo $edit_mode ? $edit_class['date'] : ''; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="time">Time</label>
                        <input type="time" id="time" name="time" class="form-control" value="<?php echo $edit_mode ? $edit_class['time'] : ''; ?>" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" class="form-control" rows="4"><?php echo $edit_mode ? $edit_class['description'] : ''; ?></textarea>
                </div>
                
                <div class="form-buttons">
                    <button type="submit" class="btn btn-primary">
                        <?php echo $edit_mode ? 'Update Class' : 'Add Class'; ?>
                    </button>
                </div>
            </form>
        </div>

        <!-- Classes List -->
        <div class="data-card">
            <div class="data-card-header">
                <h2 class="data-card-title">All Classes</h2>
            </div>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Class Name</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Trainer</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($classes) > 0): ?>
                        <?php foreach ($classes as $class): ?>
                            <tr>
                                <td><?php echo $class['id']; ?></td>
                                <td><?php echo $class['class_name']; ?></td>
                                <td><?php echo date('M d, Y', strtotime($class['date'])); ?></td>
                                <td><?php echo date('h:i A', strtotime($class['time'])); ?></td>
                                <td><?php echo $class['trainer_name']; ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="admin_classes.php?action=edit&id=<?php echo $class['id']; ?>" class="btn-edit">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <button class="btn-delete" onclick="confirmDelete(<?php echo $class['id']; ?>)">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                        <button class="btn-view" onclick="viewClassDetails(<?php echo $class['id']; ?>, '<?php echo htmlspecialchars($class['class_name'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($class['description'], ENT_QUOTES); ?>', '<?php echo date('M d, Y', strtotime($class['date'])); ?>', '<?php echo date('h:i A', strtotime($class['time'])); ?>', '<?php echo htmlspecialchars($class['trainer_name'], ENT_QUOTES); ?>')">
                                            <i class="fas fa-eye"></i> View
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center;">No classes found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Confirm Deletion</h2>
                <button class="close-modal" onclick="closeDeleteModal()">&times;</button>
            </div>
            <p>Are you sure you want to delete this class? This action cannot be undone.</p>
            <div class="form-buttons" style="margin-top: 20px;">
                <form method="POST" action="admin_classes.php" id="deleteForm">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" id="deleteClassId">
                    <button type="button" class="btn btn-secondary" onclick="closeDeleteModal()">Cancel</button>
                    <button type="submit" class="btn btn-primary">Delete</button>
                </form>
            </div>
        </div>
    </div>

    <!-- View Class Details Modal -->
    <div id="viewModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="viewClassTitle"></h2>
                <button class="close-modal" onclick="closeViewModal()">&times;</button>
            </div>
            <div class="form-group">
                <label>Description</label>
                <p id="viewClassDescription" style="padding: 10px; background-color: #2a2a2a; border-radius: 5px;"></p>
            </div>
            <div class="form-grid">
                <div class="form-group">
                    <label>Date</label>
                    <p id="viewClassDate" style="padding: 10px; background-color: #2a2a2a; border-radius: 5px;"></p>
                </div>
                <div class="form-group">
                    <label>Time</label>
                    <p id="viewClassTime" style="padding: 10px; background-color: #2a2a2a; border-radius: 5px;"></p>
                </div>
                <div class="form-group">
                    <label>Trainer</label>
                    <p id="viewClassTrainer" style="padding: 10px; background-color: #2a2a2a; border-radius: 5px;"></p>
                </div>
            </div>
            <div class="form-buttons" style="margin-top: 20px;">
                <button type="button" class="btn btn-secondary" onclick="closeViewModal()">Close</button>
            </div>
        </div>
    </div>

   <script src="../assets/js/admin-common.js"></script>
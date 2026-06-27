<?php
include '../config/db.php';
session_start();

// If already logged in as admin, redirect to admin dashboard
if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']) {
    header("Location: ../admin/admin_dashboard.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND role = 'admin'");
    $stmt->execute([$email]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password'])) {
        // Admin login successful
        $_SESSION['user_id'] = $admin['id'];
        $_SESSION['is_admin'] = true;
        $_SESSION['admin_name'] = $admin['first_name'] . ' ' . $admin['last_name'];
        header("Location: ../admin/admin_dashboard.php");
        exit;
    } else {
        $error = "Invalid admin credentials";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Flexity Gym</title>
    <link rel="stylesheet" href="../assets/css/auth.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .form-container {
            max-width: 450px;
            background-color: black;
            padding: 30 px;
            border-radius: 8px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }
        .admin-header {
            text-align: center;
            margin-bottom: 25px;
        }
        .admin-header i {
            font-size: 3rem;
            color:rgb(126, 26, 26);
            margin-bottom: 10px;
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #666;
            font-size: 0.9rem;
        }
        .back-link:hover {
            color:rgb(94, 16, 16);
        }
    </style>
</head>
<body>
   <div class="container">
         <div class="form-container">
            <div class="admin-header">
                <i class="fas fa-user-shield"></i>
                <h2>Admin Login</h2>
                <p>Access the administrative dashboard</p>
            </div>
            
            <?php if (!empty($error)): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i> <?= $error ?>
                </div>
            <?php endif; ?>
            
            <form method="post">
                <div class="form-group">
                    <label for="email"><i class="fas fa-envelope"></i> Admin Email</label>
                    <input type="email" id="email" name="email" required>
                </div>
            
                <div class="form-group">
                    <label for="password"><i class="fas fa-lock"></i> Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-sign-in-alt"></i> Login as Admin
                </button>
            </form>
            
            <p>Don't have an account? <a href="../auth/admin-register.php">Register here</a></p>
            
            <a href="../auth/login.php" class="back-link">
                <i class="fas fa-arrow-left"></i> Back to Member Login
            </a>
        </div>
    </div>
    <script src="../assets/js/auth.js"></script>
</body>
</html>
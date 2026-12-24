<?php include '../config/db.php';?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Flexity Gym</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/header.css">  
<link rel="icon" type="image/png" href="../assets/images/logo/favicon.png">
</head>
<body>
    <!-- Navigation -->
    <nav>
        <a href="../index.php" class="logo"><img src="../assets/images/logo/flexity-light.png" alt="Flexity" style="height:28px;width:auto;max-width:100%;vertical-align:middle"></a>
        <div class="nav-links">
            
           <a href="dashboard.php"><i class="fas fa-home"></i> Home</a>
           <a href="health_stats.php"><i class="fas fa-heartbeat"></i> Health Stats</a>
           <a href="payments.php"><i class="fas fa-credit-card"></i> Payments</a> 
            <div class="dropdown">
                <a href=""><i class="fas fa-bolt"></i> Quick actions <i class="fas fa-chevron-down"></i></a>
                <div class="submenu">
                    <a href="profile.php"><i class="fas fa-user"></i> My profile</a>
                    <a href="notification.php"><i class="fas fa-bell"></i> Notifications</a>
                 </div>
            </div>
            <a href="../auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </nav>
</body>
</html>
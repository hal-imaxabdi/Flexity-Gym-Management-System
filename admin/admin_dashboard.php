<?php
include "../config/db.php";

// Initialize date variables
$today = date('Y-m-d');
$current_month = date('m');
$current_year = date('Y');
$month_start = date('Y-m-01');
$month_end = date('Y-m-t');

// Fetch total users count
$stmt = $pdo->query("SELECT COUNT(*) as total FROM users WHERE role = 'user'");
$total_users = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Fetch active memberships
$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM memberships WHERE status = 'active'");
$stmt->execute();
$active_memberships = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Fetch revenue this month
$stmt = $pdo->prepare("SELECT SUM(amount) as total FROM payments WHERE status = 'paid' AND MONTH(date) = ? AND YEAR(date) = ?");
$stmt->execute([$current_month, $current_year]);
$monthly_revenue = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

// Fetch upcoming classes for the next 7 days
$next_week = date('Y-m-d', strtotime('+7 days'));
$stmt = $pdo->prepare("SELECT c.*, t.name as trainer_name FROM classes c 
                      LEFT JOIN trainers t ON c.trainer_id = t.id 
                      WHERE c.date BETWEEN ? AND ? 
                      ORDER BY c.date ASC, c.time ASC
                      LIMIT 5");
$stmt->execute([$today, $next_week]);
$upcoming_classes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch recent bookings
$stmt = $pdo->prepare("SELECT cb.*, c.class_name, u.name as user_name 
                      FROM class_bookings cb
                      JOIN classes c ON cb.class_id = c.id
                      JOIN users u ON cb.user_id = u.id
                      ORDER BY cb.booked_at DESC
                      LIMIT 5");
$stmt->execute();
$recent_bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch membership distribution
$stmt = $pdo->prepare("SELECT 
                        mt.name, 
                        COUNT(*) as count
                      FROM memberships m
                      JOIN membership_types mt ON m.membership_type_id = mt.id
                      WHERE m.status = 'active'
                      GROUP BY mt.name");
$stmt->execute();
$membership_distribution = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch recent payments
$stmt = $pdo->prepare("SELECT p.*, u.name as user_name
                      FROM payments p
                      JOIN users u ON p.user_id = u.id
                      ORDER BY p.date DESC
                      LIMIT 5");
$stmt->execute();
$recent_payments = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate total revenue
$stmt = $pdo->query("SELECT SUM(amount) as total FROM payments WHERE status = 'paid'");
$total_revenue = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

// Calculate monthly growth (active users this month vs last month)
$last_month = date('m', strtotime('-1 month'));
$last_month_year = ($current_month == 1) ? $current_year - 1 : $current_year;

$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM memberships 
                      WHERE MONTH(start_date) = ? AND YEAR(start_date) = ?");
$stmt->execute([$current_month, $current_year]);
$current_month_signups = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM memberships 
                      WHERE MONTH(start_date) = ? AND YEAR(start_date) = ?");
$stmt->execute([$last_month, $last_month_year]);
$last_month_signups = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

$growth_percentage = ($last_month_signups > 0) 
                    ? round((($current_month_signups - $last_month_signups) / $last_month_signups) * 100, 1) 
                    : 100;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flexity Admin - Dashboard</title>
    <link rel="stylesheet" href="../assets/css/admin-common.css">
    <link rel="stylesheet" href="../assets/css/admin_dashbboard.css">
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
            <li><a href="admin_dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> <span>Dashboard</span></a></li>
            <li><a href="admin_users.php"><i class="fas fa-users"></i> <span>Users</span></a></li>
            <li><a href="admin_classes.php"><i class="fas fa-calendar-alt"></i> <span>Classes</span></a></li>
            <li><a href="admin_trainers.php"><i class="fas fa-user-tie"></i> <span>Trainers</span></a></li>
            <li><a href="admin_notifications.php"><i class="fas fa-bell"></i> <span>Notifications</span></a></li>
            <li><a href="admin_payments.php"><i class="fas fa-credit-card"></i> <span>Payments</span></a></li>
            <li><a href="../auth/admin-logout.php"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="topbar">
            <h1 class="page-title">Admin Dashboard</h1>
            <div class="admin-profile">
                <div class="admin-avatar">A</div>
                <div class="admin-info">
                    <strong>Admin</strong>
                </div>
            </div>
        </div>

        <!-- Stats Overview -->
        <div class="dashboard-grid">
            <div class="stat-card">
                <div class="stat-card-header">
                    <div class="stat-card-title">TOTAL MEMBERS</div>
                    <div class="stat-card-icon">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
                <div class="stat-card-value"><?php echo $total_users; ?></div>
                <div class="stat-card-desc">Registered members</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-card-header">
                    <div class="stat-card-title">ACTIVE MEMBERSHIPS</div>
                    <div class="stat-card-icon">
                        <i class="fas fa-id-card"></i>
                    </div>
                </div>
                <div class="stat-card-value"><?php echo $active_memberships; ?></div>
                <div class="stat-card-desc">Current active memberships</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-card-header">
                    <div class="stat-card-title">MONTHLY REVENUE</div>
                    <div class="stat-card-icon">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                </div>
                <div class="stat-card-value"><?php echo rupiah($monthly_revenue); ?></div>
                <div class="stat-card-desc">Revenue this month</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-card-header">
                    <div class="stat-card-title">GROWTH RATE</div>
                    <div class="stat-card-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                </div>
                <div class="stat-card-value"><?php echo $growth_percentage; ?>%</div>
                <div class="stat-card-desc">Monthly member growth</div>
            </div>
        </div>

        <!-- Grid Layout for More Data -->
        <div class="grid-layout">
            <!-- Upcoming Classes -->
            <div class="data-card">
                <div class="data-card-header">
                    <h2 class="data-card-title">Upcoming Classes</h2>
                    <div class="data-card-action">
                        <a href="admin_classes.php">View All</a>
                    </div>
                </div>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Class</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Trainer</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($upcoming_classes) > 0): ?>
                            <?php foreach ($upcoming_classes as $class): ?>
                                <tr>
                                    <td><?php echo $class['class_name']; ?></td>
                                    <td><?php echo date('M d, Y', strtotime($class['date'])); ?></td>
                                    <td><?php echo date('h:i A', strtotime($class['time'])); ?></td>
                                    <td><?php echo $class['trainer_name']; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" style="text-align: center;">No upcoming classes</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Recent Bookings -->
            <div class="data-card">
                <div class="data-card-header">
                    <h2 class="data-card-title">Recent Bookings</h2>
                </div>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Class</th>
                            <th>Booked On</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($recent_bookings) > 0): ?>
                            <?php foreach ($recent_bookings as $booking): ?>
                                <tr>
                                    <td><?php echo $booking['user_name']; ?></td>
                                    <td><?php echo $booking['class_name']; ?></td>
                                    <td><?php echo date('M d, Y', strtotime($booking['booked_at'])); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" style="text-align: center;">No recent bookings</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Membership Distribution -->
        <div class="data-card">
            <div class="data-card-header">
                <h2 class="data-card-title">Membership Distribution</h2>
            </div>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Membership Type</th>
                        <th>Members</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($membership_distribution) > 0): ?>
                        <?php foreach ($membership_distribution as $membership): ?>
                            <tr>
                                <td>
                                    <span class="badge badge-primary"><?php echo $membership['name']; ?></span>
                                </td>
                                <td><?php echo $membership['count']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="2" style="text-align: center;">No active memberships</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Recent Payments -->
        <div class="data-card">
            <div class="data-card-header">
                <h2 class="data-card-title">Recent Payments</h2>
                <div class="data-card-action">
                    <a href="admin_payments.php">View All</a>
                </div>
            </div>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Member</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($recent_payments) > 0): ?>
                        <?php foreach ($recent_payments as $payment): ?>
                            <tr>
                                <td><?php echo $payment['user_name']; ?></td>
                                <td><?php echo rupiah($payment['amount']); ?></td>
                                <td><?php echo date('M d, Y', strtotime($payment['date'])); ?></td>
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
                    <?php else: ?>
                        <tr>
                            <td colspan="4" style="text-align: center;">No recent payments</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
  </div>
 <script>
        // Add active class to current nav item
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

        // Responsive sidebar toggle
        const toggleSidebar = function() {
            const sidebar = document.querySelector('.sidebar');
            const mainContent = document.querySelector('.main-content');
            
            if (sidebar.classList.contains('collapsed')) {
                sidebar.classList.remove('collapsed');
                sidebar.style.width = '';
                mainContent.style.marginLeft = '';
            } else {
                sidebar.classList.add('collapsed');
                sidebar.style.width = '60px';
                mainContent.style.marginLeft = '60px';
            }
        };

        // Add mobile responsive features
        window.addEventListener('resize', function() {
            const width = window.innerWidth;
            const sidebar = document.querySelector('.sidebar');
            
            if (width < 768 && !sidebar.classList.contains('collapsed')) {
                toggleSidebar();
            }
        });

        // Auto hide alerts after 5 seconds
        const alerts = document.querySelectorAll('.alert');
        if (alerts.length > 0) {
            setTimeout(function() {
                alerts.forEach(function(alert) {
                    alert.style.opacity = '0';
                    alert.style.transition = 'opacity 0.5s ease';
                    setTimeout(function() {
                        alert.style.display = 'none';
                    }, 500);
                });
            }, 5000);
        }

        // Mobile check on load
        document.addEventListener('DOMContentLoaded', function() {
            const width = window.innerWidth;
            const sidebar = document.querySelector('.sidebar');
            
            if (width < 768 && !sidebar.classList.contains('collapsed')) {
                toggleSidebar();
            }
        });
    </script>
</body>
</html>

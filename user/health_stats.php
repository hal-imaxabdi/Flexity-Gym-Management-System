<?php
require_once '../config/db.php';
session_start();
include '../user/header.php';

$user_id = $_SESSION['user_id'];

// Handle new health stat submission
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $weight = floatval($_POST['weight']);
    $bmi = floatval($_POST['bmi']);
    $heart_rate = intval($_POST['heart_rate']);
    
    if ($weight > 0 && $bmi > 0 && $heart_rate > 0) {
        $insert = $pdo->prepare("INSERT INTO health_stats (user_id, weight, bmi, heart_rate) VALUES (?, ?, ?, ?)");
        if ($insert->execute([$user_id, $weight, $bmi, $heart_rate])) {
            $message = '<div class="alert alert-success">Health data recorded successfully!</div>';
        } else {
            $message = '<div class="alert alert-danger">Error recording health data</div>';
        }
    } else {
        $message = '<div class="alert alert-danger">Please enter valid values</div>';
    }
}

// Get user health stats
$stats = $pdo->prepare("SELECT * FROM health_stats WHERE user_id = ? ORDER BY recorded_at DESC");
$stats->execute([$user_id]);
$results = $stats->fetchAll();

// Get user info
$user_query = $pdo->prepare("SELECT name FROM users WHERE id = ?");
$user_query->execute([$user_id]);
$user = $user_query->fetch();
$name = $user['name'] ?? 'Member';

// Calculate progress if there are stats
$progress = [];
if (count($results) >= 2) {
    $latest = $results[0];
    $oldest = $results[count($results) - 1];
    
    $weight_diff = $latest['weight'] - $oldest['weight'];
    $weight_percent = ($weight_diff / $oldest['weight']) * 100;
    
    $bmi_diff = $latest['bmi'] - $oldest['bmi'];
    
    $progress = [
        'weight_diff' => $weight_diff,
        'weight_percent' => $weight_percent,
        'bmi_diff' => $bmi_diff
    ];
}

// Prepare data for chart
$chart_data = [
    'dates' => [],
    'weightData' => [],
    'bmiData' => [],
    'heartRateData' => []
];

if (!empty($results)) {
    foreach (array_reverse($results) as $stat) {
        $chart_data['dates'][] = date('M j', strtotime($stat['recorded_at']));
        $chart_data['weightData'][] = $stat['weight'];
        $chart_data['bmiData'][] = $stat['bmi'];
        $chart_data['heartRateData'][] = $stat['heart_rate'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Health Statistics | Flexity Gym</title>
    <link rel="stylesheet" href="../assets/css/health.css">
<link rel="icon" type="image/png" href="../assets/images/logo/favicon.png">
</head>
<body>
    <!-- Main Content -->
    <div class="container">
        <div class="page-header">
            <h2>My Health Statistics</h2>
            <p>Track your fitness progress over time</p>
        </div> 
        
        <?php if (!empty($message)): ?>
            <?php echo $message; ?>
        <?php endif; ?>
        
        <?php if (!empty($progress)): ?>
        <div class="stats-summary">
            <div class="stat-card <?php echo $progress['weight_diff'] <= 0 ? 'positive' : 'negative'; ?>">
                <h3>Weight Change</h3>
                <div class="stat-value"><?php echo number_format(abs($progress['weight_diff']), 1); ?> kg</div>
                <div class="stat-label">
                    <?php if ($progress['weight_diff'] < 0): ?>
                        <span class="trend down">↓ <?php echo number_format(abs($progress['weight_percent']), 1); ?>% decrease</span>
                    <?php elseif ($progress['weight_diff'] > 0): ?>
                        <span class="trend up">↑ <?php echo number_format($progress['weight_percent'], 1); ?>% increase</span>
                    <?php else: ?>
                        <span class="trend neutral">No change</span>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="stat-card <?php echo $progress['bmi_diff'] <= 0 ? 'positive' : 'negative'; ?>">
                <h3>BMI Change</h3>
                <div class="stat-value"><?php echo number_format(abs($progress['bmi_diff']), 1); ?></div>
                <div class="stat-label">
                    <?php if ($progress['bmi_diff'] < 0): ?>
                        <span class="trend down">↓ Decreased</span>
                    <?php elseif ($progress['bmi_diff'] > 0): ?>
                        <span class="trend up">↑ Increased</span>
                    <?php else: ?>
                        <span class="trend neutral">No change</span>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="stat-card">
                <h3>Latest Entry</h3>
                <div class="stat-value"><?php echo date('M j, Y', strtotime($results[0]['recorded_at'])); ?></div>
                <div class="stat-label"><?php echo count($results); ?> entries recorded</div>
            </div>
        </div>
        <?php elseif (!empty($results)): ?>
        <div class="stats-summary">
            <div class="stat-card">
                <h3>Current Weight</h3>
                <div class="stat-value"><?php echo number_format($results[0]['weight'], 1); ?> kg</div>
                <div class="stat-label">Last recorded on <?php echo date('M j, Y', strtotime($results[0]['recorded_at'])); ?></div>
            </div>
            
            <div class="stat-card">
                <h3>Current BMI</h3>
                <div class="stat-value"><?php echo number_format($results[0]['bmi'], 1); ?></div>
                <div class="stat-label">Last recorded on <?php echo date('M j, Y', strtotime($results[0]['recorded_at'])); ?></div>
            </div>
            
            <div class="stat-card">
                <h3>Current Heart Rate</h3>
                <div class="stat-value"><?php echo $results[0]['heart_rate']; ?> bpm</div>
                <div class="stat-label">Last recorded on <?php echo date('M j, Y', strtotime($results[0]['recorded_at'])); ?></div>
            </div>
        </div>
        <?php endif; ?>
        
        <div class="card">
            <h3>Health Progress Chart</h3>
            <?php if (!empty($results)): ?>
                <div class="chart-container">
                    <canvas id="healthChart" data-chart='<?php echo json_encode($chart_data); ?>'></canvas>
                </div>
            <?php else: ?>
                <div class="no-data">
                    <p>No health data recorded yet. Add your first entry below.</p>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="card">
            <h3>Record New Health Data</h3>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="weight">Weight (kg)</label>
                    <input type="number" id="weight" name="weight" step="0.1" required placeholder="Enter your current weight">
                </div>
                <!-- Optional: Add height input for BMI calculation -->
                <!--
                <div class="form-group">
                    <label for="height">Height (cm)</label>
                    <input type="number" id="height" name="height" step="0.1" placeholder="Enter your height in cm">
                </div>
                -->
                <div class="form-group">
                    <label for="bmi">BMI</label>
                    <input type="number" id="bmi" name="bmi" step="0.1" required placeholder="Enter your BMI">
                </div>
                <div class="form-group">
                    <label for="heart_rate">Heart Rate (bpm)</label>
                    <input type="number" id="heart_rate" name="heart_rate" required placeholder="Enter your resting heart rate">
                </div>
                <button type="submit" class="btn btn-primary">Save Health Data</button>
            </form>
        </div>
        
        <div class="card">
            <h3>Health History</h3>
            <?php if (!empty($results)): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Weight (kg)</th>
                            <th>BMI</th>
                            <th>Heart Rate (bpm)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($results as $stat): ?>
                            <tr>
                                <td><?php echo date('M j, Y', strtotime($stat['recorded_at'])); ?></td>
                                <td><?php echo number_format($stat['weight'], 1); ?></td>
                                <td><?php echo number_format($stat['bmi'], 1); ?></td>
                                <td><?php echo $stat['heart_rate']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="no-data">
                    <p>No health data recorded yet.</p>
                </div>
            <?php endif; ?>
        </div>
        
        <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
    </div>
     <!-- Chart.js library -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Custom JavaScript -->
    <script src="../assets/js/health-stats.js"></script>
</body>
</html>

<?php
// Include footer
include '../user/footer.php';
?>
<?php
// SQLite: no database server. The file is created and seeded on first run.
$path = getenv('DB_PATH') ?: __DIR__ . '/../data/.ht.sqlite';
if (!is_dir(dirname($path))) mkdir(dirname($path), 0770, true);

$pdo = new PDO("sqlite:$path", null, null, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
$pdo->exec('PRAGMA foreign_keys = ON; PRAGMA busy_timeout = 5000');

// MySQL functions your pages already use
$pdo->sqliteCreateFunction('NOW', fn() => date('Y-m-d H:i:s'));
$pdo->sqliteCreateFunction('CURDATE', fn() => date('Y-m-d'));
$pdo->sqliteCreateFunction('MONTH', fn($d) => $d ? (int)date('n', strtotime($d)) : null);
$pdo->sqliteCreateFunction('YEAR', fn($d) => $d ? (int)date('Y', strtotime($d)) : null);
$pdo->sqliteCreateFunction('CONCAT', fn(...$a) => implode('', $a));

if (!$pdo->query("SELECT 1 FROM sqlite_master WHERE name='users'")->fetch()) {
    $pdo->beginTransaction();
    foreach (['schema.sql', 'demo_data.sql'] as $file) {
        $sql = file_get_contents(__DIR__ . "/../database/$file");
        $sql = preg_replace('/^\s*(CREATE DATABASE|USE )[^;]*;/mi', '', $sql);
        $sql = str_replace('INT AUTO_INCREMENT PRIMARY KEY', 'INTEGER PRIMARY KEY AUTOINCREMENT', $sql);
        $sql = preg_replace('/ENUM\([^)]*\)/', 'TEXT', $sql);
        $sql = str_replace('INSERT IGNORE', 'INSERT OR IGNORE', $sql);
        $pdo->exec($sql);
    }
    // Move the demo classes by whole weeks (weekdays stay the same) so they start about today
    $first = $pdo->query('SELECT MIN(date) FROM classes')->fetchColumn();
    $weeks = (int)floor((strtotime(date('Y-m-d')) - strtotime($first)) / 604800);
    $pdo->prepare('UPDATE classes SET date = date(date, ?)')->execute([sprintf('%+d days', $weeks * 7)]);
    // A public deployment can replace the published demo admin password
    if ($adminPass = getenv('ADMIN_PASSWORD')) {
        $pdo->prepare("UPDATE users SET password = ? WHERE role = 'admin'")->execute([password_hash($adminPass, PASSWORD_DEFAULT)]);
    }
    $pdo->commit();
}

// Login guard for everything in /admin and /user
$area = basename(dirname($_SERVER['SCRIPT_FILENAME']));
if ($area === 'admin' || $area === 'user') {
    $opened = session_status() !== PHP_SESSION_ACTIVE;
    if ($opened) session_start();
    $allowed = $area === 'admin' ? !empty($_SESSION['is_admin']) : !empty($_SESSION['user_id']);
    if (!$allowed) {
        header('Location: ../auth/' . ($area === 'admin' ? 'admin-login.php' : 'login.php'));
        exit;
    }
    if ($opened) session_write_close();
}

if (!function_exists('rupiah')) {
    function rupiah($n) { return 'Rp ' . number_format((float)$n, 0, ',', '.'); }
}

// One-time switch from dollar demo prices to rupiah
if ($pdo->query('PRAGMA user_version')->fetchColumn() < 1) {
    $pdo->beginTransaction();
    foreach (['Basic' => 250000, 'Standard' => 350000, 'Premium' => 550000, 'Annual' => 3000000] as $name => $price) {
        $pdo->prepare('UPDATE membership_types SET price = ? WHERE name = ?')->execute([$price, $name]);
    }
    // Old payments: match plan prices, scale one-off charges
    $pdo->exec("UPDATE payments SET amount = CASE ROUND(amount, 2)
        WHEN 19.99 THEN 250000 WHEN 39.99 THEN 350000 WHEN 59.99 THEN 550000 WHEN 499.99 THEN 3000000
        ELSE ROUND(amount * 5) * 1000 END WHERE amount < 1000");
    $pdo->exec('PRAGMA user_version = 1');
    $pdo->commit();
}

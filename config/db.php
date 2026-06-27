<?php
// Reads from environment variables if set (e.g. when running in Docker),
// otherwise falls back to the original XAMPP defaults below.
$host = getenv('DB_HOST') ?: 'localhost';      // or your DB host
$db   = getenv('DB_NAME') ?: 'my-gym';         // your database name
$user = getenv('DB_USER') ?: 'root';           // your DB username
$pass = getenv('DB_PASS') ?: '';               // your DB password
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,  // throw exceptions on errors
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,        // return results as associative arrays
    PDO::ATTR_EMULATE_PREPARES   => false,                   // use native prepared statements
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
 
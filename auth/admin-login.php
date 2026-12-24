<?php
require __DIR__ . '/layout.php';
if (!empty($_SESSION['is_admin'])) { header('Location: ../admin/admin_dashboard.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $s = $pdo->prepare("SELECT * FROM users WHERE email = ? AND role = 'admin'");
    $s->execute([trim(post('email'))]);
    $admin = $s->fetch();
    if ($admin && password_verify(post('password'), $admin['password'])) sign_in($admin);
    $error = 'Wrong admin email or password.';
}
page_top('Staff login', 'For Flexity administrators', $error, 'login.php', 'Member login');
field('email', 'Admin email', 'email', 'email', post('email'));
field('password', 'Password', 'password', 'current-password');
page_bottom('Log in as admin');

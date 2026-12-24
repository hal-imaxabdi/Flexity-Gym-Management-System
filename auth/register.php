<?php
require __DIR__ . '/layout.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim(post('name'));
    $email = trim(post('email'));
    $password = post('password');
    $s = $pdo->prepare('SELECT id FROM users WHERE email = ?');
    $s->execute([$email]);

    if ($name === '' || mb_strlen($name) > 100) $error = 'Enter your name (100 characters at most).';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $error = 'Enter a valid email address.';
    elseif (strlen($password) < 8) $error = 'Use at least 8 characters for your password.';
    elseif ($password !== post('confirm_password')) $error = 'The passwords do not match.';
    elseif ($s->fetch()) $error = 'That email already has an account. Log in instead.';
    else {
        $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'user')")
            ->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
        sign_in(['id' => $pdo->lastInsertId(), 'role' => 'user']);
    }
}
page_top('Join Flexity', 'Create your member account', $error, 'login.php', 'Log in');
field('name', 'Full name', 'text', 'name', post('name'));
field('email', 'Email address', 'email', 'email', post('email'));
field('password', 'Password (8 characters or more)', 'password', 'new-password');
field('confirm_password', 'Confirm password', 'password', 'new-password');
page_bottom('Create account', 'Already a member? <a href="login.php">Log in</a>');

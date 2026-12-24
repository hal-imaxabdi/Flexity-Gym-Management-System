<?php
require __DIR__ . '/layout.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $s = $pdo->prepare('SELECT * FROM users WHERE email = ?');
    $s->execute([trim(post('email'))]);
    $user = $s->fetch();
    if ($user && password_verify(post('password'), $user['password'])) sign_in($user);
    $error = 'Wrong email or password.';
}
page_top('Log in to Flexity', 'Your next session starts here', $error, 'admin-login.php', 'Staff login');
field('email', 'Email address', 'email', 'email', post('email'));
field('password', 'Password', 'password', 'current-password');
page_bottom('Log in', 'New to Flexity? <a href="register.php">Create an account</a>');

<?php
include "../config/db.php";

session_start();

// Clear specific session variables if needed
unset($_SESSION['user_id']); // Clear login ID

// Or clear all session data
session_unset();

// Destroy the session
session_destroy();

// Redirect the user to login page or homepage
header("Location: admin-login.php");
exit;
?>
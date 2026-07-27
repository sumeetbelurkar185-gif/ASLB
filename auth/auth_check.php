<?php
// auth/auth_check.php
session_start();

// Set session timeout (in seconds) — here, 15 minutes
$timeout_duration = 900;

// Check for timeout
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $timeout_duration) {
    session_unset();
    session_destroy();
    header("Location: /ASLB/auth/login.php?error=" . urlencode("Session expired due to inactivity."));
    exit;
}

// Refresh last activity timestamp
$_SESSION['last_activity'] = time();

// Redirect to login if user is not logged in
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = "Please log in to access this page.";
    header("Location: /ASLB/auth/login.php");
    exit;
}

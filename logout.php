<?php
// logout.php - destroy session and redirect to login
if (session_status() === PHP_SESSION_NONE) session_start();
// Unset all session values
$_SESSION = array();
// Destroy session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
// Finally destroy the session
session_destroy();
// Redirect to login
header('Location: login.php');
exit();
?>
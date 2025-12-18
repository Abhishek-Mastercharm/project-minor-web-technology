<?php
// ========================
// DB.PHP - CONNECTION
// ========================
require 'config.php';
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
die("Connection failed: " . $conn->connect_error);
}
?>
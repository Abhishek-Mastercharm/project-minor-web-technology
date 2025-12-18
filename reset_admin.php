<?php
// ========================
// RESET_ADMIN.PHP - Delete all users and reset database
// ========================
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['confirm'])) {
    // Delete all users
    $conn->query("DELETE FROM users");
    $conn->query("DELETE FROM students");
    
    echo '<div class="container">';
    echo '<div class="card" style="max-width: 500px; margin: 50px auto;">';
    echo '<h2 style="color: var(--success);"><i class="fas fa-check-circle"></i> Database Reset Complete!</h2>';
    echo '<p>All users have been deleted successfully.</p>';
    echo '<p><a href="index.php" class="btn">Create New Admin Account</a></p>';
    echo '<div class="alert alert-error" style="margin-top:20px;"><i class="fas fa-exclamation-triangle"></i> <strong>IMPORTANT:</strong> Delete this reset_admin.php file after use!</div>';
    echo '</div></div>';
    exit();
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Reset Database</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="/Project%20Minor%20WT/styles.css">
</head>
<body>
<div class="container">
  <div class="card" style="max-width: 600px; margin: 50px auto;">
    <h1><i class="fas fa-exclamation-triangle"></i> Reset Database</h1>
    <div class="alert alert-error">
      <strong>Warning:</strong> This will permanently delete ALL users (admin, teachers, and students) from the database. This action cannot be undone!
    </div>
    
    <p style="margin: 20px 0;">Use this only if you want to start fresh with a clean database.</p>
    
    <form method="POST">
      <button type="submit" name="confirm" value="yes" class="secondary" 
              onclick="return confirm('Are you ABSOLUTELY SURE you want to delete all users? This cannot be undone!')"
              style="width:100%;">
        <i class="fas fa-trash-alt"></i> Yes, Delete All Users
      </button>
    </form>
    
    <p style="margin-top: 20px; text-align:center;">
      <a href="dashboard.php"><i class="fas fa-arrow-left"></i> Cancel and go back to dashboard</a>
    </p>
  </div>
</div>
</body>
</html>

<?php
// ========================
// LOGIN.PHP
// ========================
session_start();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	require 'db.php';

	$email = $_POST['email'];
	$password = $_POST['password'];

	$stmt = $conn->prepare("SELECT id, role FROM users WHERE email = ? AND password = ?");
	$stmt->bind_param('ss', $email, $password);
	$stmt->execute();
	$res = $stmt->get_result();

	if ($res && $res->num_rows === 1) {
		$row = $res->fetch_assoc();
		$_SESSION['id'] = $row['id'];
		$_SESSION['role'] = $row['role'];

		header('Location: dashboard.php');
		exit();
	} else {
		$error = 'Invalid credentials';
	}
	$stmt->close();
}

require 'header.php';
?>
<div class="centered-container">
  <div class="card card-custom shadow-sm">
    <div class="card-body p-4">
      <div class="text-center mb-4">
        <div class="icon-container"><i class='fas fa-lock'></i></div>
        <h1 class="h3 fw-bold mb-2">Welcome Back!</h1>
        <p class="text-muted">Sign in to access your account and dashboard.</p>
      </div>
      <?php if (!empty($error)): ?>
        <div class="alert alert-danger d-flex align-items-center" role="alert">
          <i class="fas fa-exclamation-triangle me-2"></i>
          <div><?php echo htmlspecialchars($error); ?></div>
        </div>
      <?php endif; ?>
      <form method="POST">
        <div class="mb-3">
          <label for="email" class="form-label"><i class='fas fa-envelope me-2'></i> Email Address</label>
          <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email address" required />
        </div>
        <div class="mb-3">
          <label for="password" class="form-label"><i class='fas fa-key me-2'></i> Password</label>
          <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required />
        </div>
        <button type="submit" class="btn btn-primary w-100"><i class='fas fa-sign-in-alt me-2'></i> Sign In</button>
      </form>
      <div class="mt-4 pt-3 border-top text-center">
        <p class="text-muted mb-0">
          First time here? <a href="index.php" class="text-decoration-none">Create an admin account <i class='fas fa-arrow-right'></i></a>
        </p>
      </div>
    </div>
  </div>
</div>
<?php require 'footer.php'; ?>
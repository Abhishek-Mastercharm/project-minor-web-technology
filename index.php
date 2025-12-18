<?php
// register_admin.php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
		$name     = $_POST['name'];
		$email    = $_POST['email'];
		$password = $_POST['password'];

		// Create admin
		$conn->query("INSERT INTO users (name, email, password, role)
									VALUES ('$name', '$email', '$password', 'admin')");

		echo "Admin Created Successfully! Now delete this file.";
		exit();
}
?>

<?php require 'header.php'; ?>
<div class="centered-container">
  <div class="card card-custom shadow-sm">
    <div class="card-body p-4">
      <div class="text-center mb-4">
        <div class="icon-container"><i class='fas fa-user-shield'></i></div>
        <h1 class="h3 fw-bold mb-2">Setup Admin Account</h1>
        <p class="text-muted">Create your administrator account to get started with the system.</p>
      </div>
      
      <div class="alert alert-info d-flex align-items-start" role="alert">
        <i class='fas fa-lightbulb me-2 mt-1'></i>
        <div><strong>Important:</strong> After creating your admin account, please delete this file (index.php) for security purposes.</div>
      </div>

      <form method="POST">
        <div class="mb-3">
          <label for="name" class="form-label"><i class='fas fa-user me-2'></i> Administrator Name</label>
          <input type="text" class="form-control" id="name" name="name" placeholder="Enter your full name" required />
        </div>
        <div class="mb-3">
          <label for="email" class="form-label"><i class='fas fa-envelope me-2'></i> Email Address</label>
          <input type="email" class="form-control" id="email" name="email" placeholder="admin@example.com" required />
        </div>
        <div class="mb-3">
          <label for="password" class="form-label"><i class='fas fa-key me-2'></i> Password</label>
          <input type="password" class="form-control" id="password" name="password" placeholder="Create a strong password" required />
        </div>
        <button type="submit" class="btn btn-primary w-100"><i class='fas fa-check-circle me-2'></i> Create Admin Account</button>
      </form>
      
      <div class="mt-4 pt-3 border-top text-center">
        <p class="text-muted mb-0">
          Already have an account? <a href="login.php" class="text-decoration-none">Login here <i class='fas fa-arrow-right'></i></a>
        </p>
      </div>
    </div>
  </div>
</div>
<?php require 'footer.php'; ?>


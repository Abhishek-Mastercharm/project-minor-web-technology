<?php
require '../auth_middleware.php';
require '../db.php';
checkRole('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$name = $_POST['name'];
		$email = $_POST['email'];
		$password = $_POST['password'];

		$role = 'teacher';
		$stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
		$stmt->bind_param('ssss', $name, $email, $password, $role);
		$stmt->execute();
		$stmt->close();

		$message = 'Teacher Added';
}

require '../header.php';
?>
<div class="card shadow-sm mb-4">
	<div class="card-body p-4">
		<div class="text-center mb-4">
			<div class="icon-container"><i class='fas fa-user-tie'></i></div>
			<h1 class="h3 fw-bold mb-2">Add New Teacher</h1>
			<p class="text-muted">Create a new teacher account with login credentials and management permissions.</p>
		</div>
		<?php if (!empty($message)): ?>
			<div class="alert alert-success d-flex align-items-center" role="alert">
				<i class="fas fa-check-circle me-2"></i>
				<div><?php echo htmlspecialchars($message); ?> successfully!</div>
			</div>
		<?php endif; ?>
		<form method="POST">
			<div class="mb-3">
				<label for="name" class="form-label"><i class='fas fa-user me-2'></i> Teacher Name</label>
				<input type="text" class="form-control" id="name" name="name" placeholder="Enter teacher's full name" required />
			</div>
			<div class="mb-3">
				<label for="email" class="form-label"><i class='fas fa-envelope me-2'></i> Email Address</label>
				<input type="email" class="form-control" id="email" name="email" placeholder="teacher@school.com" required />
			</div>
			<div class="mb-3">
				<label for="password" class="form-label"><i class='fas fa-key me-2'></i> Password</label>
				<input type="password" class="form-control" id="password" name="password" placeholder="Create a secure password" required />
			</div>
			<div class="d-flex gap-3">
				<button type="submit" class="btn btn-primary flex-fill"><i class='fas fa-plus-circle me-2'></i> Add Teacher</button>
				<a href="../dashboard.php" class="btn btn-outline-secondary flex-fill"><i class='fas fa-times me-2'></i> Cancel</a>
			</div>
		</form>
	</div>
</div>
<?php require '../footer.php'; ?>
<?php
require '../auth_middleware.php';
require '../db.php';
checkRole('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$name = $_POST['name'];
		$email = $_POST['email'];
		$password = $_POST['password'];

		// Insert into users table first so the student can log in
		$role = 'student';
		$stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
		$stmt->bind_param('ssss', $name, $email, $password, $role);
		$stmt->execute();
		$user_id = $conn->insert_id;
		$stmt->close();

		// Insert into students table with the same id for metadata
		// Resolve the name of the user who is adding this student
		$adder_id = isset($_SESSION['id']) ? (int)$_SESSION['id'] : 0;
		$added_by_name = 'Unknown';
		if ($adder_id) {
				$q = $conn->prepare("SELECT name FROM users WHERE id = ?");
				$q->bind_param('i', $adder_id);
				$q->execute();
				$r = $q->get_result();
				$row = $r ? $r->fetch_assoc() : null;
				if ($row && !empty($row['name'])) $added_by_name = $row['name'];
				$q->close();
		}

		$added_role = 'admin';
		$stmt2 = $conn->prepare("INSERT INTO students (id, name, email, password, added_by, added_role) VALUES (?, ?, ?, ?, ?, ?)");
		$stmt2->bind_param('isssss', $user_id, $name, $email, $password, $added_by_name, $added_role);
		$stmt2->execute();
		$stmt2->close();

		$message = 'Student Added';
}

require '../header.php';
?>
<div class="card shadow-sm mb-4">
	<div class="card-body p-4">
		<div class="text-center mb-4">
			<div class="icon-container"><i class='fas fa-user-graduate'></i></div>
			<h1 class="h3 fw-bold mb-2">Add New Student</h1>
			<p class="text-muted">Register a new student and provide them with access to their profile.</p>
		</div>
		<?php if (!empty($message)): ?>
			<div class="alert alert-success d-flex align-items-center" role="alert">
				<i class="fas fa-check-circle me-2"></i>
				<div><?php echo htmlspecialchars($message); ?> successfully!</div>
			</div>
		<?php endif; ?>
		<form method="POST">
			<div class="mb-3">
				<label for="name" class="form-label"><i class='fas fa-user me-2'></i> Student Name</label>
				<input type="text" class="form-control" id="name" name="name" placeholder="Enter student's full name" required />
			</div>
			<div class="mb-3">
				<label for="email" class="form-label"><i class='fas fa-envelope me-2'></i> Email Address</label>
				<input type="email" class="form-control" id="email" name="email" placeholder="student@school.com" required />
			</div>
			<div class="mb-3">
				<label for="password" class="form-label"><i class='fas fa-key me-2'></i> Password</label>
				<input type="password" class="form-control" id="password" name="password" placeholder="Create a secure password" required />
			</div>
			<div class="d-flex gap-3">
				<button type="submit" class="btn btn-primary flex-fill"><i class='fas fa-plus-circle me-2'></i> Add Student</button>
				<a href="../dashboard.php" class="btn btn-outline-secondary flex-fill"><i class='fas fa-times me-2'></i> Cancel</a>
			</div>
		</form>
	</div>
</div>
<?php require '../footer.php'; ?>
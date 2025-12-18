<?php
// ========================
// DASHBOARD.PHP
// ========================
session_start();
if (!isset($_SESSION['role'])) header('Location: login.php');
require 'header.php';


if ($_SESSION['role'] == 'admin') {
	require 'db.php';
	
	// Get statistics with error handling
	$teacher_result = $conn->query("SELECT COUNT(*) as count FROM users WHERE role='teacher'");
	$teacher_count = $teacher_result ? $teacher_result->fetch_assoc()['count'] : 0;
	
	$student_result = $conn->query("SELECT COUNT(*) as count FROM users WHERE role='student'");
	$student_count = $student_result ? $student_result->fetch_assoc()['count'] : 0;
	
	// Get recent teachers (last 5)
	$recent_teachers = $conn->query("SELECT id, name, email FROM users WHERE role='teacher' ORDER BY id DESC LIMIT 5");
	if (!$recent_teachers) {
		$recent_teachers = false;
	}
	
	// Get recent students (last 5)
	$recent_students = $conn->query("SELECT u.id, u.name, u.email, s.added_by, s.added_role FROM users u LEFT JOIN students s ON u.id=s.id WHERE u.role='student' ORDER BY u.id DESC LIMIT 5");
	if (!$recent_students) {
		$recent_students = false;
	}
	
	echo "<div class='card shadow-sm mb-4'>";
	echo "<div class='card-body p-4'>";
	echo "<h1 class='h3 fw-bold mb-2'>Admin Dashboard</h1>";
	echo "<p class='text-muted mb-4'>Manage your educational institution with complete control over teachers and students.</p>";
	
	// Statistics Section
	echo "<div class='row g-4 mb-5'>";
	echo "<div class='col-md-6'>";
	echo "<div class='card border-primary h-100'>";
	echo "<div class='card-body text-center p-4'>";
	echo "<div class='dashboard-icon primary mb-3'><i class='fas fa-user-tie'></i></div>";
	echo "<h2 class='h1 fw-bold text-primary mb-1'>" . $teacher_count . "</h2>";
	echo "<p class='text-muted mb-0'>Total Teachers</p>";
	echo "</div></div></div>";
	
	echo "<div class='col-md-6'>";
	echo "<div class='card border-primary h-100'>";
	echo "<div class='card-body text-center p-4'>";
	echo "<div class='dashboard-icon secondary mb-3'><i class='fas fa-user-graduate'></i></div>";
	echo "<h2 class='h1 fw-bold text-primary mb-1'>" . $student_count . "</h2>";
	echo "<p class='text-muted mb-0'>Total Students</p>";
	echo "</div></div></div>";
	echo "</div>";
	
	// Recent Teachers Section
	echo "<div class='mb-5'>";
	echo "<div class='d-flex justify-content-between align-items-center mb-3'>";
	echo "<h2 class='h5 fw-bold mb-0'><i class='fas fa-users me-2'></i> Recent Teachers</h2>";
	echo "<a href='admin/manage_teacher.php' class='btn btn-sm btn-outline-primary'>View All</a>";
	echo "</div>";
	echo "<div class='table-responsive'>";
	echo "<table class='table table-hover'>";
	echo "<thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Actions</th></tr></thead>";
	echo "<tbody>";
	if ($recent_teachers && $recent_teachers->num_rows > 0) {
		while ($t = $recent_teachers->fetch_assoc()) {
			echo "<tr>";
			echo "<td>" . (int)$t['id'] . "</td>";
			echo "<td>" . htmlspecialchars($t['name']) . "</td>";
			echo "<td>" . htmlspecialchars($t['email']) . "</td>";
			echo "<td><a href='admin/manage_teacher.php?edit=" . (int)$t['id'] . "' class='btn btn-sm btn-outline-primary'>Edit</a></td>";
			echo "</tr>";
		}
	} else {
		echo "<tr><td colspan='4' class='text-center text-muted'>No teachers found</td></tr>";
	}
	echo "</tbody></table></div></div>";
	
	// Recent Students Section
	echo "<div class='mb-5'>";
	echo "<div class='d-flex justify-content-between align-items-center mb-3'>";
	echo "<h2 class='h5 fw-bold mb-0'><i class='fas fa-book-reader me-2'></i> Recent Students</h2>";
	echo "<a href='admin/manage_student.php' class='btn btn-sm btn-outline-primary'>View All</a>";
	echo "</div>";
	echo "<div class='table-responsive'>";
	echo "<table class='table table-hover'>";
	echo "<thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Added By</th><th>Actions</th></tr></thead>";
	echo "<tbody>";
	if ($recent_students && $recent_students->num_rows > 0) {
		while ($s = $recent_students->fetch_assoc()) {
			echo "<tr>";
			echo "<td>" . (int)$s['id'] . "</td>";
			echo "<td>" . htmlspecialchars($s['name']) . "</td>";
			echo "<td>" . htmlspecialchars($s['email']) . "</td>";
			echo "<td>" . htmlspecialchars($s['added_by'] ?? 'N/A') . " (" . htmlspecialchars($s['added_role'] ?? 'N/A') . ")</td>";
			echo "<td><a href='admin/manage_student.php?edit=" . (int)$s['id'] . "' class='btn btn-sm btn-outline-primary'>Edit</a></td>";
			echo "</tr>";
		}
	} else {
		echo "<tr><td colspan='5' class='text-center text-muted'>No students found</td></tr>";
	}
	echo "</tbody></table></div></div>";
	
	// Add Section
	echo "<div class='mb-5'>";
	echo "<h2 class='section-title'><i class='fas fa-plus-circle me-2'></i> Add New Users</h2>";
	echo "<div class='row g-4'>";
	
	echo "<div class='col-md-6'>";
	echo "<div class='card dashboard-card h-100 shadow-sm'>";
	echo "<div class='card-body p-4'>";
	echo "<div class='dashboard-icon primary'><i class='fas fa-user-tie'></i></div>";
	echo "<h3 class='h5 fw-bold mb-2'>Add Teacher</h3>";
	echo "<p class='text-muted mb-3'>Create a new teacher account with login credentials and management permissions.</p>";
	echo "<a href='admin/add_teacher.php' class='btn btn-primary w-100'><span>Add Teacher</span> <i class='fas fa-arrow-right ms-2'></i></a>";
	echo "</div></div></div>";
	
	echo "<div class='col-md-6'>";
	echo "<div class='card dashboard-card h-100 shadow-sm'>";
	echo "<div class='card-body p-4'>";
	echo "<div class='dashboard-icon secondary'><i class='fas fa-user-graduate'></i></div>";
	echo "<h3 class='h5 fw-bold mb-2'>Add Student</h3>";
	echo "<p class='text-muted mb-3'>Register new students to the system and grant them access to their profiles.</p>";
	echo "<a href='admin/add_student.php' class='btn btn-primary w-100'><span>Add Student</span> <i class='fas fa-arrow-right ms-2'></i></a>";
	echo "</div></div></div>";
	
	echo "</div></div>";
	
	// Manage Section
	echo "<div class='mb-5'>";
	echo "<h2 class='section-title'><i class='fas fa-cog me-2'></i> Manage Users</h2>";
	echo "<div class='row g-4'>";
	
	echo "<div class='col-md-6'>";
	echo "<div class='card dashboard-card h-100 shadow-sm'>";
	echo "<div class='card-body p-4'>";
	echo "<div class='dashboard-icon secondary'><i class='fas fa-users'></i></div>";
	echo "<h3 class='h5 fw-bold mb-2'>Manage Teachers</h3>";
	echo "<p class='text-muted mb-3'>View all teachers, edit their information, or remove teacher accounts from the system.</p>";
	echo "<a href='admin/manage_teacher.php' class='btn btn-primary w-100'><span>View Teachers</span> <i class='fas fa-arrow-right ms-2'></i></a>";
	echo "</div></div></div>";
	
	echo "<div class='col-md-6'>";
	echo "<div class='card dashboard-card h-100 shadow-sm'>";
	echo "<div class='card-body p-4'>";
	echo "<div class='dashboard-icon primary'><i class='fas fa-book-reader'></i></div>";
	echo "<h3 class='h5 fw-bold mb-2'>Manage Students</h3>";
	echo "<p class='text-muted mb-3'>View all students, update their details, and manage student records efficiently.</p>";
	echo "<a href='admin/manage_student.php' class='btn btn-primary w-100'><span>View Students</span> <i class='fas fa-arrow-right ms-2'></i></a>";
	echo "</div></div></div>";
	
	echo "</div></div>";
	
	echo "</div></div>";
}
if ($_SESSION['role'] == 'teacher') {
	echo "<div class='card shadow-sm mb-4'>";
	echo "<div class='card-body p-4'>";
	echo "<h1 class='h3 fw-bold mb-2'>Teacher Dashboard</h1>";
	echo "<p class='text-muted'>Welcome! Manage your students and track their progress from your personalized dashboard.</p>";
	
	// Add Section
	echo "<div class='mb-5'>";
	echo "<h2 class='section-title'><i class='fas fa-plus-circle me-2'></i> Add New Student</h2>";
	echo "<div class='row g-4'>";
	
	echo "<div class='col-md-6'>";
	echo "<div class='card dashboard-card h-100 shadow-sm'>";
	echo "<div class='card-body p-4'>";
	echo "<div class='dashboard-icon primary'><i class='fas fa-plus-circle'></i></div>";
	echo "<h3 class='h5 fw-bold mb-2'>Add Student</h3>";
	echo "<p class='text-muted mb-3'>Register new students under your supervision and provide them with login access.</p>";
	echo "<a href='teacher/add_student.php' class='btn btn-primary w-100'><span>Add Student</span> <i class='fas fa-arrow-right ms-2'></i></a>";
	echo "</div></div></div>";
	
	echo "</div></div>";
	
	// Manage Section
	echo "<div class='mb-5'>";
	echo "<h2 class='section-title'><i class='fas fa-cog me-2'></i> Manage Students</h2>";
	echo "<div class='row g-4'>";
	
	echo "<div class='col-md-6'>";
	echo "<div class='card dashboard-card h-100 shadow-sm'>";
	echo "<div class='card-body p-4'>";
	echo "<div class='dashboard-icon secondary'><i class='fas fa-list-alt'></i></div>";
	echo "<h3 class='h5 fw-bold mb-2'>My Students</h3>";
	echo "<p class='text-muted mb-3'>View, edit, and manage all students that you have added to the system.</p>";
	echo "<a href='teacher/manage_student.php' class='btn btn-primary w-100'><span>View Students</span> <i class='fas fa-arrow-right ms-2'></i></a>";
	echo "</div></div></div>";
	
	echo "</div></div>";
	
	echo "</div></div>";
}
if ($_SESSION['role'] == 'student') {
	require 'db.php';
	$id = isset($_SESSION['id']) ? (int)$_SESSION['id'] : 0;
	if ($id) {
		$stmt = $conn->prepare("SELECT name, email FROM users WHERE id = ?");
		$stmt->bind_param('i', $id);
		$stmt->execute();
		$res = $stmt->get_result();
		$user = $res ? $res->fetch_assoc() : null;
		$stmt->close();
	} else {
		$user = null;
	}

	echo "<div class='card shadow-sm mb-4'>";
	echo "<div class='card-body p-4'>";
	echo "<h1 class='h3 fw-bold mb-2'>Student Dashboard</h1>";
	echo "<p class='text-muted'>Welcome to your personal dashboard. View your profile information below.</p>";
	if ($user) {
		echo "<div class='row g-4 mt-3'>";
		echo "<div class='col-md-6'>";
		echo "<div class='card profile-card h-100'>";
		echo "<div class='card-body p-4'>";
		echo "<div class='profile-label'><i class='fas fa-user me-2'></i> Full Name</div>";
		echo "<div class='profile-value'>" . htmlspecialchars($user['name']) . "</div>";
		echo "</div></div></div>";
		echo "<div class='col-md-6'>";
		echo "<div class='card profile-card h-100'>";
		echo "<div class='card-body p-4'>";
		echo "<div class='profile-label'><i class='fas fa-envelope me-2'></i> Email Address</div>";
		echo "<div class='profile-value'>" . htmlspecialchars($user['email']) . "</div>";
		echo "</div></div></div>";
		echo "</div>";
	} else {
		echo "<p class='text-muted'>User information not found.</p>";
	}
	// Also show who added this student (if available in students table)
	$stmt2 = $conn->prepare("SELECT added_by, added_role FROM students WHERE id = ?");
	$stmt2->bind_param('i', $id);
	$stmt2->execute();
	$res2 = $stmt2->get_result();
	$meta = $res2 ? $res2->fetch_assoc() : null;
	$stmt2->close();
	if ($meta && (!empty($meta['added_by']) || !empty($meta['added_role']))) {
		echo "<div class='card mt-4 bg-light'>";
		echo "<div class='card-body p-4'>";
		echo "<div class='profile-label'><i class='fas fa-info-circle me-2'></i> Account Created By</div>";
		echo "<div class='profile-value'>" . htmlspecialchars($meta['added_by']) . " <span class='text-muted fw-normal' style='font-size:14px;'>(" . htmlspecialchars($meta['added_role']) . ")</span></div>";
		echo "</div></div>";
	}
	echo "</div></div>";
}

require 'footer.php';

?>

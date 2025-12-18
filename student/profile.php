<?php
// ========================
// STUDENT PROFILE VIEW
// student/profile.php
// ========================
require '../auth_middleware.php';
require '../db.php';
checkRole('student');
require '../header.php';

$id = $_SESSION['id'];
$stmt = $conn->prepare("SELECT added_by, added_role FROM students WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$student = $res ? $res->fetch_assoc() : null;
$stmt->close();

?>
<main class="card profile-info">
	<h1>Your Profile</h1>
	<?php if ($student) {
		$adder = htmlspecialchars($student['added_by']);
		$adder_role = htmlspecialchars($student['added_role']);
		echo "<p>Added by: $adder ($adder_role)</p>";
	} else {
		echo "<p>No student profile found.</p>";
	} ?>
</main>
<?php require '../footer.php'; ?>
?>
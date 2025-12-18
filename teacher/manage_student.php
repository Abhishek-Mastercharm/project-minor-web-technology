<?php
require '../auth_middleware.php';
require '../db.php';
checkRole('teacher');
require '../header.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_id'])) {
        $id = (int)$_POST['delete_id'];
        // ensure the teacher added this student
        $tname = '';
        if (isset($_SESSION['id'])) {
            $qt = $conn->prepare("SELECT name FROM users WHERE id = ?");
            $qt->bind_param('i', $_SESSION['id']);
            $qt->execute();
            $resn = $qt->get_result();
            $rn = $resn ? $resn->fetch_assoc() : null;
            $qt->close();
            $tname = $rn ? $rn['name'] : '';
        }
        $chk = $conn->prepare("SELECT id FROM students WHERE id = ? AND added_by = ? AND added_role = 'teacher'");
        $chk->bind_param('is', $id, $tname);
        $chk->execute();
        $r = $chk->get_result();
        $exists = $r && $r->num_rows > 0;
        $chk->close();
        if ($exists) {
            $d1 = $conn->prepare("DELETE FROM students WHERE id = ?");
            $d1->bind_param('i', $id);
            $d1->execute();
            $d1->close();
            $d2 = $conn->prepare("DELETE FROM users WHERE id = ?");
            $d2->bind_param('i', $id);
            $d2->execute();
            $d2->close();
            $message = 'Student deleted.';
        } else {
            $message = 'Cannot delete: you did not add this student.';
        }
    }
    if (isset($_POST['update_id'])) {
        $id = (int)$_POST['update_id'];
        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        // ensure the teacher added this student
        $tname = '';
        if (isset($_SESSION['id'])) {
            $qt = $conn->prepare("SELECT name FROM users WHERE id = ?");
            $qt->bind_param('i', $_SESSION['id']);
            $qt->execute();
            $resn = $qt->get_result();
            $rn = $resn ? $resn->fetch_assoc() : null;
            $qt->close();
            $tname = $rn ? $rn['name'] : '';
        }
        $chk = $conn->prepare("SELECT id FROM students WHERE id = ? AND added_by = ? AND added_role = 'teacher'");
        $chk->bind_param('is', $id, $tname);
        $chk->execute();
        $r = $chk->get_result();
        $exists = $r && $r->num_rows > 0;
        $chk->close();
        if ($exists) {
            $u = $conn->prepare("UPDATE users SET name = ?, email = ?, password = ? WHERE id = ?");
            $u->bind_param('sssi', $name, $email, $password, $id);
            $u->execute();
            $u->close();
            $s = $conn->prepare("UPDATE students SET name = ?, email = ?, password = ? WHERE id = ?");
            $s->bind_param('sssi', $name, $email, $password, $id);
            $s->execute();
            $s->close();
            $message = 'Student updated.';
        } else {
            $message = 'Cannot update: you did not add this student.';
        }
    }
}

if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $q = $conn->prepare("SELECT u.id,u.name,u.email,u.password,s.added_by FROM users u LEFT JOIN students s ON u.id=s.id WHERE u.id = ? AND u.role = 'student'");
    $q->bind_param('i', $edit_id);
    $q->execute();
    $res = $q->get_result();
    $row = $res ? $res->fetch_assoc() : null;
    $q->close();
    ?>
    <div class="card shadow-sm mb-4">
      <div class="card-body p-4">
        <div class="text-center mb-4">
          <div class="icon-container" style="width:48px;height:48px;font-size:20px;"><i class='fas fa-edit'></i></div>
          <h1 class="h3 fw-bold">Edit Student</h1>
        </div>
        <?php if (!empty($message)): ?>
          <div class="alert alert-success d-flex align-items-center" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            <div><?php echo htmlspecialchars($message); ?></div>
          </div>
        <?php endif; ?>
        <?php if ($row) { ?>
          <form method="POST">
            <input type="hidden" name="update_id" value="<?php echo (int)$row['id']; ?>" />
            <div class="mb-3">
              <label for="name" class="form-label"><i class='fas fa-user me-2'></i> Student Name</label>
              <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" required />
            </div>
            <div class="mb-3">
              <label for="email" class="form-label"><i class='fas fa-envelope me-2'></i> Email Address</label>
              <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($row['email']); ?>" required />
            </div>
            <div class="mb-3">
              <label for="password" class="form-label"><i class='fas fa-key me-2'></i> Password</label>
              <input type="text" class="form-control" id="password" name="password" value="<?php echo htmlspecialchars($row['password']); ?>" required />
            </div>
            <div class="d-flex gap-3">
              <button type="submit" class="btn btn-primary flex-fill"><i class='fas fa-save me-2'></i> Save Changes</button>
              <a href="manage_student.php" class="btn btn-outline-secondary flex-fill"><i class='fas fa-times me-2'></i> Cancel</a>
            </div>
          </form>
        <?php } else { echo '<p class="text-muted">Student not found.</p>'; } ?>
        <p class="mt-3"><a href="manage_student.php" class="text-decoration-none">← Back to list</a></p>
      </div>
    </div>
    <?php
    require '../footer.php';
    exit();
}

// List only students added by this teacher
$teacher_name = '';
if (isset($_SESSION['id'])) {
    $qt = $conn->prepare("SELECT name FROM users WHERE id = ?");
    $qt->bind_param('i', $_SESSION['id']);
    $qt->execute();
    $resn = $qt->get_result();
    $rn = $resn ? $resn->fetch_assoc() : null;
    $qt->close();
    $teacher_name = $rn ? $rn['name'] : '';
}

$stmt = $conn->prepare("SELECT u.id,u.name,u.email,s.added_by FROM users u LEFT JOIN students s ON u.id=s.id WHERE u.role='student' AND s.added_by = ? ORDER BY u.id DESC");
$stmt->bind_param('s', $teacher_name);
$stmt->execute();
$list = $stmt->get_result();
$stmt->close();
?>
<div class="card shadow-sm mb-4">
  <div class="card-body p-4">
    <div class="d-flex align-items-center gap-3 mb-4">
      <div class="icon-container" style="width:48px;height:48px;font-size:20px;"><i class='fas fa-book-reader'></i></div>
      <div>
        <h1 class="h4 fw-bold mb-0">My Students</h1>
        <p class="text-muted mb-0">View and manage students that you have added to the system.</p>
      </div>
    </div>
    <?php if (!empty($message)): ?>
      <div class="alert alert-success d-flex align-items-center" role="alert">
        <i class="fas fa-check-circle me-2"></i>
        <div><?php echo htmlspecialchars($message); ?></div>
      </div>
    <?php endif; ?>
    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($r = $list->fetch_assoc()) { ?>
            <tr>
              <td><?php echo (int)$r['id']; ?></td>
              <td><?php echo htmlspecialchars($r['name']); ?></td>
              <td><?php echo htmlspecialchars($r['email']); ?></td>
              <td>
                <a href="manage_student.php?edit=<?php echo (int)$r['id']; ?>" class="btn btn-sm btn-outline-primary me-2">Edit</a>
                <form method="POST" class="d-inline" onsubmit="return confirm('Delete this student?');">
                  <input type="hidden" name="delete_id" value="<?php echo (int)$r['id']; ?>" />
                  <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                </form>
              </td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php require '../footer.php'; ?>

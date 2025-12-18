<?php
require '../auth_middleware.php';
require '../db.php';
checkRole('admin');
require '../header.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_id'])) {
        $id = (int)$_POST['delete_id'];
        // find teacher name
        $q = $conn->prepare("SELECT name FROM users WHERE id = ? AND role='teacher'");
        $q->bind_param('i', $id);
        $q->execute();
        $res = $q->get_result();
        $r = $res ? $res->fetch_assoc() : null;
        $q->close();
        $teacher_name = $r ? $r['name'] : null;
        // delete students added by this teacher (both users and students rows)
        if ($teacher_name) {
            $s = $conn->prepare("SELECT id FROM students WHERE added_by = ? AND added_role = 'teacher'");
            $s->bind_param('s', $teacher_name);
            $s->execute();
            $res2 = $s->get_result();
            while ($row = $res2->fetch_assoc()) {
                $sid = (int)$row['id'];
                $d1 = $conn->prepare("DELETE FROM students WHERE id = ?");
                $d1->bind_param('i', $sid);
                $d1->execute();
                $d1->close();
                $d2 = $conn->prepare("DELETE FROM users WHERE id = ?");
                $d2->bind_param('i', $sid);
                $d2->execute();
                $d2->close();
            }
            $s->close();
        }
        // delete teacher user
        $d = $conn->prepare("DELETE FROM users WHERE id = ? AND role='teacher'");
        $d->bind_param('i', $id);
        $d->execute();
        $d->close();
        $message = 'Teacher deleted (and their students removed).';
    }
    if (isset($_POST['update_id'])) {
        $id = (int)$_POST['update_id'];
        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $u = $conn->prepare("UPDATE users SET name = ?, email = ?, password = ? WHERE id = ? AND role='teacher'");
        $u->bind_param('sssi', $name, $email, $password, $id);
        $u->execute();
        $u->close();
        $message = 'Teacher updated.';
    }
}

if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $q = $conn->prepare("SELECT id,name,email,password FROM users WHERE id = ? AND role='teacher'");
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
          <h1 class="h3 fw-bold">Edit Teacher</h1>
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
              <label for="name" class="form-label"><i class='fas fa-user me-2'></i> Teacher Name</label>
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
              <a href="manage_teacher.php" class="btn btn-outline-secondary flex-fill"><i class='fas fa-times me-2'></i> Cancel</a>
            </div>
          </form>
        <?php } else { echo '<p class="text-muted">Teacher not found.</p>'; } ?>
        <p class="mt-3"><a href="manage_teacher.php" class="text-decoration-none">← Back to list</a></p>
      </div>
    </div>
    <?php
    require '../footer.php';
    exit();
}

$list = $conn->query("SELECT id,name,email FROM users WHERE role='teacher' ORDER BY id DESC");
?>
<div class="card shadow-sm mb-4">
  <div class="card-body p-4">
    <div class="d-flex align-items-center gap-3 mb-4">
      <div class="icon-container" style="width:48px;height:48px;font-size:20px;"><i class='fas fa-users'></i></div>
      <div>
        <h1 class="h4 fw-bold mb-0">Manage Teachers</h1>
        <p class="text-muted mb-0">View, edit, and manage all teacher accounts. Deleting a teacher removes their students.</p>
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
                <a href="manage_teacher.php?edit=<?php echo (int)$r['id']; ?>" class="btn btn-sm btn-outline-primary me-2">Edit</a>
                <form method="POST" class="d-inline" onsubmit="return confirm('Delete this teacher and their students?');">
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

<?php
require_once '../config/database.php';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
require_once '../includes/navbar.php';
check_auth();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $course_code = sanitize($_POST['course_code']);
  $course_name = sanitize($_POST['course_name']);
  $description = sanitize($_POST['description']);

  try {
    $stmt = $pdo->prepare("INSERT INTO courses (course_code, course_name, description) VALUES (?, ?, ?)");
    $stmt->execute([$course_code, $course_name, $description]);
    set_flash_message('success', 'Course catalog structural parameters logged.');
    echo "<script>window.location.href='index.php';</script>";
    exit;
  } catch (PDOException $e) {
    $error = "Error saving course record: Unique index configuration violation.";
  }
}
?>

<div class="card shadow-sm mx-auto" style="max-width: 600px;">
  <div class="card-header bg-primary text-white fw-bold">Create New Course Module</div>
  <div class="card-body">
    <?php if ($error): ?>
      <div class="alert alert-danger">
        <?php echo $error; ?>
      </div>
    <?php endif; ?>
    <form method="POST">
      <div class="mb-3">
        <label class="form-label">Course Code</label>
        <input type="text" name="course_code" class="form-control" placeholder="e.g. DIT 2103" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Course Title</label>
        <input type="text" name="course_name" class="form-control" placeholder="e.g. Structured Programming" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Description Notes</label>
        <textarea name="description" class="form-control" rows="3"></textarea>
      </div>
      <div class="d-flex gap-2 justify-content-end">
        <a href="index.php" class="btn btn-secondary">Cancel</a>
        <button type="submit" class="btn btn-primary">Save Course</button>
      </div>
    </form>
  </div>
</div>

<?php require_once '../includes/footer.php'; ?>
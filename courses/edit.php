<?php
require_once '../config/database.php';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
require_once '../includes/navbar.php';
check_auth();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->execute([$id]);
$course = $stmt->fetch();

if (!$course) {
  set_flash_message('danger', 'Course record missing.');
  echo "<script>window.location.href='index.php';</script>";
  exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $course_code = sanitize($_POST['course_code']);
  $course_name = sanitize($_POST['course_name']);
  $description = sanitize($_POST['description']);

  try {
    $update = $pdo->prepare("UPDATE courses SET course_code = ?, course_name = ?, description = ? WHERE id = ?");
    $update->execute([$course_code, $course_name, $description, $id]);
    set_flash_message('success', 'Course modifications updated.');
    echo "<script>window.location.href='index.php';</script>";
    exit;
  } catch (PDOException $e) {
    $error = "Error updating course record.";
  }
}
?>

<div class="card shadow-sm mx-auto" style="max-width: 600px;">
  <div class="card-header bg-warning text-white fw-bold">Modify Course Parameters</div>
  <div class="card-body">
    <?php if ($error): ?>
      <div class="alert alert-danger">
        <?php echo $error; ?>
      </div>
    <?php endif; ?>
    <form method="POST">
      <div class="mb-3">
        <label class="form-label">Course Code</label>
        <input type="text" name="course_code" class="form-control"
          value="<?php echo sanitize($course['course_code']); ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Course Title</label>
        <input type="text" name="course_name" class="form-control"
          value="<?php echo sanitize($course['course_name']); ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Description Notes</label>
        <textarea name="description" class="form-control"
          rows="3"><?php echo sanitize($course['description']); ?></textarea>
      </div>
      <div class="d-flex gap-2 justify-content-end">
        <a href="index.php" class="btn btn-secondary">Cancel</a>
        <button type="submit" class="btn btn-warning text-white">Save Changes</button>
      </div>
    </form>
  </div>
</div>

<?php require_once '../includes/footer.php'; ?>
<?php
require_once '../config/database.php';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
require_once '../includes/navbar.php';
check_auth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $student_id = (int) $_POST['student_id'];
  $course_id = (int) $_POST['course_id'];
  $grade = (float) $_POST['grade'];

  $stmt = $pdo->prepare("
        INSERT INTO grades (student_id, course_id, grade) VALUES (?, ?, ?)
        ON DUPLICATE KEY UPDATE grade = VALUES(grade)
    ");
  $stmt->execute([$student_id, $course_id, $grade]);
  set_flash_message('success', 'Grade transaction metric stored successfully.');
  echo "<script>window.location.href='index.php';</script>";
  exit;
}

$students = $pdo->query("SELECT id, reg_number, first_name, last_name FROM students ORDER BY reg_number ASC")->fetchAll();
$courses = $pdo->query("SELECT id, course_code, course_name FROM courses ORDER BY course_code ASC")->fetchAll();
?>

<div class="card shadow-sm mx-auto" style="max-width: 600px;">
  <div class="card-header bg-primary text-white fw-bold">Log Student Exam Marks</div>
  <div class="card-body">
    <form method="POST">
      <div class="mb-3">
        <label class="form-label">Select Target Student Profile</label>
        <select name="student_id" class="form-select" required>
          <option value="">-- Select Student Target --</option>
          <?php foreach ($students as $st): ?>
            <option value="<?php echo $st['id']; ?>">
              <?php echo sanitize($st['reg_number'] . ' - ' . $st['first_name'] . ' ' . $st['last_name']); ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Select Associated Course Module</label>
        <select name="course_id" class="form-select" required>
          <option value="">-- Select Course Module --</option>
          <?php foreach ($courses as $co): ?>
            <option value="<?php echo $co['id']; ?>">
              <?php echo sanitize($co['course_code'] . ' - ' . $co['course_name']); ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="mb-4">
        <label class="form-label">Marks Achieved (0 - 100)</label>
        <input type="number" name="grade" step="0.1" min="0" max="100" class="form-control" placeholder="e.g. 74.5"
          required>
      </div>
      <div class="d-flex gap-2 justify-content-end">
        <a href="index.php" class="btn btn-secondary">Back</a>
        <button type="submit" class="btn btn-primary">Save Grades</button>
      </div>
    </form>
  </div>
</div>

<?php require_once '../includes/footer.php'; ?>
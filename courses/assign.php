<?php
require_once '../config/database.php';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
require_once '../includes/navbar.php';
check_auth();

$course_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$course = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
$course->execute([$course_id]);
$c = $course->fetch();

if (!$c) {
  set_flash_message('danger', 'Target course missing.');
  echo "<script>window.location.href='index.php';</script>";
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['student_id'])) {
  $student_id = (int) $_POST['student_id'];
  try {
    $enroll = $pdo->prepare("INSERT INTO enrollments (student_id, course_id) VALUES (?, ?)");
    $enroll->execute([$student_id, $course_id]);
    set_flash_message('success', 'Student added to class.');
  } catch (PDOException $e) {
    set_flash_message('danger', 'Student is already enrolled in this course.');
  }
}

$students = $pdo->query("SELECT id, reg_number, first_name, last_name FROM students ORDER BY last_name ASC")->fetchAll();
$enrolled = $pdo->prepare("
    SELECT s.id, s.reg_number, s.first_name, s.last_name 
    FROM enrollments e 
    JOIN students s ON e.student_id = s.id 
    WHERE e.course_id = ?
");
$enrolled->execute([$course_id]);
$enrolledStudents = $enrolled->fetchAll();
?>

<div class="row g-4">
  <div class="col-md-5">
    <div class="card shadow-sm">
      <div class="card-header bg-dark text-white fw-bold">Enroll Student in:
        <?php echo sanitize($c['course_code']); ?>
      </div>
      <div class="card-body">
        <form method="POST">
          <div class="mb-3">
            <label class="form-label">Select Student Profile</label>
            <select name="student_id" class="form-select" required>
              <option value="">-- Select Profile Target --</option>
              <?php foreach ($students as $st): ?>
                <option value="<?php echo $st['id']; ?>">
                  <?php echo sanitize($st['reg_number'] . ' - ' . $st['first_name'] . ' ' . $st['last_name']); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <button type="submit" class="btn btn-success w-100">Confirm Enrollment</button>
        </form>
      </div>
    </div>
  </div>

  <div class="col-md-7">
    <div class="card shadow-sm">
      <div class="card-header bg-transparent fw-bold">Currently Enrolled Class Registry</div>
      <div class="card-body p-0">
        <table class="table mb-0 align-middle">
          <thead>
            <tr>
              <th class="px-3">Reg Number</th>
              <th>Student Name</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($enrolledStudents)): ?>
              <tr>
                <td colspan="2" class="text-center text-muted py-3">No active student enrollments logged.</td>
              </tr>
            <?php else: ?>
              <?php foreach ($enrolledStudents as $es): ?>
                <tr>
                  <td class="px-3 font-monospace small">
                    <?php echo sanitize($es['reg_number']); ?>
                  </td>
                  <td>
                    <?php echo sanitize($es['first_name'] . ' ' . $es['last_name']); ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php require_once '../includes/footer.php'; ?>
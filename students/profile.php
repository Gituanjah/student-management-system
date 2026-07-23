<?php
require_once '../config/database.php';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
require_once '../includes/navbar.php';
check_auth();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
  set_flash_message('danger', 'Profile lookup target reference missing.');
  echo "<script>window.location.href='index.php';</script>";
  exit;
}

// Fetch individual structural performance evaluation arrays metrics
$gradesStmt = $pdo->prepare("
    SELECT c.course_code, c.course_name, g.grade 
    FROM grades g 
    JOIN courses c ON g.course_id = c.id 
    WHERE g.student_id = ?
");
$gradesStmt->execute([$id]);
$reportCards = $gradesStmt->fetchAll();

$totalScore = 0;
foreach ($reportCards as $rc) {
  $totalScore += $rc['grade'];
}
$averageScore = count($reportCards) > 0 ? number_format($totalScore / count($reportCards), 2) . '%' : 'No grades logged';
?>

<div class="row g-4">
  <div class="col-md-4 text-center">
    <div class="card p-4 shadow-sm">
      <img src="../uploads/profiles/<?php echo $student['profile_pic']; ?>"
        class="rounded-circle mx-auto img-thumbnail mb-3" style="width:160px; height:160px; object-fit: cover;"
        onerror="this.src='https://cdn-icons-png.flaticon.com/512/149/149071.png'">
      <h4>
        <?php echo sanitize($student['first_name'] . ' ' . $student['last_name']); ?>
      </h4>
      <p class="text-muted small mb-3">
        <?php echo sanitize($student['reg_number']); ?>
      </p>
      <hr>
      <div class="text-start">
        <p class="mb-1"><strong>Email:</strong>
          <?php echo sanitize($student['email']); ?>
        </p>
        <p class="mb-1"><strong>Phone:</strong>
          <?php echo sanitize($student['phone']); ?>
        </p>
        <p class="mb-1"><strong>Gender:</strong>
          <?php echo $student['gender']; ?>
        </p>
        <p class="mb-1"><strong>DOB:</strong>
          <?php echo $student['dob']; ?>
        </p>
        <p class="mb-0"><strong>Term Performance Avg:</strong> <span class="badge bg-primary">
            <?php echo $averageScore; ?>
          </span></p>
      </div>
    </div>
  </div>
  <div class="col-md-8">
    <div class="card shadow-sm">
      <div class="card-header bg-transparent fw-bold d-flex justify-content-between align-items-center">
        <span>Academic Record & Grade Sheet Summary</span>
        <a href="../grades/report-card.php?id=<?php echo $student['id']; ?>" class="btn btn-sm btn-outline-dark"><i
            class="fa-solid fa-print"></i> Print Report Card</a>
      </div>
      <div class="card-body p-0">
        <table class="table table-striped align-middle mb-0">
          <thead>
            <tr>
              <th class="px-3">Code</th>
              <th>Course Name</th>
              <th>Logged Grade</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($reportCards)): ?>
              <tr>
                <td colspan="3" class="text-center text-muted py-4">No academic evaluation classes mapping assigned to
                  this student.</td>
              </tr>
            <?php else: ?>
              <?php foreach ($reportCards as $rc): ?>
                <tr>
                  <td class="px-3 fw-bold">
                    <?php echo sanitize($rc['course_code']); ?>
                  </td>
                  <td>
                    <?php echo sanitize($rc['course_name']); ?>
                  </td>
                  <td><span class="badge bg-secondary">
                      <?php echo number_format($rc['grade'], 1); ?>%
                    </span></td>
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
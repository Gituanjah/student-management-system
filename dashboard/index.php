<?php
require_once '../config/database.php';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
require_once '../includes/navbar.php';
check_auth();

// Calculation metrics
$totalStudents = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
$totalCourses = $pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn();
$avgGrade = $pdo->query("SELECT AVG(grade) FROM grades")->fetchColumn();
$avgGrade = $avgGrade ? number_format($avgGrade, 1) . '%' : 'N/A';

$recentStudents = $pdo->query("SELECT * FROM students ORDER BY id DESC LIMIT 5")->fetchAll();
?>

<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="card p-3 border-start border-primary border-4 shadow-sm">
      <div class="d-flex align-items-center justify-content-between">
        <div>
          <h6 class="text-muted text-uppercase small">Total Students Enrolled</h6>
          <h3 class="mb-0 fw-bold"><?php echo $totalStudents; ?></h3>
        </div>
        <i class="fa-solid fa-user-graduate fa-2x text-primary opacity-50"></i>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card p-3 border-start border-success border-4 shadow-sm">
      <div class="d-flex align-items-center justify-content-between">
        <div>
          <h6 class="text-muted text-uppercase small">Active System Courses</h6>
          <h3 class="mb-0 fw-bold"><?php echo $totalCourses; ?></h3>
        </div>
        <i class="fa-solid fa-book fa-2x text-success opacity-50"></i>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card p-3 border-start border-warning border-4 shadow-sm">
      <div class="d-flex align-items-center justify-content-between">
        <div>
          <h6 class="text-muted text-uppercase small">Performance Average</h6>
          <h3 class="mb-0 fw-bold"><?php echo $avgGrade; ?></h3>
        </div>
        <i class="fa-solid fa-chart-line fa-2x text-warning opacity-50"></i>
      </div>
    </div>
  </div>
</div>

<div class="row g-4">
  <div class="col-lg-7">
    <div class="card shadow-sm h-100">
      <div class="card-header bg-transparent fw-bold"><i class="fa-solid fa-chart-bar me-2"></i>System Grading
        Performance Analytics Map</div>
      <div class="card-body" style="position: relative; height: 320px;">
        <canvas id="analyticsChart"></canvas>
      </div>
    </div>
  </div>
  <div class="col-lg-5">
    <div class="card shadow-sm h-100">
      <div class="card-header bg-transparent fw-bold"><i class="fa-solid fa-clock me-2"></i>Recently Enrolled Admissions
      </div>
      <div class="card-body p-0">
        <ul class="list-group list-group-flush">
          <?php if (empty($recentStudents)): ?>
            <li class="list-group-item text-muted text-center py-4">No student profiles created yet.</li>
          <?php else: ?>
            <?php foreach ($recentStudents as $rs): ?>
              <li class="list-group-item d-flex align-items-center justify-content-between py-2">
                <div class="d-flex align-items-center">
                  <img src="../uploads/profiles/<?php echo $rs['profile_pic']; ?>" class="rounded-circle me-3 border"
                    width="40" height="40" onerror="this.src='https://cdn-icons-png.flaticon.com/512/149/149071.png'">
                  <div>
                    <div class="fw-bold text-dark small"><?php echo sanitize($rs['first_name'] . ' ' . $rs['last_name']); ?>
                    </div>
                    <span class="text-muted xsmall"
                      style="font-size: 0.75rem;"><?php echo sanitize($rs['reg_number']); ?></span>
                  </div>
                </div>
                <a href="../students/profile.php?id=<?php echo $rs['id']; ?>"
                  class="btn btn-sm btn-outline-secondary py-0 px-2"><i class="fa-solid fa-eye"></i></a>
              </li>
            <?php endforeach; ?>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </div>
</div>

<script src="../assets/js/charts.js" defer></script>
<?php require_once '../includes/footer.php'; ?>
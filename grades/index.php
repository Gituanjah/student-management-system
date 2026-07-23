<?php
require_once '../config/database.php';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
require_once '../includes/navbar.php';
check_auth();

$grades = $pdo->query("
    SELECT s.id as student_id, s.reg_number, s.first_name, s.last_name, c.course_code, g.grade 
    FROM grades g
    JOIN students s ON g.student_id = s.id
    JOIN courses c ON g.course_id = c.id
    ORDER BY s.reg_number ASC
")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h2>Grade Book Matrix</h2>
  <a href="manage.php" class="btn btn-primary btn-sm"><i class="fa-solid fa-square-poll-horizontal"></i> Record / Enter
    Grade Values</a>
</div>

<div class="card shadow-sm">
  <div class="card-body p-0">
    <table class="table table-striped align-middle mb-0">
      <thead>
        <tr>
          <th class="px-4">Reg Number</th>
          <th>Student Name</th>
          <th>Course Code</th>
          <th>Marks Logged</th>
          <th class="text-center">Action View</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($grades)): ?>
          <tr>
            <td colspan="5" class="text-center text-muted py-4">No student grading indexes submitted yet.</td>
          </tr>
        <?php else: ?>
          <?php foreach ($grades as $gr): ?>
            <tr>
              <td class="px-4 font-monospace">
                <?php echo sanitize($gr['reg_number']); ?>
              </td>
              <td>
                <?php echo sanitize($gr['first_name'] . ' ' . $gr['last_name']); ?>
              </td>
              <td class="fw-bold text-secondary">
                <?php echo sanitize($gr['course_code']); ?>
              </td>
              <td><span class="fw-bold text-success">
                  <?php echo number_format($gr['grade'], 1); ?>%
                </span></td>
              <td class="text-center">
                <a href="manage.php?student_id=<?php echo $gr['student_id']; ?>"
                  class="btn btn-sm btn-outline-warning py-0 px-2">Update</a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once '../includes/footer.php'; ?>
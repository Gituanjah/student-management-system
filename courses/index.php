<?php
require_once '../config/database.php';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
require_once '../includes/navbar.php';
check_auth();

$courses = $pdo->query("SELECT * FROM courses ORDER BY course_code ASC")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h2>Course Catalog Management</h2>
  <a href="add.php" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus"></i> Create New Course</a>
</div>

<div class="card shadow-sm">
  <div class="card-body p-0">
    <table class="table table-hover align-middle mb-0">
      <thead>
        <tr>
          <th class="px-4">Course Code</th>
          <th>Course Title</th>
          <th>Description Schema</th>
          <th class="text-center">Action Framework</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($courses)): ?>
          <tr>
            <td colspan="4" class="text-center text-muted py-4">No courses logged in the module.</td>
          </tr>
        <?php else: ?>
          <?php foreach ($courses as $c): ?>
            <tr>
              <td class="px-4 fw-bold text-primary">
                <?php echo sanitize($c['course_code']); ?>
              </td>
              <td>
                <?php echo sanitize($c['course_name']); ?>
              </td>
              <td>
                <?php echo sanitize($c['description']); ?>
              </td>
              <td class="text-center">
                <a href="assign.php?id=<?php echo $c['id']; ?>" class="btn btn-sm btn-success py-0 px-2"><i
                    class="fa-solid fa-user-plus"></i> Enroll Students</a>
                <a href="edit.php?id=<?php echo $c['id']; ?>" class="btn btn-sm btn-warning text-white py-0 px-2"><i
                    class="fa-solid fa-pen"></i> Edit</a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once '../includes/footer.php'; ?>
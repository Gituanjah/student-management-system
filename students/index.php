<?php
require_once '../config/database.php';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
require_once '../includes/navbar.php';
check_auth();

$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

if ($search !== '') {
  $stmt = $pdo->prepare("SELECT * FROM students WHERE reg_number LIKE ? OR first_name LIKE ? OR last_name LIKE ? ORDER BY id DESC");
  $stmt->execute(["%$search%", "%$search%", "%$search%"]);
} else {
  $stmt = $pdo->query("SELECT * FROM students ORDER BY id DESC");
}
$students = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
  <h2>Student Registry</h2>
  <div class="d-flex gap-2">
    <a href="../reports/export-csv.php" class="btn btn-outline-success btn-sm"><i class="fa-solid fa-file-csv"></i>
      Export CSV</a>
    <a href="add.php" class="btn btn-primary btn-sm"><i class="fa-solid fa-user-plus"></i> Add Student</a>
  </div>
</div>

<div class="card shadow-sm">
  <div class="card-body">
    <form method="GET" action="index.php" class="row g-2 mb-3">
      <div class="col-md-4">
        <input type="text" name="search" class="form-control form-control-sm" placeholder="Search by Reg Num or Name..."
          value="<?php echo $search; ?>">
      </div>
      <div class="col-md-2">
        <button type="submit" class="btn btn-dark btn-sm w-100"><i class="fa-solid fa-magnifying-glass"></i>
          Search</button>
      </div>
    </form>

    <div class="table-responsive">
      <table class="table table-hover align-middle">
        <thead>
          <tr>
            <th>Photo</th>
            <th>Reg Number</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Gender</th>
            <th class="text-center">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($students)): ?>
            <tr>
              <td colspan="6" class="text-center text-muted py-4">No tracking entries found.</td>
            </tr>
          <?php else: ?>
            <?php foreach ($students as $s): ?>
              <tr>
                <td>
                  <img src="../uploads/profiles/<?php echo $s['profile_pic']; ?>" class="rounded-circle border" width="40"
                    height="40" onerror="this.src='https://cdn-icons-png.flaticon.com/512/149/149071.png'">
                </td>
                <td class="fw-bold"><?php echo sanitize($s['reg_number']); ?></td>
                <td><?php echo sanitize($s['first_name'] . ' ' . $s['last_name']); ?></td>
                <td><?php echo sanitize($s['email']); ?></td>
                <td><?php echo $s['gender']; ?></td>
                <td class="text-center">
                  <a href="profile.php?id=<?php echo $s['id']; ?>" class="btn btn-sm btn-info text-white py-0 px-2"><i
                      class="fa-solid fa-address-card"></i> View</a>
                  <a href="edit.php?id=<?php echo $s['id']; ?>" class="btn btn-sm btn-warning text-white py-0 px-2"><i
                      class="fa-solid fa-pen"></i> Edit</a>
                  <a href="delete.php?id=<?php echo $s['id']; ?>" class="btn btn-sm btn-danger py-0 px-2"
                    onclick="return confirm('Are you sure you want to delete this record?');"><i
                      class="fa-solid fa-trash"></i> Delete</a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php require_once '../includes/footer.php'; ?>
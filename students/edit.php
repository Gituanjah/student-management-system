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
  set_flash_message('danger', 'Student record tracking profile target target reference missing.');
  echo "<script>window.location.href='index.php';</script>";
  exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $first_name = sanitize($_POST['first_name']);
  $last_name = sanitize($_POST['last_name']);
  $email = sanitize($_POST['email']);
  $phone = sanitize($_POST['phone']);
  $dob = $_POST['dob'];
  $gender = $_POST['gender'];

  if (preg_match('/^[0-9]+$/', $first_name) || preg_match('/^[0-9]+$/', $last_name)) {
    $errors[] = "Names cannot consist entirely of numeric input strings.";
  }

  $profile_pic = $student['profile_pic'];
  if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === UPLOAD_ERR_OK) {
    $fileTmpPath = $_FILES['profile_pic']['tmp_name'];
    $fileName = $_FILES['profile_pic']['name'];
    $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    $allowedExtensions = ['jpg', 'jpeg', 'png'];
    if (in_array($fileExtension, $allowedExtensions)) {
      $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
      if (move_uploaded_file($fileTmpPath, '../uploads/profiles/' . $newFileName)) {
        $profile_pic = $newFileName;
      }
    } else {
      $errors[] = "Invalid profile picture format file extension type.";
    }
  }

  if (empty($errors)) {
    try {
      $update = $pdo->prepare("UPDATE students SET first_name = ?, last_name = ?, email = ?, phone = ?, dob = ?, gender = ?, profile_pic = ? WHERE id = ?");
      $update->execute([$first_name, $last_name, $email, $phone, $dob, $gender, $profile_pic, $id]);
      set_flash_message('success', 'Profile modification applied successfully.');
      echo "<script>window.location.href='index.php';</script>";
      exit;
    } catch (PDOException $e) {
      $errors[] = "Database operation failure: " . $e->getMessage();
    }
  }
}
?>

<div class="card shadow-sm max-width-form mx-auto" style="max-width: 700px;">
  <div class="card-header bg-warning text-white fw-bold">Edit Student Details:
    <?php echo sanitize($student['reg_number']); ?>
  </div>
  <div class="card-body">
    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger">
        <?php echo implode('<br>', $errors); ?>
      </div>
    <?php endif; ?>
    <form method="POST" enctype="multipart/form-data">
      <div class="row g-3 mb-3">
        <div class="col-md-6">
          <label class="form-label">First Name</label>
          <input type="text" name="first_name" class="form-control"
            value="<?php echo sanitize($student['first_name']); ?>" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Last Name</label>
          <input type="text" name="last_name" class="form-control"
            value="<?php echo sanitize($student['last_name']); ?>" required>
        </div>
      </div>
      <div class="row g-3 mb-3">
        <div class="col-md-6">
          <label class="form-label">Email Address</label>
          <input type="email" name="email" class="form-control" value="<?php echo sanitize($student['email']); ?>"
            required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Phone Number</label>
          <input type="text" name="phone" class="form-control" value="<?php echo sanitize($student['phone']); ?>">
        </div>
      </div>
      <div class="row g-3 mb-4">
        <div class="col-md-4">
          <label class="form-label">Date of Birth</label>
          <input type="date" name="dob" class="form-control" value="<?php echo $student['dob']; ?>">
        </div>
        <div class="col-md-4">
          <label class="form-label">Gender</label>
          <select name="gender" class="form-select">
            <option value="Male" <?php echo ($student['gender'] === 'Male') ? 'selected' : ''; ?>>Male</option>
            <option value="Female" <?php echo ($student['gender'] === 'Female') ? 'selected' : ''; ?>>Female</option>
            <option value="Other" <?php echo ($student['gender'] === 'Other') ? 'selected' : ''; ?>>Other</option>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">Change Photo</label>
          <input type="file" name="profile_pic" class="form-control">
        </div>
      </div>
      <div class="d-flex gap-2 justify-content-end">
        <a href="index.php" class="btn btn-secondary">Cancel</a>
        <button type="submit" class="btn btn-warning text-white">Update Entry</button>
      </div>
    </form>
  </div>
</div>

<?php require_once '../includes/footer.php'; ?>
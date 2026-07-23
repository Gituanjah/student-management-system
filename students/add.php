<?php
require_once '../config/database.php';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
require_once '../includes/navbar.php';
check_auth();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $reg_number = sanitize($_POST['reg_number']);
  $first_name = sanitize($_POST['first_name']);
  $last_name = sanitize($_POST['last_name']);
  $email = sanitize($_POST['email']);
  $phone = sanitize($_POST['phone']);
  $dob = $_POST['dob'];
  $gender = $_POST['gender'];

  // Registration input filters criteria matches validation rule
  if (preg_match('/^[0-9]+$/', $first_name) || preg_match('/^[0-9]+$/', $last_name)) {
    $errors[] = "Names cannot consist entirely of numeric character inputs.";
  }

  $profile_pic = 'default.png';
  if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === UPLOAD_ERR_OK) {
    $fileTmpPath = $_FILES['profile_pic']['tmp_name'];
    $fileName = $_FILES['profile_pic']['name'];
    $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    $allowedExtensions = ['jpg', 'jpeg', 'png'];
    if (in_array($fileExtension, $allowedExtensions)) {
      $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
      $uploadFileDir = '../uploads/profiles/';

      if (!is_dir($uploadFileDir)) {
        mkdir($uploadFileDir, 0755, true);
      }

      if (move_uploaded_file($fileTmpPath, $uploadFileDir . $newFileName)) {
        $profile_pic = $newFileName;
      }
    } else {
      $errors[] = "Invalid profile picture format file extension type (Only JPG, JPEG, and PNG allowed).";
    }
  }

  if (empty($errors)) {
    try {
      $stmt = $pdo->prepare("INSERT INTO students (reg_number, first_name, last_name, email, phone, dob, gender, profile_pic) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
      $stmt->execute([$reg_number, $first_name, $last_name, $email, $phone, $dob, $gender, $profile_pic]);
      set_flash_message('success', 'Student record successfully generated.');
      echo "<script>window.location.href='index.php';</script>";
      exit;
    } catch (PDOException $e) {
      $errors[] = "Write conflict error: Verification registration configuration identity exists: " . $e->getMessage();
    }
  }
}
?>

<div class="card shadow-sm max-width-form mx-auto" style="max-width: 700px;">
  <div class="card-header bg-primary text-white fw-bold">Add Student Profile</div>
  <div class="card-body">
    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger">
        <?php echo implode('<br>', $errors); ?>
      </div>
    <?php endif; ?>
    <form method="POST" action="add.php" enctype="multipart/form-data">
      <div class="row g-3 mb-3">
        <div class="col-md-6">
          <label class="form-label">Reg Number</label>
          <input type="text" name="reg_number" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Email Address</label>
          <input type="email" name="email" class="form-control" required>
        </div>
      </div>
      <div class="row g-3 mb-3">
        <div class="col-md-6">
          <label class="form-label">First Name</label>
          <input type="text" name="first_name" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Last Name</label>
          <input type="text" name="last_name" class="form-control" required>
        </div>
      </div>
      <div class="row g-3 mb-3">
        <div class="col-md-6">
          <label class="form-label">Phone Number</label>
          <input type="text" name="phone" class="form-control">
        </div>
        <div class="col-md-6">
          <label class="form-label">Date of Birth</label>
          <input type="date" name="dob" class="form-control">
        </div>
      </div>
      <div class="row g-3 mb-4">
        <div class="col-md-6">
          <label class="form-label">Gender</label>
          <select name="gender" class="form-select">
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label">Profile Image File</label>
          <input type="file" name="profile_pic" class="form-control">
        </div>
      </div>
      <div class="d-flex gap-2 justify-content-end">
        <a href="index.php" class="btn btn-secondary">Cancel</a>
        <button type="submit" class="btn btn-primary">Save Student</button>
      </div>
    </form>
  </div>
</div>

<?php require_once '../includes/footer.php'; ?>
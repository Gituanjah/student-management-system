<?php
require_once '../config/database.php';
require_once '../includes/functions.php';
redirect_if_logged_in();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = sanitize($_POST['username']);
  $email = sanitize($_POST['email']);
  $password = $_POST['password'];

  // Username validation rule (reject pure number entries)
  if (preg_match('/^[0-9]+$/', $username)) {
    $errors[] = "Username cannot consist entirely of numbers.";
  }
  if (strlen($username) < 4) {
    $errors[] = "Username must be at least 4 characters long.";
  }
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please provide a valid email structure.";
  }
  if (strlen($password) < 6) {
    $errors[] = "Password must be at least 6 characters long.";
  }

  if (empty($errors)) {
    // Confirm uniqueness constraints parameters
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$username, $email]);
    if ($stmt->rowCount() > 0) {
      $errors[] = "Username or Email address already taken.";
    } else {
      $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
      $insert = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
      if ($insert->execute([$username, $email, $hashedPassword])) {
        set_flash_message('success', 'Registration successful! You can now login.');
        header("Location: login.php");
        exit;
      }
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <title>Register - SMS</title>
</head>

<body class="bg-light d-flex align-items-center vh-100">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-4">
        <div class="card shadow">
          <div class="card-body">
            <h3 class="card-title text-center mb-4">Register Accounts</h3>
            <?php if (!empty($errors)): ?>
              <div class="alert alert-danger"><?php echo implode('<br>', $errors); ?></div>
            <?php endif; ?>
            <form action="register.php" method="POST">
              <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required>
              </div>
              <div class="mb-3">
                <label>Email Address</label>
                <input type="email" name="email" class="form-control" required>
              </div>
              <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
              </div>
              <button type="submit" class="btn btn-primary w-100">Register</button>
            </form>
            <div class="text-center mt-3"><a href="login.php">Login here</a></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>

</html>
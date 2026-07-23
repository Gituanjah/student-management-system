<?php
// grades/delete.php
require_once '../config/database.php';
require_once '../functions.php';

// Check if a grade ID was passed in the URL
if (isset($_GET['id']) && !empty($_GET['id'])) {
  $grade_id = intval($_GET['id']);

  // Prepare the SQL statement to delete the specific grade record safely
  $query = "DELETE FROM grades WHERE id = ?";

  if ($stmt = mysqli_prepare($conn, $query)) {
    // Bind the integer ID parameter
    mysqli_stmt_bind_param($stmt, "i", $grade_id);

    // Execute the query
    if (mysqli_stmt_execute($stmt)) {
      // Redirect back to the main grades dashboard with a status notification
      header("Location: view_grades.php?status=success");
      exit();
    } else {
      die("Error deleting grade record: " . mysqli_error($conn));
    }
    mysqli_stmt_close($stmt);
  } else {
    die("Error preparing statement: " . mysqli_error($conn));
  }
} else {
  // If no valid ID is provided, bounce the user back to the grades page
  header("Location: view_grades.php");
  exit();
}
?>
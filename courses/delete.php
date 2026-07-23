<?php
// courses/delete.php
require_once '../config/database.php';
require_once '../functions.php';

// Check if an ID was passed in the URL
if (isset($_GET['id']) && !empty($_GET['id'])) {
  $course_id = intval($_GET['id']);

  // Prepare the SQL statement to delete the course safely
  $query = "DELETE FROM courses WHERE id = ?";

  if ($stmt = mysqli_prepare($conn, $query)) {
    // Bind the integer ID parameter
    mysqli_stmt_bind_param($stmt, "i", $course_id);

    // Execute the query
    if (mysqli_stmt_execute($stmt)) {
      // Redirect back to the main courses list with a status notification
      header("Location: view_courses.php?status=deleted");
      exit();
    } else {
      die("Error executing delete query: " . mysqli_error($conn));
    }
    mysqli_stmt_close($stmt);
  } else {
    die("Error preparing statement: " . mysqli_error($conn));
  }
} else {
  // If no valid ID is provided, bounce the user back to the courses overview
  header("Location: view_courses.php");
  exit();
}
?>
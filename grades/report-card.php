<?php
require_once '../config/database.php';
require_once '../includes/functions.php';
check_auth();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
  die("Target student reference record missing.");
}

$gradesStmt = $pdo->prepare("
    SELECT c.course_code, c.course_name, g.grade 
    FROM grades g 
    JOIN courses c ON g.course_id = c.id 
    WHERE g.student_id = ?
");
$gradesStmt->execute([$id]);
$grades = $gradesStmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Official Report Card -
    <?php echo sanitize($student['reg_number']); ?>
  </title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    @media print {
      .no-print {
        display: none;
      }

      body {
        padding: 20px;
      }
    }
  </style>
</head>

<body class="bg-white py-5">
  <div class="container" style="max-width: 800px; border: 2px solid #333; padding: 30px; border-radius: 8px;">
    <div class="text-center mb-4">
      <h2>MOUNT KENYA UNIVERSITY</h2>
      <h5>OFFICIAL TRANSCRIPT ACADEMIC REPORT CARD</h5>
      <hr class="border-secondary border-2">
    </div>

    <div class="row mb-4">
      <div class="col-6">
        <p class="mb-1"><strong>Student Name:</strong>
          <?php echo sanitize($student['first_name'] . ' ' . $student['last_name']); ?>
        </p>
        <p class="mb-0"><strong>Registration Number:</strong>
          <?php echo sanitize($student['reg_number']); ?>
        </p>
      </div>
      <div class="col-6 text-end">
        <p class="mb-1"><strong>Date Generated:</strong>
          <?php echo date('Y-m-d'); ?>
        </p>
        <p class="mb-0"><strong>Status Code:</strong> Active Record</p>
      </div>
    </div>

    <table class="table table-bordered">
      <thead class="table-dark">
        <tr>
          <th>Course Code</th>
          <th>Course Name Title</th>
          <th class="text-center">Score Grade Marks</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $totalMarks = 0;
        foreach ($grades as $g):
          $totalMarks += $g['grade'];
          ?>
          <tr>
            <td>
              <?php echo sanitize($g['course_code']); ?>
            </td>
            <td>
              <?php echo sanitize($g['course_name']); ?>
            </td>
            <td class="text-center fw-bold">
              <?php echo number_format($g['grade'], 1); ?>%
            </td>
          </tr>
        <?php endforeach; ?>
        <tr class="table-secondary">
          <td colspan="2" class="text-end fw-bold">Computed Average Term Assessment Score:</td>
          <td class="text-center fw-bold text-primary">
            <?php echo count($grades) > 0 ? number_format($totalMarks / count($grades), 2) . '%' : '0.0%'; ?>
          </td>
        </tr>
      </tbody>
    </table>

    <div class="mt-5 d-flex justify-content-between align-items-center no-print">
      <button onclick="window.print();" class="btn btn-dark"><i class="fa-solid fa-print"></i> Send to Print
        Device</button>
      <a href="../students/profile.php?id=<?php echo $id; ?>" class="btn btn-secondary">Return to Profile Interface</a>
    </div>
  </div>
</body>

</html>
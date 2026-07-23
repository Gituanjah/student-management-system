<?php
require_once '../config/database.php';
require_once '../includes/functions.php';
check_auth();

$filename = "student_registry_" . date('Ymd_His') . ".csv";

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=' . $filename);

$output = fopen('php://output', 'w');

// Append header schema properties elements
fputcsv($output, ['ID Identity', 'Registration Number', 'First Name', 'Last Name', 'Email Address', 'Phone Line', 'Gender Code']);

$stmt = $pdo->query("SELECT id, reg_number, first_name, last_name, email, phone, gender FROM students ORDER BY id ASC");

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
  fputcsv($output, $row);
}

fclose($output);
exit;
?>
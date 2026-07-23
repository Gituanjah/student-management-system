<?php
header('Content-Type: application/json');
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isset($_SESSION['user_id'])) {
  echo json_encode(['error' => 'Unauthorized Access']);
  exit;
}

// Group performance mapping values calculation metrics
$stmt = $pdo->query("
    SELECT 
        CASE 
            WHEN g.grade >= 70 THEN 'A (70+)'
            WHEN g.grade >= 60 THEN 'B (60-69)'
            WHEN g.grade >= 50 THEN 'C (50-59)'
            WHEN g.grade >= 40 THEN 'D (40-49)'
            ELSE 'F (Fail)'
        END as tier, COUNT(*) as volume
    FROM grades g GROUP BY tier
");
$distribution = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

// Set structure fallback variables defaults if calculations return empty arrays
$labels = ['A (70+)', 'B (60-69)', 'C (50-59)', 'D (40-49)', 'F (Fail)'];
$data = [];
foreach ($labels as $label) {
  $data[] = isset($distribution[$label]) ? (int) $distribution[$label] : 0;
}

echo json_encode([
  'labels' => $labels,
  'datasets' => [
    [
      'label' => 'Student Distribution by Grade Performance',
      'data' => $data,
      'backgroundColor' => ['#198754', '#0d6efd', '#ffc107', '#fd7e14', '#dc3545']
    ]
  ]
]);
exit;
?>
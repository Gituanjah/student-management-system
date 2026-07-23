<?php
require_once '../config/database.php';
require_once '../includes/functions.php';
check_auth();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id > 0) {
  $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
  $stmt->execute([$id]);
  set_flash_message('success', 'Student profile record removed from index directory.');
}

header("Location: index.php");
exit;
?>
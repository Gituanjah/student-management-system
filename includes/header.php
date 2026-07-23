<?php
require_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Management System</title>
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- FontAwesome for Icons -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <!-- Custom Application CSS files -->
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/dark-mode.css" id="dark-mode-stylesheet" disabled>
</head>

<body class="bg-light">
  <script>
    // Prevent white flashing screen when dark mode is enabled on load
    if (localStorage.getItem('theme') === 'dark') {
      document.getElementById('dark-mode-stylesheet').removeAttribute('disabled');
      document.body.classList.remove('bg-light');
      document.body.classList.add('bg-dark', 'text-white');
    }
  </script>
  <div class="wrapper d-flex">
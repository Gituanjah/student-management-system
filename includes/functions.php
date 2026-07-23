<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

// Check if user is logged in
function check_auth()
{
  if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
  }
}

// Redirect if already logged in
function redirect_if_logged_in()
{
  if (isset($_SESSION['user_id'])) {
    header("Location: ../dashboard/index.php");
    exit;
  }
}

// Clean user input data
function sanitize($data)
{
  return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

// Set a UI flash notification message
function set_flash_message($type, $message)
{
  $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

// Display and clear flash message
function display_flash_message()
{
  if (isset($_SESSION['flash'])) {
    $type = $_SESSION['flash']['type'];
    $msg = $_SESSION['flash']['message'];
    unset($_SESSION['flash']);
    echo "<div class='alert alert-{$type}' id='flash-alert'>{$msg}</div>";
  }
}
?>
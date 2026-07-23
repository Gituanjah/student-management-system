<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom px-4 py-2 shadow-sm justify-content-between">
  <span class="navbar-brand h1 mb-0 font-weight-bold">System Panel</span>
  <div class="d-flex align-items-center gap-3">
    <button class="btn btn-outline-secondary btn-sm" id="theme-toggle">
      <i class="fa-solid fa-moon"></i> Toggle Theme
    </button>
    <span class="text-muted"><i class="fa-solid fa-user me-1"></i>
      <?php echo isset($_SESSION['username']) ? $_SESSION['username'] : 'Admin'; ?></span>
    <a href="../auth/logout.php" class="btn btn-danger btn-sm"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
  </div>
</nav>
<div class="container-fluid p-4 flex-grow-1 overflow-auto">
  <?php display_flash_message(); ?>
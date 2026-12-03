<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$current_page = basename($_SERVER['PHP_SELF']);
$is_logged_in = !empty($_SESSION['admin_logged_in']);
$main_links = [
    'index.php' => 'Home',
    'jobs.php' => 'Jobs',
    'apply.php' => 'Apply',
    'about.php' => 'About',
];
?>
<nav class="site-nav" aria-label="Main navigation">
  <div class="nav-links">
    <?php foreach ($main_links as $href => $label): ?>
      <a class="nav-link<?= $current_page === $href ? ' active' : '' ?>"
         href="<?= htmlspecialchars($href, ENT_QUOTES, 'UTF-8') ?>"
         <?= $current_page === $href ? 'aria-current="page"' : '' ?>>
        <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
      </a>
    <?php endforeach; ?>
  </div>

  <div class="nav-auth">
    <?php if ($is_logged_in): ?>
      <a class="account-link" href="manage.php">Dashboard</a>
      <a class="login-button" href="logout.php">Log out</a>
    <?php else: ?>
      <a class="login-button" href="login.php">Log in</a>
    <?php endif; ?>
  </div>
</nav>

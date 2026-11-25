<?php
require_once dirname(__DIR__) . '/config.php';

$me        = current_user();
$base      = $base ?? '';
$pageTitle = $pageTitle ?? 'Home';
$flashMsg  = flash();
$current   = basename($_SERVER['PHP_SELF'] ?? 'index.php');
$inAdmin   = strpos($_SERVER['PHP_SELF'] ?? '', '/admin/') !== false;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?> &bull; <?= e(ORG_NAME) ?></title>
  <link rel="stylesheet" href="<?= e($base) ?>assets/style.css">
</head>
<body>
<header class="site-header">
  <nav class="site-nav" aria-label="Primary navigation">
    <a class="brand" href="<?= e($base) ?>index.php">
      <span class="brand-mark">&#10024;</span>
      <span>Django Girls <strong>SL</strong></span>
    </a>

    <div class="nav-links">
      <a class="<?= !$inAdmin && $current === 'index.php' ? 'active' : '' ?>" href="<?= e($base) ?>index.php">Home</a>
      <a href="<?= e($base) ?>portfolio.html">About</a>
      <?php if ($me): ?>
        <a class="<?= !$inAdmin && $current === 'dashboard.php' ? 'active' : '' ?>" href="<?= e($base) ?>dashboard.php">Dashboard</a>
        <a class="<?= !$inAdmin && $current === 'events.php' ? 'active' : '' ?>" href="<?= e($base) ?>events.php">Events</a>
        <a class="<?= !$inAdmin && $current === 'resources.php' ? 'active' : '' ?>" href="<?= e($base) ?>resources.php">Resources</a>
        <a class="<?= !$inAdmin && in_array($current, ['community.php', 'topic.php'], true) ? 'active' : '' ?>" href="<?= e($base) ?>community.php">Forum</a>
        <a class="<?= !$inAdmin && $current === 'mentors.php' ? 'active' : '' ?>" href="<?= e($base) ?>mentors.php">Mentors</a>
        <a class="<?= !$inAdmin && in_array($current, ['members.php', 'member.php'], true) ? 'active' : '' ?>" href="<?= e($base) ?>members.php">Members</a>
        <a class="<?= !$inAdmin && $current === 'notifications.php' ? 'active' : '' ?>" href="<?= e($base) ?>notifications.php">Alerts</a>
        <?php if ($me['role'] === 'admin'): ?>
          <a class="<?= $inAdmin ? 'active' : '' ?>" href="<?= e($base) ?>admin/index.php">Admin</a>
        <?php endif; ?>
        <a class="<?= !$inAdmin && $current === 'profile.php' ? 'active' : '' ?>" href="<?= e($base) ?>profile.php">Profile</a>
        <a class="nav-cta nav-cta-ghost" href="<?= e($base) ?>logout.php">Log out</a>
      <?php else: ?>
        <a class="<?= !$inAdmin && $current === 'contact.php' ? 'active' : '' ?>" href="<?= e($base) ?>contact.php">Contact</a>
        <a class="<?= !$inAdmin && $current === 'login.php' ? 'active' : '' ?>" href="<?= e($base) ?>login.php">Log in</a>
        <a class="nav-cta" href="<?= e($base) ?>signup.php">Sign up</a>
      <?php endif; ?>
    </div>
  </nav>
</header>

<main class="container">
<?php if ($flashMsg): ?>
  <div class="notice" role="status"><?= e($flashMsg) ?></div>
<?php endif; ?>

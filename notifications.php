<?php
require_once __DIR__ . '/config.php';
$me = require_login();
$uid = (int)$me['id'];

$upcoming = db()->prepare("SELECT title, event_date, location FROM events WHERE event_date >= ? ORDER BY event_date LIMIT 2");
$upcoming->execute([now()]);
$nextEvents = $upcoming->fetchAll();

$pendingStmt = db()->prepare("SELECT COUNT(*) FROM mentorships WHERE mentor_id = ? AND status = 'pending'");
$pendingStmt->execute([$uid]);
$pendingMentors = (int)$pendingStmt->fetchColumn();

$pageTitle = 'Notifications';
require __DIR__ . '/includes/header.php';
?>
<div class="notifications-page">
  <div class="section-head-row">
    <div>
      <span class="eyebrow">&#128276; Alerts &amp; Updates</span>
      <h1>Notifications Center</h1>
      <p class="lead">Stay updated on your workshop registrations, mentorship replies, and forum discussions.</p>
    </div>
    <a class="btn btn-ghost btn-small" href="dashboard.php">&larr; Back to Dashboard</a>
  </div>

  <div class="notifications-list">
    <div class="card notification-item">
      <div style="display:flex; justify-content:space-between; gap:12px;">
        <strong>&#127881; Welcome to Django Girls Sierra Leone!</strong>
        <span class="text-muted text-sm">Active</span>
      </div>
      <p style="margin:6px 0 0;">Your community member account is active. Explore <a href="resources.php">learning resources</a> and register for upcoming <a href="events.php">workshops</a>.</p>
    </div>

    <?php if ($pendingMentors > 0): ?>
      <div class="card notification-item notification-pink">
        <div style="display:flex; justify-content:space-between; gap:12px;">
          <strong>&#129309; <?= $pendingMentors ?> Pending Mentorship Request<?= $pendingMentors === 1 ? '' : 's' ?></strong>
          <span class="text-muted text-sm">Action needed</span>
        </div>
        <p style="margin:6px 0 0;">Members are waiting for your response on the <a href="mentors.php">Mentorship Hub</a>.</p>
      </div>
    <?php endif; ?>

    <?php foreach ($nextEvents as $ev): ?>
      <div class="card notification-item notification-pink">
        <div style="display:flex; justify-content:space-between; gap:12px;">
          <strong>&#128197; Upcoming: <?= e($ev['title']) ?></strong>
          <span class="text-muted text-sm"><?= e(fmt($ev['event_date'])) ?></span>
        </div>
        <p style="margin:6px 0 0;">Registration is open at <?= e($ev['location']) ?>. <a href="events.php">Reserve your seat &rarr;</a></p>
      </div>
    <?php endforeach; ?>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

<?php
require_once __DIR__ . '/../config.php';
$me = require_admin();
$base = '../';

$pageTitle = 'Announcements';
require __DIR__ . '/../includes/header.php';
?>
<div class="admin-announcements">
  <div class="section-head-row">
    <div>
      <span class="eyebrow">&#128227; Broadcast System</span>
      <h1>Platform Announcements</h1>
      <p class="lead">Author and broadcast global announcements to all community members and mentors.</p>
    </div>
    <a class="btn btn-ghost btn-small" href="index.php">&larr; Admin Home</a>
  </div>

  <section class="card">
    <h2>Active Community Broadcasts</h2>
    <ul class="list">
      <li>
        <div>
          <strong>Welcome to Django Girls Sierra Leone Community Platform</strong>
          <div class="small">Local SQLite database is active and seeded with starter workshops, tutorials, and mentors.</div>
        </div>
        <span class="tag tag-ok">Active</span>
      </li>
    </ul>
  </section>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>

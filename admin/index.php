<?php
require_once __DIR__ . '/../config.php';
$me = require_admin();
$base = '../';

$pdo = db();
$stats = [
    'members'       => (int)$pdo->query('SELECT COUNT(*) FROM users WHERE active = 1')->fetchColumn(),
    'mentors'       => (int)$pdo->query('SELECT COUNT(*) FROM users WHERE is_mentor = 1 AND active = 1')->fetchColumn(),
    'events'        => (int)$pdo->query('SELECT COUNT(*) FROM events')->fetchColumn(),
    'registrations' => (int)$pdo->query("SELECT COUNT(*) FROM event_registrations WHERE status != 'cancelled'")->fetchColumn(),
    'resources'     => (int)$pdo->query('SELECT COUNT(*) FROM resources')->fetchColumn(),
    'topics'        => (int)$pdo->query('SELECT COUNT(*) FROM topics')->fetchColumn(),
];

$recentMembers = $pdo->query('SELECT id, full_name, email, role, experience_level, is_mentor, created_at FROM users ORDER BY id DESC LIMIT 8')->fetchAll();

$pageTitle = 'Admin Dashboard';
require __DIR__ . '/../includes/header.php';
?>
<div class="section-head-row">
  <div>
    <span class="eyebrow">&#128272; Administrator Console</span>
    <h1 style="margin:4px 0">Platform Overview</h1>
    <p class="lead" style="margin-bottom:0">Manage members, workshops, announcements, and platform analytics.</p>
  </div>
  <div class="actions" style="margin:0">
    <a class="btn btn-small" href="announcements.php">Announcements</a>
    <a class="btn btn-small btn-ghost" href="reports.php">Reports</a>
    <a class="btn btn-small btn-ghost" href="settings.php">Settings</a>
  </div>
</div>

<div class="stats">
  <div class="stat"><strong><?= $stats['members'] ?></strong><span>Active Members</span></div>
  <div class="stat"><strong><?= $stats['mentors'] ?></strong><span>Active Mentors</span></div>
  <div class="stat"><strong><?= $stats['events'] ?></strong><span>Workshops &amp; Events</span></div>
  <div class="stat"><strong><?= $stats['registrations'] ?></strong><span>Event Registrations</span></div>
  <div class="stat"><strong><?= $stats['resources'] ?></strong><span>Learning Resources</span></div>
  <div class="stat"><strong><?= $stats['topics'] ?></strong><span>Forum Topics</span></div>
</div>

<section class="card">
  <div class="card-head">
    <h2>Recent Members</h2>
    <a class="small" href="../members.php">Full Directory &rarr;</a>
  </div>
  <div class="scroll">
    <table class="table">
      <thead>
        <tr>
          <th>Name</th>
          <th>Email</th>
          <th>Role</th>
          <th>Level</th>
          <th>Joined</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($recentMembers as $u): ?>
          <tr>
            <td><a href="../member.php?id=<?= (int)$u['id'] ?>"><strong><?= e($u['full_name']) ?></strong></a></td>
            <td><?= e($u['email']) ?></td>
            <td><span class="tag <?= $u['role'] === 'admin' ? 'tag-pink' : '' ?>"><?= e(ucfirst($u['role'])) ?></span></td>
            <td><?= e(ucfirst($u['experience_level'])) ?></td>
            <td><?= e(fmt($u['created_at'], 'j M Y')) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>

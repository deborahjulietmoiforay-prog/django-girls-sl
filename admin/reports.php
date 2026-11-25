<?php
require_once __DIR__ . '/../config.php';
$me = require_admin();
$base = '../';

$pdo = db();
$eventStats = $pdo->query("SELECT e.title, e.type, e.capacity,
        (SELECT COUNT(*) FROM event_registrations r WHERE r.event_id = e.id AND r.status != 'cancelled') AS registered
    FROM events e ORDER BY e.event_date DESC")->fetchAll();

$pageTitle = 'Reports & Analytics';
require __DIR__ . '/../includes/header.php';
?>
<div class="admin-reports">
  <div class="section-head-row">
    <div>
      <span class="eyebrow">&#128202; Platform Metrics</span>
      <h1>Reports &amp; Analytics</h1>
      <p class="lead">Monitor member registration growth, workshop attendance rates, and tutorial completions.</p>
    </div>
    <a class="btn btn-ghost btn-small" href="index.php">&larr; Admin Home</a>
  </div>

  <section class="card">
    <h2>Workshop Capacity &amp; Registration Summary</h2>
    <div class="scroll">
      <table class="table">
        <thead>
          <tr>
            <th>Event</th>
            <th>Type</th>
            <th>Registered</th>
            <th>Capacity</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($eventStats as $ev): ?>
            <tr>
              <td><strong><?= e($ev['title']) ?></strong></td>
              <td><span class="tag"><?= e($ev['type']) ?></span></td>
              <td><?= (int)$ev['registered'] ?></td>
              <td><?= (int)$ev['capacity'] ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>

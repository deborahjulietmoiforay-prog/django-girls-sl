<?php
require_once __DIR__ . '/../config.php';
$me = require_admin();
$base = '../';

$pageTitle = 'Platform Settings';
require __DIR__ . '/../includes/header.php';
?>
<div class="admin-settings">
  <div class="section-head-row">
    <div>
      <span class="eyebrow">&#9881; System Administration</span>
      <h1>Platform Settings</h1>
      <p class="lead">Review local XAMPP SQLite runtime status and Supabase configuration.</p>
    </div>
    <a class="btn btn-ghost btn-small" href="index.php">&larr; Admin Home</a>
  </div>

  <section class="card">
    <h2>Environment &amp; Database Status</h2>
    <dl class="meta-dl">
      <dt>Local Database</dt>
      <dd>SQLite PDO (<code>data/djangogirls.sqlite</code>) &mdash; Active</dd>
      <dt>PHP Version</dt>
      <dd><?= e(PHP_VERSION) ?></dd>
      <dt>Supabase URL</dt>
      <dd><?= SUPABASE_URL ? e(SUPABASE_URL) : 'Not configured' ?></dd>
      <dt>Supabase Anon Key</dt>
      <dd><?= SUPABASE_ANON_KEY ? 'Configured in .env' : 'Not configured' ?></dd>
    </dl>
  </section>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>

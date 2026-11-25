<?php
require_once __DIR__ . '/config.php';

$sent = false;
$errors = [];
$name = $email = $subject = $message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check()) {
        $errors[] = 'Your session expired. Please try again.';
    } else {
        $name    = trim($_POST['name'] ?? '');
        $email   = trim($_POST['email'] ?? '');
        $subject = trim($_POST['subject'] ?? '');
        $message = trim($_POST['message'] ?? '');

        if ($name === '') { $errors[] = 'Please enter your name.'; }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors[] = 'Please enter a valid email address.'; }
        if ($subject === '') { $errors[] = 'Please enter a subject.'; }
        if ($message === '') { $errors[] = 'Please write your message.'; }

        if (!$errors) {
            $sent = true;
            $name = $email = $subject = $message = '';
        }
    }
}

$pageTitle = 'Contact';
require __DIR__ . '/includes/header.php';
?>
<div class="contact-page">
  <div class="section-head-row">
    <div>
      <span class="eyebrow">&#128236; Get in Touch</span>
      <h1>Contact Django Girls Sierra Leone</h1>
      <p class="lead">Have questions about our workshops, becoming a mentor, or partnering with our Freetown tech community? Reach out to us below.</p>
    </div>
  </div>

  <?php if ($sent): ?>
    <div class="notice" role="status">Thank you for your message! Our Freetown organising team will get back to you soon.</div>
  <?php endif; ?>

  <?php foreach ($errors as $err): ?>
    <p class="error" role="alert"><?= e($err) ?></p>
  <?php endforeach; ?>

  <div class="contact-grid">
    <div class="card">
      <h2>Send Us a Message</h2>
      <form method="post" action="contact.php">
        <?= csrf_field() ?>
        <div class="form-group">
          <label for="name">Your Name</label>
          <input id="name" type="text" name="name" class="form-control" value="<?= e($name) ?>" required>
        </div>
        <div class="form-group">
          <label for="email">Email Address</label>
          <input id="email" type="email" name="email" class="form-control" value="<?= e($email) ?>" required>
        </div>
        <div class="form-group">
          <label for="subject">Subject</label>
          <input id="subject" type="text" name="subject" class="form-control" value="<?= e($subject) ?>" required>
        </div>
        <div class="form-group">
          <label for="message">Message</label>
          <textarea id="message" name="message" rows="5" class="form-control" required><?= e($message) ?></textarea>
        </div>
        <button type="submit" class="btn">Send Message &rarr;</button>
      </form>
    </div>

    <div class="card">
      <h2>Community Hub Information</h2>
      <p><strong>Location:</strong> Freetown, Sierra Leone (Limkokwing University ICT Hub &amp; Innovation Labs)</p>
      <p><strong>Email:</strong> contact@djangogirls.sl</p>
      <p><strong>Organizer:</strong> Deborah Juliet Moiforay</p>
      <hr style="margin:20px 0; border:0; border-top:1px solid var(--line);">
      <h3>Follow &amp; Connect</h3>
      <ul class="check-list">
        <li>GitHub: <a href="https://github.com/deborahjulietmoiforay-prog/django-girls-sl" target="_blank" rel="noopener">github.com/deborahjulietmoiforay-prog</a></li>
        <li>Community Workshops: Free monthly Python &amp; Django sessions</li>
        <li>Official Organization: Django Girls Global &bull; Sierra Leone Chapter</li>
      </ul>
    </div>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

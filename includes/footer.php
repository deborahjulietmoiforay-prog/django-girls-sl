<?php $base = $base ?? ''; ?>
</main>
<footer class="site-footer">
  <div class="footer-inner">
    <p class="footer-brand">&copy; <?= date('Y') ?> <?= e(ORG_NAME) ?> &bull; Empowering Women in Tech &bull; Freetown</p>
    <p class="footer-meta">
      <?= e(STUDENT_FIRST . ' ' . STUDENT_LAST) ?> &bull; <?= e(PROGRAM) ?> &bull; <?= e(SEMESTER) ?>
      &bull; <a href="<?= e($base) ?>contact.php">Contact</a>
      &bull; <a href="<?= e($base) ?>portfolio.html">Project Portfolio</a>
    </p>
  </div>
</footer>
</body>
</html>

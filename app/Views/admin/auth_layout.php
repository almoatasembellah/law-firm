<?php /** @var string $title @var string $content */ ?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title><?= e($title) ?> · Al Mahfouz Admin</title>
  <link rel="icon" href="../assets/img/almahfouz.jpg">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/admin.css" rel="stylesheet">
</head>
<body class="auth">
  <div class="auth-art" aria-hidden="true">
    <img src="../assets/img/cover2.jpeg" alt="">
    <div class="auth-art-inner">
      <img src="../assets/img/logo-mark-light.png" alt="" class="auth-mark">
      <p>Al Mahfouz Law Firm<br><span>Website administration</span></p>
    </div>
  </div>
  <main class="auth-panel">
    <div class="auth-card">
      <?php foreach (Auth::takeFlash() as $f): ?>
        <div class="flash is-<?= e($f['type']) ?>"><i class="bi bi-check-circle"></i><span><?= e($f['message']) ?></span></div>
      <?php endforeach; ?>
      <?= $content ?>
    </div>
  </main>
</body>
</html>

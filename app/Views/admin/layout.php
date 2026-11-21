<?php
/** @var string $title @var string $content @var string $active */
$user = Auth::user();
$counts = ContactRequest::counts();
// [label, icon, permission needed]
$nav = array_filter([
    'dashboard' => ['Dashboard', 'bi-grid-1x2', null],
    'requests'  => ['Requests', 'bi-inbox', 'requests.view'],
    'clients'   => ['Client logos', 'bi-images', 'clients.manage'],
    'stats'     => ['Numbers', 'bi-bar-chart-line', 'stats.manage'],
    'users'     => ['Users & permissions', 'bi-people', 'users.manage'],
    'settings'  => ['Account', 'bi-person-gear', null],
], fn($item) => $item[2] === null || Auth::can($item[2]));
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <meta name="csrf-token" content="<?= e(Auth::csrfToken()) ?>">
  <title><?= e($title) ?> · Al Mahfouz Admin</title>
  <link rel="icon" href="../assets/img/almahfouz.jpg">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/admin.css" rel="stylesheet">
</head>
<body class="admin">

<aside class="sidebar" id="sidebar">
  <a href="<?= url('dashboard') ?>" class="side-brand">
    <img src="../assets/img/logo-mark-light.png" alt="">
    <span><strong>Al Mahfouz</strong><small>Admin</small></span>
  </a>

  <nav class="side-nav">
    <?php foreach ($nav as $key => [$label, $icon]): ?>
      <a href="<?= url($key) ?>" class="<?= $active === $key ? 'active' : '' ?>">
        <i class="bi <?= $icon ?>"></i><span><?= $label ?></span>
        <?php if ($key === 'requests' && $counts['pending'] > 0): ?>
          <b class="side-count" title="Pending requests"><?= $counts['pending'] ?></b>
        <?php endif; ?>
      </a>
    <?php endforeach; ?>
  </nav>

  <div class="side-foot">
    <a href="../" target="_blank" rel="noopener" class="side-link"><i class="bi bi-box-arrow-up-right"></i> View website</a>
    <div class="side-user">
      <span class="avatar"><?= e(mb_strtoupper(mb_substr($user['name'], 0, 1))) ?></span>
      <span class="who"><strong><?= e($user['name']) ?></strong><small><?= e(Admin::ROLES[$user['role']] ?? '') ?> · <?= e($user['email']) ?></small></span>
      <form method="post" action="<?= url('logout') ?>">
        <?= Auth::csrfField() ?>
        <button type="submit" class="icon-only" title="Sign out" aria-label="Sign out"><i class="bi bi-box-arrow-right"></i></button>
      </form>
    </div>
  </div>
</aside>
<div class="sidebar-backdrop" data-close-sidebar></div>

<div class="main">
  <header class="topbar">
    <button class="icon-only menu-btn" type="button" aria-label="Open menu" data-open-sidebar><i class="bi bi-list"></i></button>
    <h1><?= e($title) ?></h1>
  </header>

  <div class="flash-stack">
    <?php foreach (Auth::takeFlash() as $f): ?>
      <div class="flash is-<?= e($f['type']) ?>" role="status">
        <i class="bi <?= $f['type'] === 'success' ? 'bi-check-circle' : 'bi-exclamation-circle' ?>"></i>
        <span><?= e($f['message']) ?></span>
        <button type="button" class="icon-only" aria-label="Dismiss" data-dismiss-flash><i class="bi bi-x"></i></button>
      </div>
    <?php endforeach; ?>
  </div>

  <main class="content">
    <?= $content ?>
  </main>
</div>

<script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/admin.js"></script>
</body>
</html>

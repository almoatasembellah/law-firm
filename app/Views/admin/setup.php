<?php /** @var array $old @var array $errors */
$err = fn($k) => isset($errors[$k]) ? '<div class="invalid-feedback d-block">' . e($errors[$k]) . '</div>' : '';
$cls = fn($k) => isset($errors[$k]) ? ' is-invalid' : '';
?>
<span class="eyebrow">First-time setup</span>
<h1>Create the admin account</h1>
<p class="lead-muted">This page only appears once. After this, sign in with the email and password you choose here.</p>

<form method="post" action="<?= url('setup') ?>" class="stack" novalidate>
  <?= Auth::csrfField() ?>
  <div>
    <label class="form-label" for="name">Your name</label>
    <input class="form-control form-control-lg<?= $cls('name') ?>" id="name" name="name" value="<?= e($old['name'] ?? '') ?>" required autofocus>
    <?= $err('name') ?>
  </div>
  <div>
    <label class="form-label" for="email">Email</label>
    <input class="form-control form-control-lg<?= $cls('email') ?>" type="email" id="email" name="email" value="<?= e($old['email'] ?? '') ?>" autocomplete="username" required>
    <?= $err('email') ?>
  </div>
  <div>
    <label class="form-label" for="password">Password <small class="text-muted">(at least 10 characters)</small></label>
    <input class="form-control form-control-lg<?= $cls('password') ?>" type="password" id="password" name="password" autocomplete="new-password" minlength="10" required>
    <?= $err('password') ?>
  </div>
  <div>
    <label class="form-label" for="password_confirm">Confirm password</label>
    <input class="form-control form-control-lg<?= $cls('password_confirm') ?>" type="password" id="password_confirm" name="password_confirm" autocomplete="new-password" required>
    <?= $err('password_confirm') ?>
  </div>
  <button type="submit" class="btn btn-gold btn-lg w-100">Create account <i class="bi bi-arrow-right"></i></button>
</form>

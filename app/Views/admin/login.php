<?php /** @var string $email @var ?string $error */ ?>
<h1>Welcome back</h1>
<p class="lead-muted">Sign in to manage the website.</p>

<?php if ($error): ?>
  <div class="flash is-error" role="alert"><i class="bi bi-exclamation-circle"></i><span><?= e($error) ?></span></div>
<?php endif; ?>

<form method="post" action="<?= url('login') ?>" class="stack">
  <?= Auth::csrfField() ?>
  <div>
    <label class="form-label" for="email">Email</label>
    <input class="form-control form-control-lg" type="email" id="email" name="email" value="<?= e($email) ?>" autocomplete="username" required autofocus>
  </div>
  <div>
    <label class="form-label" for="password">Password</label>
    <input class="form-control form-control-lg" type="password" id="password" name="password" autocomplete="current-password" required>
  </div>
  <button type="submit" class="btn btn-gold btn-lg w-100">Sign in <i class="bi bi-arrow-right"></i></button>
</form>

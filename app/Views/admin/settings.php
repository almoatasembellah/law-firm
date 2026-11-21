<?php /** @var array $admin */ ?>
<div class="grid-2">
  <form method="post" action="<?= url('settings/profile') ?>" class="card-lux stack reveal">
    <?= Auth::csrfField() ?>
    <h3>Profile</h3>
    <p class="text-muted mb-0">Your name appears as the signature on replies sent to clients.</p>
    <div>
      <label class="form-label" for="name">Name</label>
      <input class="form-control form-control-lg" id="name" name="name" value="<?= e($admin['name']) ?>" maxlength="100" required>
    </div>
    <div>
      <label class="form-label" for="email">Sign-in email</label>
      <input class="form-control form-control-lg" type="email" id="email" name="email" value="<?= e($admin['email']) ?>" required>
    </div>
    <div><button class="btn btn-gold"><i class="bi bi-check2"></i> Save profile</button></div>
  </form>

  <form method="post" action="<?= url('settings/password') ?>" class="card-lux stack reveal">
    <?= Auth::csrfField() ?>
    <h3>Change password</h3>
    <div>
      <label class="form-label" for="current">Current password</label>
      <input class="form-control form-control-lg" type="password" id="current" name="current" autocomplete="current-password" required>
    </div>
    <div>
      <label class="form-label" for="password">New password <small class="text-muted">(at least 10 characters)</small></label>
      <input class="form-control form-control-lg" type="password" id="password" name="password" autocomplete="new-password" minlength="10" required>
    </div>
    <div>
      <label class="form-label" for="password_confirm">Confirm new password</label>
      <input class="form-control form-control-lg" type="password" id="password_confirm" name="password_confirm" autocomplete="new-password" required>
    </div>
    <div><button class="btn btn-navy"><i class="bi bi-shield-lock"></i> Update password</button></div>
  </form>
</div>

<section class="card-lux reveal mt-4">
  <h3>Email settings</h3>
  <p class="text-muted">New requests are emailed to <strong><?= e(config('mail_to')) ?></strong>, and replies are sent from <strong><?= e(config('mail_from')) ?></strong>. To change these, edit <code>app/config.php</code> on the server.</p>
</section>

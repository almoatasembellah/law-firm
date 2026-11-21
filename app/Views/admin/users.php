<?php /** @var array $users @var int $me */
$permissionFields = function (string $prefix): string {
    ob_start(); ?>
    <fieldset class="role-pick">
      <legend class="form-label">Role</legend>
      <label class="role-card">
        <input type="radio" name="role" value="admin" checked>
        <span><b><i class="bi bi-person-check"></i> Admin</b><small>Only the permissions you tick below.</small></span>
      </label>
      <label class="role-card">
        <input type="radio" name="role" value="super_admin">
        <span><b><i class="bi bi-shield-lock"></i> Super admin</b><small>Full access, including managing users.</small></span>
      </label>
    </fieldset>
    <fieldset class="perm-pick" data-perm-pick>
      <legend class="form-label">Permissions</legend>
      <?php foreach (Admin::PERMISSIONS as $key => [$label, $hint]): ?>
        <label class="perm-row">
          <input class="form-check-input" type="checkbox" name="permissions[]" value="<?= e($key) ?>" id="<?= e($prefix . str_replace('.', '_', $key)) ?>">
          <span><b><?= e($label) ?></b><small><?= e($hint) ?></small></span>
        </label>
      <?php endforeach; ?>
      <p class="perm-super-note"><i class="bi bi-shield-check"></i> Super admins have every permission.</p>
    </fieldset>
    <?php return (string)ob_get_clean();
};
?>
<section class="page-intro reveal">
  <p><strong>Super admins</strong> can do everything, including adding people here. <strong>Admins</strong> only see the parts of the dashboard you allow. People sign in at <code>/admin</code> with the email and password you give them.</p>
  <button type="button" class="btn btn-gold" data-bs-toggle="modal" data-bs-target="#addUser"><i class="bi bi-person-plus"></i> Add a person</button>
</section>

<ul class="user-grid">
  <?php foreach ($users as $u):
    $isSuper = Admin::isSuper($u);
    $perms = Admin::permissionsOf($u);
    $isMe = (int)$u['id'] === $me; ?>
    <li class="user-card reveal <?= $u['active'] ? '' : 'is-inactive' ?>">
      <div class="user-top">
        <span class="avatar lg"><?= e(mb_strtoupper(mb_substr($u['name'], 0, 1))) ?></span>
        <div class="user-id">
          <strong><?= e($u['name']) ?><?php if ($isMe): ?> <small class="you">(you)</small><?php endif; ?></strong>
          <small><?= e($u['email']) ?></small>
        </div>
      </div>
      <div class="user-badges">
        <span class="role-badge <?= $isSuper ? 'is-super' : '' ?>"><i class="bi <?= $isSuper ? 'bi-shield-lock' : 'bi-person-check' ?>"></i> <?= e(Admin::ROLES[$u['role']] ?? $u['role']) ?></span>
        <?php if (!$u['active']): ?><span class="role-badge is-off"><i class="bi bi-slash-circle"></i> Deactivated</span><?php endif; ?>
      </div>
      <div class="perm-chips">
        <?php if ($isSuper): ?>
          <span class="chip is-all">All permissions + users</span>
        <?php elseif (!$perms): ?>
          <span class="chip is-none">No permissions</span>
        <?php else: foreach ($perms as $p): ?>
          <span class="chip"><?= e(Admin::PERMISSIONS[$p][0]) ?></span>
        <?php endforeach; endif; ?>
      </div>
      <p class="user-meta"><i class="bi bi-clock-history"></i> <?= $u['last_login_at'] ? 'Last sign-in ' . e(time_ago($u['last_login_at'])) : 'Hasn’t signed in yet' ?></p>
      <div class="logo-actions">
        <button type="button" class="btn btn-outline-navy btn-sm-lux" data-bs-toggle="modal" data-bs-target="#editUser"
                data-user='<?= e(json_encode(['id' => (int)$u['id'], 'name' => $u['name'], 'email' => $u['email'], 'role' => $u['role'], 'permissions' => $perms, 'active' => (bool)$u['active'], 'me' => $isMe], JSON_UNESCAPED_UNICODE)) ?>'>
          <i class="bi bi-sliders"></i> Edit access
        </button>
        <button type="button" class="icon-btn-sm" title="Reset password" aria-label="Reset password"
                data-bs-toggle="modal" data-bs-target="#resetUser" data-id="<?= (int)$u['id'] ?>" data-name="<?= e($u['name']) ?>"><i class="bi bi-key"></i></button>
        <?php if (!$isMe): ?>
          <button type="button" class="icon-btn-sm danger" title="Remove" aria-label="Remove"
                  data-bs-toggle="modal" data-bs-target="#deleteUser" data-id="<?= (int)$u['id'] ?>" data-name="<?= e($u['name']) ?>"><i class="bi bi-trash"></i></button>
        <?php endif; ?>
      </div>
    </li>
  <?php endforeach; ?>
</ul>

<!-- Add -->
<div class="modal fade" id="addUser" tabindex="-1" aria-labelledby="addUserTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
    <form class="modal-content" method="post" action="<?= url('users/store') ?>" data-access-form>
      <?= Auth::csrfField() ?>
      <div class="modal-header">
        <h2 class="modal-title" id="addUserTitle">Add a person</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cancel"></button>
      </div>
      <div class="modal-body stack">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label" for="auName">Name</label>
            <input class="form-control form-control-lg" id="auName" name="name" maxlength="100" required>
          </div>
          <div class="col-md-6">
            <label class="form-label" for="auEmail">Sign-in email</label>
            <input class="form-control form-control-lg" type="email" id="auEmail" name="email" required>
          </div>
          <div class="col-12">
            <label class="form-label" for="auPass">Temporary password <small class="text-muted">(at least 10 characters)</small></label>
            <div class="input-group">
              <input class="form-control form-control-lg" id="auPass" name="password" minlength="10" autocomplete="new-password" required>
              <button class="btn btn-outline-navy" type="button" data-generate="#auPass"><i class="bi bi-magic"></i> Generate</button>
            </div>
            <div class="form-text">Share it with them privately. They can change it from Account after signing in.</div>
          </div>
        </div>
        <?= $permissionFields('au_') ?>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-navy" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-gold"><i class="bi bi-person-plus"></i> Add person</button>
      </div>
    </form>
  </div>
</div>

<!-- Edit -->
<div class="modal fade" id="editUser" tabindex="-1" aria-labelledby="editUserTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
    <form class="modal-content" method="post" action="<?= url('users/update') ?>" data-access-form>
      <?= Auth::csrfField() ?>
      <input type="hidden" name="id">
      <div class="modal-header">
        <h2 class="modal-title" id="editUserTitle">Edit access</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cancel"></button>
      </div>
      <div class="modal-body stack">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label" for="euName">Name</label>
            <input class="form-control form-control-lg" id="euName" name="name" maxlength="100" required>
          </div>
          <div class="col-md-6">
            <label class="form-label" for="euEmail">Sign-in email</label>
            <input class="form-control form-control-lg" type="email" id="euEmail" name="email" required>
          </div>
        </div>
        <?= $permissionFields('eu_') ?>
        <div class="form-check form-switch">
          <input class="form-check-input" type="checkbox" role="switch" id="euActive" name="active" value="1">
          <label class="form-check-label" for="euActive">Account is active (turn off to block sign-in without deleting)</label>
        </div>
        <p class="self-note" hidden><i class="bi bi-info-circle"></i> This is your own account, so you can’t remove your super admin role or deactivate it.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-navy" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-gold"><i class="bi bi-check2"></i> Save access</button>
      </div>
    </form>
  </div>
</div>

<!-- Reset password -->
<div class="modal fade" id="resetUser" tabindex="-1" aria-labelledby="resetUserTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm-lux">
    <form class="modal-content" method="post" action="<?= url('users/password') ?>">
      <?= Auth::csrfField() ?>
      <input type="hidden" name="id">
      <div class="modal-header">
        <h2 class="modal-title" id="resetUserTitle">Reset password</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cancel"></button>
      </div>
      <div class="modal-body stack">
        <p class="mb-0">Set a new password for <strong data-name></strong>.</p>
        <div class="input-group">
          <input class="form-control form-control-lg" id="ruPass" name="password" minlength="10" autocomplete="new-password" aria-label="New password" required>
          <button class="btn btn-outline-navy" type="button" data-generate="#ruPass"><i class="bi bi-magic"></i></button>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-navy" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-gold"><i class="bi bi-key"></i> Set password</button>
      </div>
    </form>
  </div>
</div>

<!-- Delete -->
<div class="modal fade" id="deleteUser" tabindex="-1" aria-labelledby="deleteUserTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm-lux">
    <form class="modal-content" method="post" action="<?= url('users/delete') ?>">
      <?= Auth::csrfField() ?>
      <input type="hidden" name="id">
      <div class="modal-header">
        <h2 class="modal-title" id="deleteUserTitle">Remove this person?</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cancel"></button>
      </div>
      <div class="modal-body">
        <p class="mb-0"><strong data-name></strong> won’t be able to sign in any more. Their past replies and notes stay in the request history. To block them temporarily instead, use Edit access and turn the account off.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-navy" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-danger"><i class="bi bi-trash"></i> Remove</button>
      </div>
    </form>
  </div>
</div>

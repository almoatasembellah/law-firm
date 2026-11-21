<?php /** @var array $clients */ ?>
<section class="page-intro reveal">
  <p>These logos scroll in the “Trusted by” strip under the hero. <strong>Drag cards to change the order</strong>; it saves automatically. Hidden logos stay here but don’t show on the site.</p>
  <button type="button" class="btn btn-gold" data-bs-toggle="modal" data-bs-target="#addModal"><i class="bi bi-plus-lg"></i> Add client logo</button>
</section>

<div class="save-hint" id="orderStatus" role="status" aria-live="polite"></div>

<?php if (!$clients): ?>
  <div class="card-lux empty"><i class="bi bi-images"></i><p>No logos yet. Add the first one.</p></div>
<?php else: ?>
  <ul class="logo-grid" id="logoGrid" data-reorder-url="<?= url('clients/reorder') ?>">
    <?php foreach ($clients as $i => $c): ?>
      <li class="logo-card reveal <?= $c['visible'] ? '' : 'is-hidden' ?>" draggable="true" data-id="<?= (int)$c['id'] ?>">
        <span class="drag-handle" title="Drag to reorder"><i class="bi bi-grip-vertical"></i></span>
        <span class="logo-pos"><?= $i + 1 ?></span>
        <div class="logo-frame"><img src="../<?= e($c['image']) ?>" alt="<?= e($c['name']) ?>" draggable="false"></div>
        <div class="logo-meta">
          <strong><?= e($c['name']) ?></strong>
          <small><?= $c['visible'] ? '<i class="bi bi-eye"></i> Shown on site' : '<i class="bi bi-eye-slash"></i> Hidden' ?></small>
        </div>
        <div class="logo-actions">
          <button type="button" class="icon-btn-sm move" data-move="-1" title="Move earlier" aria-label="Move earlier"><i class="bi bi-arrow-left"></i></button>
          <button type="button" class="icon-btn-sm move" data-move="1" title="Move later" aria-label="Move later"><i class="bi bi-arrow-right"></i></button>
          <form method="post" action="<?= url('clients/toggle') ?>">
            <?= Auth::csrfField() ?><input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
            <button class="icon-btn-sm" title="<?= $c['visible'] ? 'Hide from site' : 'Show on site' ?>" aria-label="<?= $c['visible'] ? 'Hide from site' : 'Show on site' ?>"><i class="bi <?= $c['visible'] ? 'bi-eye-slash' : 'bi-eye' ?>"></i></button>
          </form>
          <button type="button" class="icon-btn-sm" title="Edit" aria-label="Edit"
                  data-bs-toggle="modal" data-bs-target="#editModal"
                  data-id="<?= (int)$c['id'] ?>" data-name="<?= e($c['name']) ?>"
                  data-image="../<?= e($c['image']) ?>" data-visible="<?= (int)$c['visible'] ?>"><i class="bi bi-pencil"></i></button>
          <button type="button" class="icon-btn-sm danger" title="Delete" aria-label="Delete"
                  data-bs-toggle="modal" data-bs-target="#deleteModal"
                  data-id="<?= (int)$c['id'] ?>" data-name="<?= e($c['name']) ?>"><i class="bi bi-trash"></i></button>
        </div>
      </li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>

<!-- Add -->
<div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form class="modal-content" method="post" action="<?= url('clients/store') ?>" enctype="multipart/form-data">
      <?= Auth::csrfField() ?>
      <div class="modal-header">
        <h2 class="modal-title" id="addTitle">Add client logo</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cancel"></button>
      </div>
      <div class="modal-body stack">
        <label class="dropzone" data-preview>
          <input type="file" name="logo" accept="image/png,image/jpeg,image/webp,image/gif" required>
          <img alt="" hidden>
          <span class="dz-empty"><i class="bi bi-cloud-arrow-up"></i><b>Choose a logo image</b><small>PNG, JPG, WebP or GIF · up to 2 MB · white or transparent background looks best</small></span>
        </label>
        <div>
          <label class="form-label" for="addName">Client name</label>
          <input class="form-control form-control-lg" id="addName" name="name" maxlength="150" placeholder="e.g. Egyptian Handball Federation" required>
          <div class="form-text">Used as the image description for search engines and screen readers.</div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-navy" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-gold"><i class="bi bi-plus-lg"></i> Add logo</button>
      </div>
    </form>
  </div>
</div>

<!-- Edit -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form class="modal-content" method="post" action="<?= url('clients/update') ?>" enctype="multipart/form-data">
      <?= Auth::csrfField() ?>
      <input type="hidden" name="id">
      <div class="modal-header">
        <h2 class="modal-title" id="editTitle">Edit client logo</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cancel"></button>
      </div>
      <div class="modal-body stack">
        <label class="dropzone has-image" data-preview>
          <input type="file" name="logo" accept="image/png,image/jpeg,image/webp,image/gif">
          <img alt="">
          <span class="dz-hint"><i class="bi bi-arrow-repeat"></i> Click to replace the image (optional)</span>
        </label>
        <div>
          <label class="form-label" for="editName">Client name</label>
          <input class="form-control form-control-lg" id="editName" name="name" maxlength="150" required>
        </div>
        <div class="form-check form-switch">
          <input class="form-check-input" type="checkbox" role="switch" id="editVisible" name="visible" value="1">
          <label class="form-check-label" for="editVisible">Show on the website</label>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-navy" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-gold"><i class="bi bi-check2"></i> Save changes</button>
      </div>
    </form>
  </div>
</div>

<!-- Delete -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm-lux">
    <form class="modal-content" method="post" action="<?= url('clients/delete') ?>">
      <?= Auth::csrfField() ?>
      <input type="hidden" name="id">
      <div class="modal-header">
        <h2 class="modal-title" id="deleteTitle">Delete this logo?</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cancel"></button>
      </div>
      <div class="modal-body">
        <p class="mb-0"><strong data-name></strong> will be removed from the website and from this list. To keep it but stop showing it, use <i class="bi bi-eye-slash"></i> Hide instead.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-navy" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-danger"><i class="bi bi-trash"></i> Delete logo</button>
      </div>
    </form>
  </div>
</div>

<?php /** @var array $stats */ ?>
<section class="page-intro reveal">
  <p>These numbers count up in the navy band on the website. You can show up to 6. Drag rows to change the order.</p>
</section>

<form method="post" action="<?= url('stats') ?>" class="card-lux reveal" id="statsForm">
  <?= Auth::csrfField() ?>

  <div class="stats-head" aria-hidden="true">
    <span></span><span>Label</span><span>Number</span><span>After number</span><span></span>
  </div>

  <ul class="stats-rows" id="statsRows">
    <?php foreach ($stats as $s): ?>
      <li class="stat-row" draggable="true">
        <span class="drag-handle" title="Drag to reorder"><i class="bi bi-grip-vertical"></i></span>
        <input type="hidden" name="id[]" value="<?= (int)$s['id'] ?>">
        <input class="form-control form-control-lg" name="label[]" value="<?= e($s['label']) ?>" maxlength="60" aria-label="Label" required>
        <input class="form-control form-control-lg num" name="value[]" value="<?= (int)$s['value'] ?>" inputmode="numeric" pattern="[0-9,]*" aria-label="Number" required>
        <select class="form-select form-select-lg" name="suffix[]" aria-label="Shown after the number">
          <?php foreach (['' => 'Nothing', '+' => '+', '%' => '%', 'K' => 'K', 'M' => 'M'] as $v => $l): ?>
            <option value="<?= e($v) ?>" <?= $s['suffix'] === $v ? 'selected' : '' ?>><?= e($l) ?></option>
          <?php endforeach; ?>
        </select>
        <button type="button" class="icon-btn-sm danger" data-remove-row title="Remove" aria-label="Remove"><i class="bi bi-x-lg"></i></button>
      </li>
    <?php endforeach; ?>
  </ul>

  <template id="statRowTpl">
    <li class="stat-row" draggable="true">
      <span class="drag-handle" title="Drag to reorder"><i class="bi bi-grip-vertical"></i></span>
      <input type="hidden" name="id[]" value="">
      <input class="form-control form-control-lg" name="label[]" maxlength="60" placeholder="e.g. Years of practice" aria-label="Label" required>
      <input class="form-control form-control-lg num" name="value[]" inputmode="numeric" pattern="[0-9,]*" placeholder="0" aria-label="Number" required>
      <select class="form-select form-select-lg" name="suffix[]" aria-label="Shown after the number">
        <option value="">Nothing</option><option value="+">+</option><option value="%">%</option><option value="K">K</option><option value="M">M</option>
      </select>
      <button type="button" class="icon-btn-sm danger" data-remove-row title="Remove" aria-label="Remove"><i class="bi bi-x-lg"></i></button>
    </li>
  </template>

  <div class="form-actions">
    <button type="button" class="btn btn-outline-navy" id="addStat"><i class="bi bi-plus-lg"></i> Add a number</button>
    <button type="submit" class="btn btn-gold"><i class="bi bi-check2"></i> Save numbers</button>
  </div>
</form>

<section class="card-lux reveal preview-band">
  <span class="eyebrow">Live preview</span>
  <div class="preview-stats" id="statsPreview"></div>
</section>

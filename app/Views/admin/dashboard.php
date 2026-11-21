<?php /** @var array $counts @var array $latest @var array $clients @var array $stats */
$hour = (int)date('G');
$greet = $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening');
$visibleLogos = array_values(array_filter($clients, fn($c) => $c['visible']));
$canRequests = Auth::can('requests.view');
$canClients  = Auth::can('clients.manage');
$canStats    = Auth::can('stats.manage');
?>
<section class="hello reveal">
  <div>
    <span class="eyebrow"><?= e(date('l, j F Y')) ?></span>
    <h2><?= $greet ?>, <?= e(explode(' ', Auth::user()['name'])[0]) ?>.</h2>
    <p>
      <?php if (!$canRequests): ?>
        Welcome to the Al Mahfouz website dashboard.
      <?php elseif ($counts['pending'] > 0): ?>
        You have <strong><?= $counts['pending'] ?> new <?= $counts['pending'] === 1 ? 'request' : 'requests' ?></strong> waiting for a response.
      <?php else: ?>
        No new requests. Everything is up to date.
      <?php endif; ?>
    </p>
  </div>
  <?php if ($canRequests): ?>
    <a href="<?= url('requests', ['status' => 'pending']) ?>" class="btn btn-gold">Open new requests <i class="bi bi-arrow-right"></i></a>
  <?php endif; ?>
</section>

<section class="kpis">
  <?php if ($canRequests): ?>
    <a href="<?= url('requests', ['status' => 'pending']) ?>" class="kpi is-pending reveal">
      <span class="kpi-icon"><i class="bi bi-envelope-exclamation"></i></span>
      <strong><?= $counts['pending'] ?></strong><span>Pending</span>
    </a>
    <a href="<?= url('requests', ['status' => 'in_review']) ?>" class="kpi is-in_review reveal">
      <span class="kpi-icon"><i class="bi bi-hourglass-split"></i></span>
      <strong><?= $counts['in_review'] ?></strong><span>In review</span>
    </a>
    <a href="<?= url('requests', ['status' => 'handled']) ?>" class="kpi is-handled reveal">
      <span class="kpi-icon"><i class="bi bi-check2-circle"></i></span>
      <strong><?= $counts['handled'] ?></strong><span>Handled</span>
    </a>
  <?php endif; ?>
  <a href="<?= $canClients ? url('clients') : '../#clients' ?>" class="kpi reveal" <?= $canClients ? '' : 'target="_blank" rel="noopener"' ?>>
    <span class="kpi-icon"><i class="bi bi-images"></i></span>
    <strong><?= count($visibleLogos) ?></strong><span>Logos on site</span>
  </a>
</section>

<div class="grid-2">
  <?php if ($canRequests): ?>
    <section class="card-lux reveal">
      <div class="card-head">
        <h3>Latest requests</h3>
        <a href="<?= url('requests') ?>" class="link-gold">View all <i class="bi bi-arrow-right"></i></a>
      </div>
      <?php if (!$latest): ?>
        <div class="empty"><i class="bi bi-inbox"></i><p>Messages sent through the website’s contact form will appear here.</p></div>
      <?php else: ?>
        <ul class="req-list">
          <?php foreach ($latest as $r): ?>
            <li>
              <a href="<?= url('requests/show', ['id' => $r['id']]) ?>">
                <span class="avatar sm"><?= e(mb_strtoupper(mb_substr($r['name'], 0, 1))) ?></span>
                <span class="req-main">
                  <strong><?= e($r['name']) ?></strong>
                  <small><?= e($r['subject']) ?></small>
                </span>
                <span class="req-side"><?= status_badge($r['status']) ?><small><?= e(time_ago($r['created_at'])) ?></small></span>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </section>
  <?php endif; ?>

  <section class="card-lux reveal">
    <div class="card-head">
      <h3>Numbers on the site</h3>
      <?php if ($canStats): ?><a href="<?= url('stats') ?>" class="link-gold">Edit <i class="bi bi-pencil"></i></a><?php endif; ?>
    </div>
    <div class="mini-stats">
      <?php foreach ($stats as $s): ?>
        <div><strong><?= number_format((int)$s['value']) . e($s['suffix']) ?></strong><span><?= e($s['label']) ?></span></div>
      <?php endforeach; ?>
    </div>
    <div class="card-head mt-4">
      <h3>Client logos</h3>
      <?php if ($canClients): ?><a href="<?= url('clients') ?>" class="link-gold">Manage <i class="bi bi-arrow-right"></i></a><?php endif; ?>
    </div>
    <div class="logo-peek">
      <?php foreach (array_slice($visibleLogos, 0, 8) as $c): ?>
        <img src="../<?= e($c['image']) ?>" alt="<?= e($c['name']) ?>" title="<?= e($c['name']) ?>">
      <?php endforeach; ?>
    </div>
  </section>
</div>

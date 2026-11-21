<?php /** @var array $rows @var int $total @var int $page @var int $pages @var ?string $status @var string $q @var array $counts */
$tabs = ['' => ['All', $counts['all']]];
foreach (ContactRequest::STATUSES as $k => $l) {
    $tabs[$k] = [$l, $counts[$k]];
}
?>
<div class="toolbar reveal">
  <nav class="tabs" aria-label="Filter by status">
    <?php foreach ($tabs as $k => [$label, $n]): ?>
      <a href="<?= url('requests', array_filter(['status' => $k, 'q' => $q])) ?>" class="tab <?= ($status ?? '') === $k ? 'active' : '' ?> <?= $k ? 'is-' . $k : '' ?>">
        <?= e($label) ?> <b><?= $n ?></b>
      </a>
    <?php endforeach; ?>
  </nav>
  <form class="search" method="get" action="./" role="search">
    <input type="hidden" name="r" value="requests">
    <?php if ($status): ?><input type="hidden" name="status" value="<?= e($status) ?>"><?php endif; ?>
    <i class="bi bi-search"></i>
    <input class="form-control" type="search" name="q" value="<?= e($q) ?>" placeholder="Search name, email or message" aria-label="Search requests">
  </form>
</div>

<?php if (!$rows): ?>
  <div class="card-lux empty reveal">
    <i class="bi bi-inbox"></i>
    <p><?= $q !== '' || $status ? 'No requests match this filter.' : 'No requests yet. Messages sent through the website’s contact form will appear here.' ?></p>
  </div>
<?php else: ?>
  <ul class="inbox">
    <?php foreach ($rows as $r): ?>
      <li class="reveal">
        <a href="<?= url('requests/show', ['id' => $r['id']]) ?>" class="inbox-item <?= $r['status'] === 'pending' ? 'is-unread' : '' ?>">
          <span class="avatar"><?= e(mb_strtoupper(mb_substr($r['name'], 0, 1))) ?></span>
          <span class="inbox-body">
            <span class="inbox-top">
              <strong><?= e($r['name']) ?></strong>
              <small><?= e($r['email']) ?></small>
            </span>
            <span class="inbox-subject"><?= e($r['subject']) ?></span>
            <span class="inbox-excerpt"><?= e($r['excerpt']) ?></span>
          </span>
          <span class="inbox-side">
            <?= status_badge($r['status']) ?>
            <small title="<?= e(fmt_date($r['created_at'])) ?>"><?= e(time_ago($r['created_at'])) ?></small>
          </span>
        </a>
      </li>
    <?php endforeach; ?>
  </ul>

  <?php if ($pages > 1): ?>
    <nav class="pager" aria-label="Pages">
      <?php for ($p = 1; $p <= $pages; $p++): ?>
        <a href="<?= url('requests', array_filter(['status' => $status, 'q' => $q, 'page' => $p])) ?>" class="<?= $p === $page ? 'active' : '' ?>"><?= $p ?></a>
      <?php endfor; ?>
    </nav>
  <?php endif; ?>
<?php endif; ?>

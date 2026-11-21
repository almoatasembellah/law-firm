<?php $canReply = Auth::can('requests.reply'); $canManage = Auth::can('requests.manage'); ?>
<?php /** @var array $req @var array $activity */
$icons = ['reply' => 'bi-reply-fill', 'note' => 'bi-sticky-fill', 'status' => 'bi-arrow-repeat'];
?>
<a href="<?= url('requests') ?>" class="back-link"><i class="bi bi-arrow-left"></i> All requests</a>

<div class="request-layout">
  <div class="request-main">

    <article class="card-lux message reveal">
      <header class="message-head">
        <span class="avatar lg"><?= e(mb_strtoupper(mb_substr($req['name'], 0, 1))) ?></span>
        <div>
          <h2><?= e($req['subject']) ?></h2>
          <p><strong><?= e($req['name']) ?></strong> · <a href="mailto:<?= e($req['email']) ?>"><?= e($req['email']) ?></a></p>
          <small><?= e(fmt_date($req['created_at'])) ?> · <?= e(time_ago($req['created_at'])) ?></small>
        </div>
      </header>
      <div class="message-body"><?= nl2br(e($req['message'])) ?></div>
    </article>

    <?php if ($activity): ?>
      <section class="timeline reveal" aria-label="Activity">
        <?php foreach ($activity as $a): ?>
          <div class="tl-item is-<?= e($a['type']) ?>">
            <span class="tl-dot"><i class="bi <?= $icons[$a['type']] ?>"></i></span>
            <div class="tl-card">
              <div class="tl-head">
                <strong>
                  <?php if ($a['type'] === 'reply'): ?>Reply emailed to client
                  <?php elseif ($a['type'] === 'note'): ?>Internal note
                  <?php else: ?>Status changed<?php endif; ?>
                </strong>
                <small><?= e($a['admin_name'] ?? 'System') ?> · <?= e(fmt_date($a['created_at'])) ?></small>
              </div>
              <?php if ($a['type'] === 'status'): ?>
                <p class="mb-0"><?= e($a['body']) ?></p>
              <?php else: ?>
                <div class="tl-body"><?= nl2br(e($a['body'])) ?></div>
              <?php endif; ?>
              <?php if ($a['type'] === 'reply' && !$a['email_sent']): ?>
                <p class="tl-warn"><i class="bi bi-exclamation-triangle"></i> The server could not send this email.</p>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </section>
    <?php endif; ?>

    <?php if ($canReply || $canManage): ?>
    <section class="card-lux composer reveal">
      <ul class="nav composer-tabs" role="tablist">
        <?php if ($canReply): ?><li role="presentation"><button class="active" data-bs-toggle="tab" data-bs-target="#replyPane" type="button" role="tab" aria-selected="true"><i class="bi bi-reply"></i> Reply to client</button></li><?php endif; ?>
        <?php if ($canManage): ?><li role="presentation"><button class="<?= $canReply ? '' : 'active' ?>" data-bs-toggle="tab" data-bs-target="#notePane" type="button" role="tab" aria-selected="<?= $canReply ? 'false' : 'true' ?>"><i class="bi bi-sticky"></i> Internal note</button></li><?php endif; ?>
      </ul>
      <div class="tab-content">
        <?php if ($canReply): ?>
        <div class="tab-pane fade show active" id="replyPane" role="tabpanel">
          <form method="post" action="<?= url('requests/reply') ?>" id="replyForm">
            <?= Auth::csrfField() ?>
            <input type="hidden" name="id" value="<?= (int)$req['id'] ?>">
            <p class="composer-to">To: <strong><?= e($req['name']) ?></strong> &lt;<?= e($req['email']) ?>&gt; · Subject: Re: <?= e($req['subject']) ?></p>
            <textarea class="form-control" name="body" rows="7" placeholder="Dear <?= e(explode(' ', $req['name'])[0]) ?>,&#10;&#10;Thank you for contacting Al Mahfouz Law Firm..." required></textarea>
            <div class="composer-foot">
              <?php if ($canManage): ?>
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="mark_handled" value="1" id="markHandled" checked>
                <label class="form-check-label" for="markHandled">Mark as handled after sending</label>
              </div>
              <?php else: ?><span></span><?php endif; ?>
              <button type="button" class="btn btn-gold" data-bs-toggle="modal" data-bs-target="#confirmReply"><i class="bi bi-send"></i> Send reply</button>
            </div>
          </form>
        </div>
        <?php endif; ?>
        <?php if ($canManage): ?>
        <div class="tab-pane fade <?= $canReply ? '' : 'show active' ?>" id="notePane" role="tabpanel">
          <form method="post" action="<?= url('requests/note') ?>">
            <?= Auth::csrfField() ?>
            <input type="hidden" name="id" value="<?= (int)$req['id'] ?>">
            <p class="composer-to"><i class="bi bi-lock"></i> Only admins can see notes. The client never receives them.</p>
            <textarea class="form-control" name="body" rows="4" placeholder="e.g. Called the client on Sunday; meeting booked for Tuesday 11 AM." required></textarea>
            <div class="composer-foot justify-content-end">
              <button type="submit" class="btn btn-navy"><i class="bi bi-plus-lg"></i> Add note</button>
            </div>
          </form>
        </div>
        <?php endif; ?>
      </div>
    </section>
    <?php endif; ?>
  </div>

  <aside class="request-side">
    <section class="card-lux reveal">
      <h3>Status</h3>
      <?php if ($canManage): ?>
      <form method="post" action="<?= url('requests/status') ?>" class="status-picker">
        <?= Auth::csrfField() ?>
        <input type="hidden" name="id" value="<?= (int)$req['id'] ?>">
        <?php foreach (ContactRequest::STATUSES as $k => $label): ?>
          <button type="submit" name="status" value="<?= e($k) ?>" class="status-opt is-<?= e($k) ?> <?= $req['status'] === $k ? 'current' : '' ?>" <?= $req['status'] === $k ? 'aria-pressed="true"' : '' ?>>
            <span class="dot"></span><?= e($label) ?>
            <?php if ($req['status'] === $k): ?><i class="bi bi-check2 ms-auto"></i><?php endif; ?>
          </button>
        <?php endforeach; ?>
      </form>
      <?php else: ?>
        <p class="mb-0"><?= status_badge($req['status']) ?></p>
      <?php endif; ?>
    </section>

    <section class="card-lux reveal">
      <h3>Details</h3>
      <dl class="details">
        <dt>Received</dt><dd><?= e(fmt_date($req['created_at'])) ?></dd>
        <dt>Last activity</dt><dd><?= e(fmt_date($req['updated_at'])) ?></dd>
        <dt>Email notification</dt><dd><?= $req['email_sent'] ? '<i class="bi bi-check-circle text-success"></i> Sent to ' . e(config('mail_to')) : '<i class="bi bi-x-circle text-danger"></i> Not sent' ?></dd>
        <?php if ($req['ip']): ?><dt>Sender IP</dt><dd><?= e($req['ip']) ?></dd><?php endif; ?>
      </dl>
      <a class="btn btn-outline-navy w-100 mt-2" href="mailto:<?= e($req['email']) ?>?subject=<?= rawurlencode('Re: ' . $req['subject']) ?>"><i class="bi bi-envelope"></i> Open in my email app</a>
    </section>
  </aside>
</div>

<!-- Confirm send -->
<div class="modal fade" id="confirmReply" tabindex="-1" aria-labelledby="confirmReplyTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm-lux">
    <div class="modal-content">
      <div class="modal-header">
        <h2 class="modal-title" id="confirmReplyTitle">Send this reply?</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cancel"></button>
      </div>
      <div class="modal-body">
        <p class="mb-0">It will be emailed to <strong><?= e($req['email']) ?></strong> from <?= e(config('mail_from')) ?>. Emails can’t be unsent.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-navy" data-bs-dismiss="modal">Keep editing</button>
        <button type="submit" form="replyForm" class="btn btn-gold"><i class="bi bi-send"></i> Send now</button>
      </div>
    </div>
  </div>
</div>

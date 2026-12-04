<?php /** @var array $ticket, $messages, $attachments @var string $slaNote */
$base = '/support/tickets/' . (int) $ticket['id'];
$isClosed = in_array($ticket['status'], ['closed'], true);
?>
<div class="page-header">
  <div>
    <span class="text-muted" style="font-size:var(--fs-sm);font-weight:600"><?= e($ticket['ticket_code']) ?></span>
    <h1 class="page-header__title"><?= e($ticket['subject']) ?></h1>
    <p class="page-header__desc">Opened <?= e(datetime_fmt($ticket['created_at'])) ?> · <?= e(ucfirst($ticket['priority'])) ?> priority</p>
  </div>
  <div class="page-header__actions">
    <?= status_badge($ticket['status']) ?>
    <?php if ($isClosed): ?>
      <form method="post" action="<?= e(url($base . '/status')) ?>">
        <?= csrf_field() ?><input type="hidden" name="action" value="reopen">
        <button class="btn btn--secondary btn--sm" type="submit">Reopen</button>
      </form>
    <?php else: ?>
      <form method="post" action="<?= e(url($base . '/status')) ?>" data-confirm="Close this ticket?">
        <?= csrf_field() ?><input type="hidden" name="action" value="close">
        <button class="btn btn--secondary btn--sm" type="submit">Close ticket</button>
      </form>
    <?php endif; ?>
  </div>
</div>

<?php if (!empty($ticket['sla_hours']) && !$isClosed && !in_array($ticket['status'], ['resolved'], true)): ?>
  <div class="alert alert--info no-print">
    <span class="alert__icon" aria-hidden="true">i</span>
    <div class="alert__body">Expected response: within <?= (int) $ticket['sla_hours'] ?> hours<?= $slaNote !== '' ? ' — ' . e((string) $slaNote) : '' ?>.</div>
  </div>
<?php endif; ?>

<section class="card" style="max-width:900px">
  <div class="conversation">
    <?php foreach ($messages as $m):
        $isCustomer = ($m['author_role'] ?? 'customer') === 'customer';
        $atts = $attachments[(int) $m['id']] ?? [];
    ?>
      <div class="message <?= $isCustomer ? 'message--customer' : 'message--admin' ?>">
        <span class="message__avatar"><?= $isCustomer ? 'You' : 'MC' ?></span>
        <div class="message__bubble">
          <div class="message__meta">
            <span class="message__author"><?= e($m['author_name'] ?: ($isCustomer ? 'You' : 'MCIT Support')) ?></span>
            <span class="message__time"><?= e(datetime_fmt($m['created_at'])) ?></span>
          </div>
          <div><?= nl2p($m['body']) ?></div>
          <?php if ($atts !== []): ?>
            <div class="message__attachments">
              <?php foreach ($atts as $a): ?>
                <a class="message__attachment" href="<?= e(url($base . '/attachments/' . (int) $a['id'])) ?>">
                  <?= icon('download') ?> <?= e($a['original_name']) ?> (<?= e(human_bytes((int) $a['file_size'])) ?>)
                </a>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <?php if (!$isClosed): ?>
    <div class="reply-box">
      <form method="post" action="<?= e(url($base . '/reply')) ?>" enctype="multipart/form-data" data-loading>
        <?= csrf_field() ?>
        <div class="form-field">
          <label class="form-label" for="body">Reply</label>
          <textarea class="textarea" id="body" name="body" maxlength="8000" placeholder="Type your reply…"></textarea>
        </div>
        <div class="form-field">
          <div class="file-drop" data-file-drop tabindex="0" role="button" aria-label="Attach a file">
            <?= icon('upload') ?>
            <span class="file-drop__text">Attach a file (max <?= e(human_bytes(MAX_UPLOAD_BYTES)) ?>)</span>
            <input type="file" name="attachment">
            <div data-file-list></div>
          </div>
        </div>
        <button type="submit" class="btn btn--primary"><?= icon('message') ?> Send reply</button>
      </form>
    </div>
  <?php else: ?>
    <div class="reply-box text-muted" style="font-size:var(--fs-sm)">
      This ticket is closed. Reopen it to continue the conversation.
    </div>
  <?php endif; ?>
</section>

<a href="<?= e(url('/support')) ?>" class="btn btn--ghost" style="margin-top:var(--sp-4)">← All tickets</a>

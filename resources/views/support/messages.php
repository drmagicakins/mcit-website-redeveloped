<?php /** @var array $tickets */ ?>
<div class="page-header">
  <div>
    <h1 class="page-header__title">Messages</h1>
    <p class="page-header__desc">Support conversations and project messages in one place.</p>
  </div>
</div>

<?php if ($tickets === []): ?>
  <div class="card"><div class="empty-state"><div class="empty-state__icon"><?= icon('message') ?></div><div class="empty-state__title">No conversations yet.</div><div class="empty-state__text">Open a support ticket to start a conversation.</div><a href="<?= e(url('/support/new')) ?>" class="btn btn--primary">Contact support</a></div></div>
<?php else: ?>
  <section class="card">
    <?php foreach ($tickets as $t): ?>
      <a class="list-row" href="<?= e(url('/support/tickets/' . (int) $t['id'])) ?>">
        <div class="list-row__main">
          <div class="list-row__title"><?= e($t['subject']) ?></div>
          <div class="list-row__meta"><?= e($t['ticket_code']) ?> · last reply <?= e(time_ago($t['last_reply_at'] ?? $t['created_at'])) ?></div>
        </div>
        <?= status_badge($t['status']) ?>
      </a>
    <?php endforeach; ?>
  </section>
<?php endif; ?>

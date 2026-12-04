<?php /** @var array $tickets @var string $status, $search */
$tabs = ['', 'open', 'in_progress', 'waiting', 'resolved', 'closed'];
?>
<div class="page-header">
  <div>
    <h1 class="page-header__title">Support tickets</h1>
    <p class="page-header__desc">Get help with your services. Our team responds as quickly as possible.</p>
  </div>
  <div class="page-header__actions">
    <a href="<?= e(url('/support/new')) ?>" class="btn btn--primary"><?= icon('plus') ?> New ticket</a>
  </div>
</div>

<div class="tabs" style="margin-bottom:var(--sp-4)">
  <div class="tabs__list" aria-label="Filter tickets">
    <?php foreach ($tabs as $t): ?>
      <a class="tab-link" href="<?= e(url('/support' . ($t !== '' ? '?status=' . $t : ''))) ?>" <?= $status === $t ? 'aria-current="page"' : '' ?>>
        <?= $t === '' ? 'All' : e(status_label($t)) ?>
      </a>
    <?php endforeach; ?>
  </div>
</div>

<form class="row" method="get" action="<?= e(url('/support')) ?>" style="margin-bottom:var(--sp-4)">
  <?php if ($status !== ''): ?><input type="hidden" name="status" value="<?= e($status) ?>"><?php endif; ?>
  <input class="input" type="search" name="q" value="<?= e($search) ?>" placeholder="Search tickets…" style="max-width:320px" aria-label="Search tickets">
  <button class="btn btn--secondary" type="submit">Search</button>
</form>

<?php if ($tickets === []): ?>
  <div class="card"><div class="empty-state"><div class="empty-state__icon"><?= icon('support') ?></div><div class="empty-state__title">No tickets found.</div><div class="empty-state__text">Need a hand? Open a new support ticket.</div><a href="<?= e(url('/support/new')) ?>" class="btn btn--primary">Open a ticket</a></div></div>
<?php else: ?>
  <section class="card">
    <?php foreach ($tickets as $t): ?>
      <a class="list-row" href="<?= e(url('/support/tickets/' . (int) $t['id'])) ?>">
        <div class="list-row__main">
          <div class="list-row__title"><?= e($t['subject']) ?></div>
          <div class="list-row__meta">
            <?= e($t['ticket_code']) ?> · <?= e(ucfirst($t['priority'])) ?> priority · <?= (int) ($t['message_count'] ?? 0) ?> messages · <?= e(time_ago($t['last_reply_at'] ?? $t['created_at'])) ?>
          </div>
        </div>
        <?= status_badge($t['status']) ?>
      </a>
    <?php endforeach; ?>
  </section>
<?php endif; ?>

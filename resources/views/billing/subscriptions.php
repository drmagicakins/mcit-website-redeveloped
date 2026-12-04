<?php /** @var array $subscriptions */ ?>
<div class="page-header">
  <div>
    <h1 class="page-header__title">Subscriptions</h1>
    <p class="page-header__desc">Recurring services and their renewal schedule.</p>
  </div>
</div>

<?php if ($subscriptions === []): ?>
  <div class="card"><div class="empty-state"><div class="empty-state__icon"><?= icon('repeat') ?></div><div class="empty-state__title">No active subscriptions.</div><div class="empty-state__text">Recurring services like hosting, domains and email appear here.</div></div></div>
<?php else: ?>
  <div class="asset-grid">
    <?php foreach ($subscriptions as $s): ?>
      <article class="card asset-card">
        <div class="asset-card__head">
          <div>
            <div class="asset-card__title"><?= e($s['label']) ?></div>
            <div class="asset-card__sub"><?= e(ucfirst($s['billing_cycle'])) ?> · <?= e($s['subscription_type']) ?></div>
          </div>
          <?= status_badge($s['status']) ?>
        </div>
        <div class="asset-card__body">
          <div class="asset-card__row"><span>Amount</span><span><?= e(money($s['amount'])) ?></span></div>
          <div class="asset-card__row"><span>Next renewal</span><span><?= e(date_fmt($s['next_renewal_at'])) ?></span></div>
          <div class="asset-card__row"><span>Auto-renew</span><span><?= $s['auto_renew'] ? 'Enabled' : 'Disabled' ?></span></div>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

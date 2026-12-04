<?php
/** @var array $services @var bool $hasAny @var string $status */
$tabs = ['', 'active', 'pending', 'suspended', 'expired'];
?>
<div class="page-header">
  <div>
    <h1 class="page-header__title">My services</h1>
    <p class="page-header__desc">Every MCIT service you own, in one place.</p>
  </div>
  <div class="page-header__actions">
    <a href="<?= e(url('/services/request')) ?>" class="btn btn--secondary">Request a service</a>
    <a href="<?= e(url('/services/catalogue')) ?>" class="btn btn--primary">Browse catalogue</a>
  </div>
</div>

<div class="tabs">
  <div class="tabs__list" role="tablist" aria-label="Filter services">
    <?php foreach ($tabs as $t): ?>
      <a class="tab-link" href="<?= e(url('/services' . ($t !== '' ? '?status=' . $t : ''))) ?>"
         <?= $status === $t ? 'aria-current="page"' : '' ?>>
        <?= $t === '' ? 'All' : e(status_label($t)) ?>
      </a>
    <?php endforeach; ?>
  </div>
</div>

<?php if (!$hasAny): ?>
  <div class="card">
    <div class="empty-state">
      <div class="empty-state__icon"><?= icon('services') ?></div>
      <div class="empty-state__title">You don't own any services yet.</div>
      <div class="empty-state__text">Browse the catalogue to get started, or request something custom.</div>
      <a href="<?= e(url('/services/catalogue')) ?>" class="btn btn--primary">Browse catalogue</a>
    </div>
  </div>
<?php elseif ($services === []): ?>
  <div class="card">
    <div class="empty-state">
      <div class="empty-state__icon"><?= icon('filter') ?></div>
      <div class="empty-state__title">No services match that filter.</div>
      <a href="<?= e(url('/services')) ?>" class="btn btn--secondary">Show all</a>
    </div>
  </div>
<?php else: ?>
  <div class="asset-grid">
    <?php foreach ($services as $s): ?>
      <article class="card asset-card">
        <div class="asset-card__head">
          <div>
            <div class="asset-card__title"><?= e($s['name']) ?></div>
            <div class="asset-card__sub"><?= e($s['service_code']) ?> · <?= e(status_label($s['service_type'])) ?></div>
          </div>
          <span class="asset-card__icon"><?= icon('services') ?></span>
        </div>
        <div class="asset-card__head" style="margin-top:-4px"><?= status_badge($s['status']) ?></div>
        <div class="asset-card__body">
          <div class="asset-card__row"><span>Started</span><span><?= e(date_fmt($s['started_at'])) ?></span></div>
          <?php if (!empty($s['renews_at'])): ?>
            <div class="asset-card__row"><span>Next renewal</span><span><?= e(date_fmt($s['renews_at'])) ?></span></div>
          <?php endif; ?>
          <?php if (!empty($s['amount'])): ?>
            <div class="asset-card__row"><span>Amount</span><span><?= e(money($s['amount'])) ?><?= $s['billing_cycle'] ? ' / ' . e($s['billing_cycle']) : '' ?></span></div>
          <?php endif; ?>
        </div>
        <div class="asset-card__foot">
          <span class="text-muted" style="font-size:var(--fs-xs)"><?= $s['auto_renew'] ? 'Auto-renew on' : 'Manual renewal' ?></span>
          <a href="<?= e(url('/services/' . (int) $s['id'])) ?>" class="btn btn--secondary btn--sm">Manage service</a>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

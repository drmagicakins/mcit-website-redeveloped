<?php /** @var array $service */ ?>
<div class="page-header">
  <div>
    <span class="text-muted" style="font-size:var(--fs-sm);font-weight:600;letter-spacing:.05em;text-transform:uppercase"><?= e(status_label($service['service_type'])) ?></span>
    <h1 class="page-header__title"><?= e($service['name']) ?></h1>
    <p class="page-header__desc"><?= e($service['service_code']) ?></p>
  </div>
  <div class="page-header__actions"><?= status_badge($service['status']) ?></div>
</div>

<div class="grid-2">
  <section class="card">
    <div class="card__header"><h2 class="card__title">Service details</h2></div>
    <div class="card__body">
      <dl class="dl">
        <dt>Service code</dt><dd><?= e($service['service_code']) ?></dd>
        <dt>Type</dt><dd><?= e(status_label($service['service_type'])) ?></dd>
        <dt>Status</dt><dd><?= status_badge($service['status']) ?></dd>
        <dt>Started</dt><dd><?= e(date_fmt($service['started_at'])) ?></dd>
        <dt>Next renewal</dt><dd><?= e(date_fmt($service['renews_at'])) ?></dd>
        <dt>Expires</dt><dd><?= e(date_fmt($service['expires_at'])) ?></dd>
        <dt>Billing cycle</dt><dd><?= e($service['billing_cycle'] ? ucfirst($service['billing_cycle']) : '—') ?></dd>
        <dt>Amount</dt><dd><?= e(money($service['amount'])) ?></dd>
        <dt>Auto-renew</dt><dd><?= $service['auto_renew'] ? 'Enabled' : 'Disabled' ?></dd>
      </dl>
      <?php if (!empty($service['notes'])): ?>
        <div class="info-box" style="margin-top:var(--sp-4)"><?= nl2p($service['notes']) ?></div>
      <?php endif; ?>
    </div>
  </section>

  <div class="stack">
    <section class="card">
      <div class="card__header"><h2 class="card__title">Need help with this service?</h2></div>
      <div class="card__body">
        <p class="text-muted" style="font-size:var(--fs-sm)">Raise a support ticket linked to this service and our team will respond.</p>
        <a href="<?= e(url('/support/new?service_id=' . (int) $service['id'])) ?>" class="btn btn--primary btn--sm"><?= icon('support') ?> Contact support</a>
      </div>
    </section>
    <?php if (!empty($service['renews_at'])): ?>
    <section class="card">
      <div class="card__header"><h2 class="card__title">Renewal</h2></div>
      <div class="card__body">
        <p class="text-muted" style="font-size:var(--fs-sm);margin-top:0">This service renews on <strong><?= e(date_fmt($service['renews_at'])) ?></strong>.</p>
        <a href="<?= e(url('/renewals')) ?>" class="btn btn--secondary btn--sm">Manage renewals</a>
      </div>
    </section>
    <?php endif; ?>
  </div>
</div>

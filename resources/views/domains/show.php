<?php /** @var array $domain, $nameservers, $contacts */ ?>
<div class="page-header">
  <div>
    <h1 class="page-header__title"><?= e($domain['domain_name']) ?></h1>
    <p class="page-header__desc">Registration and DNS details.</p>
  </div>
  <div class="page-header__actions"><?= status_badge($domain['status']) ?></div>
</div>

<div class="grid-2">
  <section class="card">
    <div class="card__header"><h2 class="card__title">Domain details</h2></div>
    <div class="card__body">
      <dl class="dl">
        <dt>Domain</dt><dd><?= e($domain['domain_name']) ?></dd>
        <dt>Status</dt><dd><?= status_badge($domain['status']) ?></dd>
        <dt>Registered</dt><dd><?= e(date_fmt($domain['registered_at'])) ?></dd>
        <dt>Expires</dt><dd><?= e(date_fmt($domain['expires_at'])) ?></dd>
        <dt>Auto renewal</dt><dd><?= $domain['auto_renew'] ? 'Enabled' : 'Disabled' ?></dd>
        <dt>Registrar</dt><dd><?= e($domain['registrar'] ?? 'MCIT Registrar') ?></dd>
        <dt>SSL status</dt><dd><?= status_badge($domain['ssl_status']) ?></dd>
        <dt>SSL expires</dt><dd><?= e(date_fmt($domain['ssl_expires_at'])) ?></dd>
      </dl>
      <div class="info-box" style="margin-top:var(--sp-4)">
        <div class="info-box__title"><?= icon('lock') ?> DNS management</div>
        For DNS changes, contact MCIT support and our team will update your records securely.
        Registrar credentials are never shown here.
      </div>
    </div>
  </section>

  <div class="stack">
    <section class="card">
      <div class="card__header"><h2 class="card__title">Nameservers</h2></div>
      <div class="card__body">
        <?php if ($nameservers === []): ?>
          <p class="text-muted" style="font-size:var(--fs-sm);margin:0">No nameservers recorded.</p>
        <?php else: ?>
          <div class="activity-feed">
            <?php foreach ($nameservers as $ns): ?>
              <div class="activity-item" style="align-items:center">
                <span class="activity-item__dot"></span>
                <span class="secret-code" style="flex:1;font-size:var(--fs-sm);letter-spacing:0;padding:8px 10px;text-align:left"><?= e((string) $ns) ?></span>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </section>

    <?php if ($contacts !== []): ?>
      <section class="card">
        <div class="card__header"><h2 class="card__title">Contacts</h2></div>
        <div class="card__body">
          <dl class="dl">
            <?php foreach ($contacts as $c): ?>
              <dt><?= e(ucfirst($c['contact_type'])) ?></dt>
              <dd><?= e($c['name'] ?? '—') ?><br><span class="text-muted" style="font-size:var(--fs-xs)"><?= e($c['email'] ?? '') ?></span></dd>
            <?php endforeach; ?>
          </dl>
        </div>
      </section>
    <?php endif; ?>
  </div>
</div>

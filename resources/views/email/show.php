<?php /** @var array $service, $accounts */ ?>
<div class="page-header">
  <div>
    <h1 class="page-header__title"><?= e($service['service_name']) ?></h1>
    <p class="page-header__desc"><?= e($service['domain_name']) ?></p>
  </div>
  <div class="page-header__actions"><?= status_badge($service['status']) ?></div>
</div>

<div class="grid-2">
  <section class="card">
    <div class="card__header"><h2 class="card__title">Mailboxes</h2></div>
    <?php if ($accounts === []): ?>
      <div class="empty-state"><div class="empty-state__icon"><?= icon('mail') ?></div><div class="empty-state__title">No mailboxes yet.</div></div>
    <?php else: ?>
      <?php foreach ($accounts as $a): ?>
        <div class="list-row">
          <div class="list-row__main">
            <div class="list-row__title"><?= e($a['email_address']) ?></div>
            <div class="list-row__meta"><?= e($a['display_name'] ?? '') ?> · <?= e(human_bytes((int) $a['used_mb'] * 1048576)) ?> / <?= e(human_bytes((int) $a['quota_mb'] * 1048576)) ?></div>
          </div>
          <?= status_badge($a['status']) ?>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </section>
  <section class="card">
    <div class="card__header"><h2 class="card__title">Service details</h2></div>
    <div class="card__body">
      <dl class="dl">
        <dt>Domain</dt><dd><?= e($service['domain_name']) ?></dd>
        <dt>Status</dt><dd><?= status_badge($service['status']) ?></dd>
        <dt>Mailbox limit</dt><dd><?= (int) $service['mailbox_limit'] ?></dd>
        <dt>Next renewal</dt><dd><?= e(date_fmt($service['renews_at'])) ?></dd>
      </dl>
      <div class="info-box" style="margin-top:var(--sp-4)">
        <div class="info-box__title"><?= icon('lock') ?> Password changes</div>
        For security, mailbox passwords are managed by MCIT and never displayed in the portal. Contact support to reset a mailbox password.
      </div>
    </div>
  </section>
</div>

<?php /** @var array $domains */ ?>
<div class="page-header">
  <div>
    <h1 class="page-header__title">My domains</h1>
    <p class="page-header__desc">Domain registration, renewal and DNS status.</p>
  </div>
</div>

<?php if ($domains === []): ?>
  <div class="card"><div class="empty-state"><div class="empty-state__icon"><?= icon('globe') ?></div><div class="empty-state__title">You don't own any domains yet.</div><div class="empty-state__text">Register a domain through MCIT to get started.</div><a href="<?= e(url('/services/catalogue')) ?>" class="btn btn--primary">Browse domains</a></div></div>
<?php else: ?>
  <div class="asset-grid">
    <?php foreach ($domains as $d):
        $days = !empty($d['expires_at']) ? (int) ceil((strtotime((string) $d['expires_at']) - time()) / 86400) : null;
    ?>
      <article class="card asset-card">
        <div class="asset-card__head">
          <div>
            <div class="asset-card__title"><?= e($d['domain_name']) ?></div>
            <div class="asset-card__sub"><?= e($d['registrar'] ?? 'MCIT Registrar') ?></div>
          </div>
          <span class="asset-card__icon"><?= icon('globe') ?></span>
        </div>
        <div class="asset-card__head" style="margin-top:-4px"><?= status_badge($d['status']) ?></div>
        <div class="asset-card__body">
          <div class="asset-card__row"><span>Registered</span><span><?= e(date_fmt($d['registered_at'])) ?></span></div>
          <div class="asset-card__row"><span>Expires</span><span><?= e(date_fmt($d['expires_at'])) ?></span></div>
          <div class="asset-card__row"><span>Auto renewal</span><span><?= $d['auto_renew'] ? 'Enabled' : 'Disabled' ?></span></div>
          <div class="asset-card__row"><span>SSL</span><span><?= status_badge($d['ssl_status']) ?></span></div>
        </div>
        <div class="asset-card__foot">
          <?php if ($days !== null && $days <= 30): ?>
            <span class="badge badge--warning">Expires in <?= max(0, $days) ?>d</span>
          <?php else: ?><span></span><?php endif; ?>
          <a href="<?= e(url('/domains/' . (int) $d['id'])) ?>" class="btn btn--secondary btn--sm">Manage</a>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

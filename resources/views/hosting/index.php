<?php /** @var array $accounts */ ?>
<div class="page-header">
  <div>
    <h1 class="page-header__title">Hosting</h1>
    <p class="page-header__desc">Your hosting accounts, resources and renewal dates.</p>
  </div>
</div>

<?php if ($accounts === []): ?>
  <div class="card"><div class="empty-state"><div class="empty-state__icon"><?= icon('server') ?></div><div class="empty-state__title">No hosting accounts yet.</div><div class="empty-state__text">Choose a hosting plan to get started.</div><a href="<?= e(url('/services/catalogue')) ?>" class="btn btn--primary">Browse hosting</a></div></div>
<?php else: ?>
  <div class="asset-grid">
    <?php foreach ($accounts as $h):
        $diskPct = percent((int) $h['disk_used_mb'], (int) $h['disk_limit_mb']);
        $bwPct   = percent((int) $h['bandwidth_used_mb'], (int) $h['bandwidth_limit_mb']);
    ?>
      <article class="card asset-card">
        <div class="asset-card__head">
          <div>
            <div class="asset-card__title"><?= e($h['primary_domain'] ?: $h['account_code']) ?></div>
            <div class="asset-card__sub"><?= e($h['plan_name'] ?? 'Hosting') ?></div>
          </div>
          <span class="asset-card__icon"><?= icon('server') ?></span>
        </div>
        <div class="asset-card__head" style="margin-top:-4px"><?= status_badge($h['status']) ?></div>
        <div class="asset-card__body">
          <div class="resource-row">
            <div class="resource-row__label"><span>Disk</span><b><?= e(human_bytes((int) $h['disk_used_mb'] * 1048576)) ?> / <?= e(human_bytes((int) $h['disk_limit_mb'] * 1048576)) ?></b></div>
            <div class="progress"><div class="progress__bar" style="width:<?= $diskPct ?>%"></div></div>
          </div>
          <div class="resource-row" style="margin-top:6px">
            <div class="resource-row__label"><span>Bandwidth</span><b><?= e(human_bytes((int) $h['bandwidth_used_mb'] * 1048576)) ?> / <?= e(human_bytes((int) $h['bandwidth_limit_mb'] * 1048576)) ?></b></div>
            <div class="progress"><div class="progress__bar" style="width:<?= $bwPct ?>%"></div></div>
          </div>
          <div class="asset-card__row" style="margin-top:6px"><span>Email accounts</span><span><?= (int) $h['email_used'] ?> / <?= (int) $h['email_limit'] ?></span></div>
          <div class="asset-card__row"><span>SSL</span><span><?= status_badge($h['ssl_status']) ?></span></div>
          <div class="asset-card__row"><span>Next renewal</span><span><?= e(date_fmt($h['renews_at'])) ?></span></div>
        </div>
        <div class="asset-card__foot">
          <span class="text-muted" style="font-size:var(--fs-xs)"><?= ($h['data_source'] ?? 'manual') === 'manual' ? 'Usage updated by MCIT' : 'Usage synced' ?></span>
          <a href="<?= e(url('/hosting/' . (int) $h['id'])) ?>" class="btn btn--secondary btn--sm">Manage hosting</a>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

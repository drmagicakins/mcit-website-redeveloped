<?php /** @var array $account, $domains, $usage @var ?array $liveUsage @var string $provider @var int $emailCount */
$tab = $_GET['tab'] ?? 'overview';
$diskUsed = $liveUsage['disk_used_mb'] ?? $account['disk_used_mb'];
$diskLimit = $liveUsage['disk_limit_mb'] ?? $account['disk_limit_mb'];
$bwUsed = $liveUsage['bandwidth_used_mb'] ?? $account['bandwidth_used_mb'];
$bwLimit = $liveUsage['bandwidth_limit_mb'] ?? $account['bandwidth_limit_mb'];
$diskPct = percent((int) $diskUsed, (int) $diskLimit);
$bwPct   = percent((int) $bwUsed, (int) $bwLimit);
$synced  = ($account['data_source'] ?? 'manual') !== 'manual';
$tabs = ['overview' => 'Overview', 'resources' => 'Resources', 'domains' => 'Domains', 'email' => 'Email', 'ssl' => 'SSL', 'usage' => 'Usage'];
?>
<div class="page-header">
  <div>
    <span class="text-muted" style="font-size:var(--fs-sm);font-weight:600"><?= e($account['account_code']) ?></span>
    <h1 class="page-header__title"><?= e($account['primary_domain'] ?: 'Hosting account') ?></h1>
    <p class="page-header__desc"><?= e($account['plan_name'] ?? 'Hosting') ?> · <?= e($account['server_host'] ?? '') ?></p>
  </div>
  <div class="page-header__actions"><?= status_badge($account['status']) ?></div>
</div>

<div class="tabs">
  <div class="tabs__list" aria-label="Hosting sections">
    <?php foreach ($tabs as $key => $label): ?>
      <a class="tab-link" href="<?= e(url('/hosting/' . (int) $account['id'] . ($key === 'overview' ? '' : '?tab=' . $key))) ?>" <?= $tab === $key ? 'aria-current="page"' : '' ?>><?= e($label) ?></a>
    <?php endforeach; ?>
  </div>
</div>

<?php if ($tab === 'overview'): ?>
  <div class="grid-2">
    <section class="card">
      <div class="card__header"><h2 class="card__title">Account details</h2></div>
      <div class="card__body">
        <dl class="dl">
          <dt>Primary domain</dt><dd><?= e($account['primary_domain'] ?: '—') ?></dd>
          <dt>Plan</dt><dd><?= e($account['plan_name'] ?? '—') ?></dd>
          <dt>Status</dt><dd><?= status_badge($account['status']) ?></dd>
          <dt>Server</dt><dd><?= e($account['server_host'] ?? '—') ?></dd>
          <dt>Next renewal</dt><dd><?= e(date_fmt($account['renews_at'])) ?></dd>
          <dt>Email accounts</dt><dd><?= (int) $emailCount ?></dd>
        </dl>
      </div>
    </section>
    <section class="card">
      <div class="card__header"><h2 class="card__title">Resources</h2></div>
      <div class="card__body">
        <div class="resource-row">
          <div class="resource-row__label"><span>Disk</span><b><?= $diskPct ?>%</b></div>
          <div class="progress"><div class="progress__bar" style="width:<?= $diskPct ?>%"></div></div>
          <div class="text-muted" style="font-size:var(--fs-xs)"><?= e(human_bytes((int) $diskUsed * 1048576)) ?> of <?= e(human_bytes((int) $diskLimit * 1048576)) ?></div>
        </div>
        <div class="resource-row" style="margin-top:var(--sp-4)">
          <div class="resource-row__label"><span>Bandwidth</span><b><?= $bwPct ?>%</b></div>
          <div class="progress"><div class="progress__bar" style="width:<?= $bwPct ?>%"></div></div>
          <div class="text-muted" style="font-size:var(--fs-xs)"><?= e(human_bytes((int) $bwUsed * 1048576)) ?> of <?= e(human_bytes((int) $bwLimit * 1048576)) ?></div>
        </div>
        <p class="text-muted" style="font-size:var(--fs-xs);margin-top:var(--sp-4)">
          <?= $synced ? 'Usage is synced automatically.' : 'Usage is kept up to date by the MCIT team.' ?>
        </p>
      </div>
    </section>
  </div>

<?php elseif ($tab === 'resources'): ?>
  <section class="card"><div class="card__body">
    <dl class="dl">
      <dt>Disk used</dt><dd><?= e(human_bytes((int) $diskUsed * 1048576)) ?> / <?= e(human_bytes((int) $diskLimit * 1048576)) ?></dd>
      <dt>Bandwidth used</dt><dd><?= e(human_bytes((int) $bwUsed * 1048576)) ?> / <?= e(human_bytes((int) $bwLimit * 1048576)) ?></dd>
      <dt>Email accounts</dt><dd><?= (int) $account['email_used'] ?> / <?= (int) $account['email_limit'] ?></dd>
      <dt>SSL status</dt><dd><?= status_badge($account['ssl_status']) ?></dd>
      <dt>Data source</dt><dd><?= $synced ? 'Automatically synced' : 'Maintained by MCIT' ?></dd>
    </dl>
  </div></section>

<?php elseif ($tab === 'domains'): ?>
  <section class="card">
    <div class="card__header"><h2 class="card__title">Domains on this account</h2></div>
    <?php if ($domains === []): ?>
      <div class="empty-state"><div class="empty-state__icon"><?= icon('globe') ?></div><div class="empty-state__title">No domains linked.</div></div>
    <?php else: ?>
      <?php foreach ($domains as $d): ?>
        <a class="list-row" href="<?= e(url('/domains/' . (int) $d['id'])) ?>">
          <div class="list-row__main"><div class="list-row__title"><?= e($d['domain_name']) ?></div><div class="list-row__meta">Expires <?= e(date_fmt($d['expires_at'])) ?></div></div>
          <?= status_badge($d['status']) ?>
        </a>
      <?php endforeach; ?>
    <?php endif; ?>
  </section>

<?php elseif ($tab === 'email'): ?>
  <section class="card"><div class="card__body" style="display:flex;align-items:center;justify-content:space-between;gap:var(--sp-3);flex-wrap:wrap">
    <div><div style="font-weight:650"><?= (int) $account['email_used'] ?> email accounts</div><div class="text-muted" style="font-size:var(--fs-sm)">Up to <?= (int) $account['email_limit'] ?> included with this plan.</div></div>
    <a href="<?= e(url('/email-services')) ?>" class="btn btn--secondary btn--sm">Manage email services</a>
  </div></section>

<?php elseif ($tab === 'ssl'): ?>
  <section class="card"><div class="card__body">
    <dl class="dl">
      <dt>SSL status</dt><dd><?= status_badge($account['ssl_status']) ?></dd>
      <dt>Certificate</dt><dd><?= $account['ssl_status'] === 'active' ? 'Active and auto-renewing' : 'Being provisioned' ?></dd>
    </dl>
  </div></section>

<?php else: /* usage */ ?>
  <section class="card">
    <div class="card__header"><h2 class="card__title">Usage history</h2></div>
    <?php if ($usage === []): ?>
      <div class="card__body"><p class="text-muted" style="font-size:var(--fs-sm);margin:0">No historical usage recorded yet.</p></div>
    <?php else: ?>
      <div class="table-wrap"><table class="table table--responsive">
        <thead><tr><th>Recorded</th><th class="num">Disk</th><th class="num">Bandwidth</th></tr></thead>
        <tbody>
          <?php foreach ($usage as $u): ?>
            <tr>
              <td data-label="Recorded" class="nowrap"><?= e(date_fmt($u['recorded_at'])) ?></td>
              <td data-label="Disk" class="num"><?= e(human_bytes((int) $u['disk_used_mb'] * 1048576)) ?></td>
              <td data-label="Bandwidth" class="num"><?= e(human_bytes((int) $u['bandwidth_used_mb'] * 1048576)) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table></div>
    <?php endif; ?>
  </section>
<?php endif; ?>

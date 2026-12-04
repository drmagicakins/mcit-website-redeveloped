<?php
/**
 * Dashboard — greeting, summary cards, attention panel, recent work,
 * recent billing/support, service health and spend. Read-only overview.
 *
 * @var string $firstName, $greeting
 * @var array $stats, $attention, $projects, $invoices, $tickets, $feed, $health, $monthly
 * @var bool  $onboarding
 */
$cards = [
    ['label' => 'Active Services',    'value' => $stats['services'], 'icon' => 'services', 'href' => '/services',  'cta' => 'View Services',  'tone' => ''],
    ['label' => 'Active Projects',    'value' => $stats['projects'], 'icon' => 'projects', 'href' => '/projects',  'cta' => 'View Projects',  'tone' => ''],
    ['label' => 'Outstanding Invoices','value' => $stats['invoices'],'icon' => 'billing',  'href' => '/invoices',  'cta' => 'View Invoices',  'tone' => $stats['invoices'] > 0 ? 'attention' : ''],
    ['label' => 'Open Tickets',       'value' => $stats['tickets'],  'icon' => 'support',  'href' => '/support',   'cta' => 'View Tickets',   'tone' => ''],
];
?>

<div class="welcome">
  <div>
    <h1 class="welcome__greeting"><?= e($greeting) ?>, <?= e($firstName) ?> 👋</h1>
    <p class="welcome__sub">Welcome back to your MCIT Client Area. Here's what's happening with your services.</p>
  </div>
  <span class="welcome__badge"><?= icon('shield') ?> Account <b>secure</b></span>
</div>

<?php if ($onboarding): ?>
  <div class="alert alert--info" role="status" style="align-items:center">
    <span class="alert__icon" aria-hidden="true">i</span>
    <div class="alert__body"><strong>Welcome to MCIT.</strong> Let's get your account ready.</div>
    <a href="<?= e(url('/onboarding')) ?>" class="btn btn--secondary btn--sm">Get started</a>
  </div>
<?php endif; ?>

<!-- Summary cards -->
<div class="stat-grid">
  <?php foreach ($cards as $c): ?>
    <a class="stat <?= $c['tone'] ? 'stat--' . e($c['tone']) : '' ?>" href="<?= e(url($c['href'])) ?>">
      <div class="stat__top">
        <span class="stat__label"><?= e($c['label']) ?></span>
        <span class="stat__icon"><?= icon($c['icon']) ?></span>
      </div>
      <span class="stat__value"><?= (int) $c['value'] ?></span>
      <span class="stat__meta"><span class="stat__cta"><?= e($c['cta']) ?> <?= icon('arrow-right') ?></span></span>
    </a>
  <?php endforeach; ?>
</div>

<div class="insights">
  <div class="stack">
    <!-- Attention panel -->
    <?php if ($attention !== []): ?>
      <section class="card" aria-labelledby="attention-title">
        <div class="card__header">
          <h2 class="card__title" id="attention-title">Action required</h2>
        </div>
        <div>
          <?php foreach ($attention as $a): ?>
            <div class="attention-item">
              <span class="attention-item__icon attention-item__icon--<?= $a['tone'] === 'danger' ? 'danger' : 'warning' ?>">
                <?= icon($a['icon']) ?>
              </span>
              <div class="attention-item__body">
                <div class="attention-item__eyebrow <?= $a['tone'] === 'warning' ? 'attention-item__eyebrow--warning' : '' ?>"><?= e($a['eyebrow']) ?></div>
                <div class="attention-item__text"><?= e($a['text']) ?></div>
              </div>
              <a href="<?= e(url($a['href'])) ?>" class="btn btn--primary btn--sm"><?= e($a['action']) ?></a>
            </div>
          <?php endforeach; ?>
        </div>
      </section>
    <?php else: ?>
      <section class="card">
        <div class="card__body" style="display:flex;align-items:center;gap:var(--sp-3)">
          <span class="stat__icon stat__icon--success" style="background:var(--success-bg);color:var(--success);width:40px;height:40px"><?= icon('check') ?></span>
          <div>
            <div style="font-weight:650;color:var(--navy-deep)">You're all caught up.</div>
            <div class="text-muted" style="font-size:var(--fs-sm)">No urgent actions at the moment.</div>
          </div>
        </div>
      </section>
    <?php endif; ?>

    <!-- Recent projects -->
    <section class="card" aria-labelledby="projects-title">
      <div class="card__header">
        <h2 class="card__title" id="projects-title">Recent projects</h2>
        <a href="<?= e(url('/projects')) ?>" class="mini-link">View all <?= icon('arrow-right') ?></a>
      </div>
      <?php if ($projects === []): ?>
        <div class="empty-state">
          <div class="empty-state__icon"><?= icon('projects') ?></div>
          <div class="empty-state__title">You don't have any projects yet.</div>
          <div class="empty-state__text">Ready to start something?</div>
          <a href="<?= e(url('/services/request')) ?>" class="btn btn--primary">Request a Service</a>
        </div>
      <?php else: ?>
        <?php foreach ($projects as $p): ?>
          <div class="project-mini">
            <div class="project-mini__top">
              <div>
                <div class="project-mini__name"><?= e($p['name']) ?></div>
                <div class="project-mini__type"><?= e($p['service_type']) ?> · <?= e($p['project_code']) ?></div>
              </div>
              <?= status_badge($p['status']) ?>
            </div>
            <div class="progress"><div class="progress__bar" style="width:<?= (int) $p['progress'] ?>%"></div></div>
            <div class="project-mini__meta">
              <span><?= (int) $p['progress'] ?>% complete · Updated <?= e(time_ago($p['last_update_at'] ?? $p['updated_at'])) ?></span>
              <a href="<?= e(url('/projects/' . (int) $p['id'])) ?>" class="mini-link">View project <?= icon('arrow-right') ?></a>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </section>

    <!-- Recent invoices -->
    <section class="card" aria-labelledby="invoices-title">
      <div class="card__header">
        <h2 class="card__title" id="invoices-title">Recent invoices</h2>
        <a href="<?= e(url('/invoices')) ?>" class="mini-link">View all <?= icon('arrow-right') ?></a>
      </div>
      <?php if ($invoices === []): ?>
        <div class="empty-state">
          <div class="empty-state__icon"><?= icon('invoice') ?></div>
          <div class="empty-state__title">No invoices yet.</div>
          <div class="empty-state__text">Your invoices will appear here once you purchase an MCIT service.</div>
        </div>
      <?php else: ?>
        <div class="table-wrap">
          <table class="table table--responsive">
            <thead><tr><th>Invoice</th><th>Description</th><th class="num">Amount</th><th>Status</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($invoices as $inv): ?>
              <tr>
                <td data-label="Invoice" class="cell-strong"><?= e($inv['invoice_number']) ?></td>
                <td data-label="Description"><?= e($inv['description']) ?></td>
                <td data-label="Amount" class="num"><?= e(money($inv['total'])) ?></td>
                <td data-label="Status"><?= status_badge($inv['status']) ?></td>
                <td data-label=""><a class="btn btn--ghost btn--sm" href="<?= e(url('/invoices/' . (int) $inv['id'])) ?>">View</a></td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </section>
  </div>

  <div class="stack">
    <!-- Service health -->
    <section class="card" aria-labelledby="health-title">
      <div class="card__header"><h2 class="card__title" id="health-title">Your MCIT services</h2></div>
      <div class="card__body">
        <?php if ($health === []): ?>
          <p class="text-muted" style="font-size:var(--fs-sm);margin:0">You don't own any services yet.</p>
        <?php else: ?>
          <div class="service-health">
            <?php foreach ($health as $h):
                $tone = in_array($h['status'], ['active', 'paid', 'completed'], true) ? '' :
                        (in_array($h['status'], ['suspended', 'expired', 'failed'], true) ? '--danger' :
                        (in_array($h['status'], ['pending', 'awaiting_payment', 'provisioning'], true) ? '--warning' : '--muted'));
            ?>
              <div class="service-health__row">
                <span class="service-health__name"><span class="service-health__dot<?= $tone ?>"></span><?= e($h['label']) ?></span>
                <?= status_badge($h['status']) ?>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </section>

    <!-- Recent support -->
    <section class="card" aria-labelledby="support-title">
      <div class="card__header">
        <h2 class="card__title" id="support-title">Recent support</h2>
        <a href="<?= e(url('/support')) ?>" class="mini-link">All tickets <?= icon('arrow-right') ?></a>
      </div>
      <?php if ($tickets === []): ?>
        <div class="card__body">
          <p class="text-muted" style="font-size:var(--fs-sm);margin:0">No tickets yet. Need help?</p>
          <a href="<?= e(url('/support/new')) ?>" class="btn btn--secondary btn--sm" style="margin-top:var(--sp-3)">Contact Support</a>
        </div>
      <?php else: ?>
        <?php foreach ($tickets as $t): ?>
          <a class="list-row" href="<?= e(url('/support/tickets/' . (int) $t['id'])) ?>">
            <div class="list-row__main">
              <div class="list-row__title"><?= e(truncate($t['subject'], 46)) ?></div>
              <div class="list-row__meta"><?= e($t['ticket_code']) ?> · <?= e(time_ago($t['last_reply_at'] ?? $t['created_at'])) ?></div>
            </div>
            <?= status_badge($t['status']) ?>
          </a>
        <?php endforeach; ?>
      <?php endif; ?>
    </section>

    <!-- Activity timeline -->
    <section class="card" aria-labelledby="activity-title">
      <div class="card__header"><h2 class="card__title" id="activity-title">Activity</h2></div>
      <div class="card__body">
        <?php if ($feed === []): ?>
          <p class="text-muted" style="font-size:var(--fs-sm);margin:0">Your activity will appear here.</p>
        <?php else: ?>
          <div class="activity-feed">
            <?php foreach ($feed as $f): ?>
              <div class="activity-item">
                <span class="activity-item__dot"></span>
                <div>
                  <div style="font-size:var(--fs-sm);font-weight:550"><?= e($f['title']) ?></div>
                  <div class="text-muted" style="font-size:var(--fs-xs)"><?= e(time_ago($f['created_at'])) ?></div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </section>
  </div>
</div>

<!-- Spend chart -->
<section class="card" aria-labelledby="spend-title">
  <div class="card__header">
    <h2 class="card__title" id="spend-title">Spending — last 6 months</h2>
    <span class="text-muted" style="font-size:var(--fs-sm)">Paid invoices</span>
  </div>
  <div class="card__body">
    <?php
      $max = max(1, ...array_values($monthly ?: [1]));
      $hasSpend = array_sum($monthly ?: [0]) > 0;
    ?>
    <?php if (!$hasSpend): ?>
      <p class="text-muted" style="font-size:var(--fs-sm);margin:0">No payments recorded in the last 6 months.</p>
    <?php else: ?>
      <div class="bar-chart" role="img" aria-label="Monthly paid invoice totals">
        <?php foreach ($monthly as $ym => $amount): ?>
          <div class="bar-chart__col">
            <span class="bar-chart__value"><?= $amount > 0 ? e(money($amount)) : '' ?></span>
            <div class="bar-chart__bar" style="height:<?= max(4, (int) round(((float) $amount / $max) * 100)) ?>%"></div>
            <span class="bar-chart__label"><?= e(date('M', strtotime($ym . '-01'))) ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

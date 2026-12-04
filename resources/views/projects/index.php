<?php
/** @var array $projects @var bool $hasAny @var string $status */
$tabs = ['', 'planning', 'in_progress', 'testing', 'awaiting_client', 'completed'];
?>
<div class="page-header">
  <div>
    <h1 class="page-header__title">Projects</h1>
    <p class="page-header__desc">Follow the work MCIT is delivering for you, from kick-off to launch.</p>
  </div>
  <div class="page-header__actions">
    <a href="<?= e(url('/services/request')) ?>" class="btn btn--primary">Start a project</a>
  </div>
</div>

<div class="tabs">
  <div class="tabs__list" aria-label="Filter projects">
    <?php foreach ($tabs as $t): ?>
      <a class="tab-link" href="<?= e(url('/projects' . ($t !== '' ? '?status=' . $t : ''))) ?>" <?= $status === $t ? 'aria-current="page"' : '' ?>>
        <?= $t === '' ? 'All' : e(status_label($t)) ?>
      </a>
    <?php endforeach; ?>
  </div>
</div>

<?php if (!$hasAny): ?>
  <div class="card">
    <div class="empty-state">
      <div class="empty-state__icon"><?= icon('projects') ?></div>
      <div class="empty-state__title">You don't have any projects yet.</div>
      <div class="empty-state__text">Ready to start something? Request a service and we'll take it from there.</div>
      <a href="<?= e(url('/services/request')) ?>" class="btn btn--primary">Request a Service</a>
    </div>
  </div>
<?php elseif ($projects === []): ?>
  <div class="card">
    <div class="empty-state">
      <div class="empty-state__icon"><?= icon('filter') ?></div>
      <div class="empty-state__title">No projects match that filter.</div>
      <a href="<?= e(url('/projects')) ?>" class="btn btn--secondary">Show all</a>
    </div>
  </div>
<?php else: ?>
  <div class="asset-grid">
    <?php foreach ($projects as $p):
        $barClass = $p['status'] === 'completed' ? ' progress__bar--success' : ($p['status'] === 'testing' ? ' progress__bar--gold' : '');
    ?>
      <article class="card asset-card">
        <div class="asset-card__head">
          <div>
            <div class="asset-card__title"><?= e($p['name']) ?></div>
            <div class="asset-card__sub"><?= e($p['service_type']) ?> · <?= e($p['project_code']) ?></div>
          </div>
          <?= status_badge($p['status']) ?>
        </div>
        <div class="asset-card__body">
          <div class="progress"><div class="progress__bar<?= $barClass ?>" style="width:<?= (int) $p['progress'] ?>%"></div></div>
          <div class="progress-meta"><span><?= (int) $p['progress'] ?>% complete</span><span>Due <?= e(date_fmt($p['deadline_at'])) ?></span></div>
        </div>
        <div class="asset-card__foot">
          <span class="text-muted" style="font-size:var(--fs-xs)">Updated <?= e(time_ago($p['last_update_at'] ?? $p['updated_at'])) ?></span>
          <a href="<?= e(url('/projects/' . (int) $p['id'])) ?>" class="btn btn--secondary btn--sm">Open project</a>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php
/** @var array $categories @var array $byCategory */
$cycleLabel = static fn (string $c): string => match ($c) {
    'one_time' => 'one-time',
    'monthly'  => '/ month',
    'yearly'   => '/ year',
    'quarterly' => '/ quarter',
    default    => $c !== '' ? '/ ' . $c : '',
};
?>
<div class="page-header">
  <div>
    <h1 class="page-header__title">Service catalogue</h1>
    <p class="page-header__desc">Choose a ready-made plan, or <a href="<?= e(url('/services/request')) ?>">request something custom</a>.</p>
  </div>
</div>

<?php if ($categories === [] || array_sum(array_map('count', $byCategory)) === 0): ?>
  <div class="card">
    <div class="empty-state">
      <div class="empty-state__icon"><?= icon('services') ?></div>
      <div class="empty-state__title">The catalogue is being updated.</div>
      <div class="empty-state__text">Please <a href="<?= e(url('/services/request')) ?>">request a service</a> and our team will follow up.</div>
    </div>
  </div>
<?php else: ?>
  <?php foreach ($categories as $cat):
      $plans = $byCategory[$cat['slug']] ?? [];
      if ($plans === []) { continue; }
  ?>
    <div class="section-head" style="margin-top:var(--sp-6)">
      <h2><?= e($cat['name']) ?></h2>
    </div>
    <p class="text-muted" style="margin-top:-8px;margin-bottom:var(--sp-4);font-size:var(--fs-sm)"><?= e($cat['description']) ?></p>

    <div class="plan-grid">
      <?php foreach ($plans as $plan):
          $features = json_decode((string) ($plan['features'] ?? '[]'), true);
          $features = is_array($features) ? $features : [];
      ?>
        <article class="plan-card">
          <div class="plan-card__cat"><?= e($plan['category_name']) ?></div>
          <div class="plan-card__name"><?= e($plan['name']) ?></div>
          <div class="plan-card__price"><?= e(money($plan['price'])) ?></div>
          <div class="plan-card__cycle"><?= e($cycleLabel((string) $plan['billing_cycle'])) ?></div>
          <p class="plan-card__desc"><?= e($plan['description']) ?></p>
          <?php if ($features !== []): ?>
            <ul class="password-hint" style="flex-direction:column;gap:6px;margin-bottom:var(--sp-3)">
              <?php foreach ($features as $f): ?>
                <li class="password-hint__item is-met"><?= icon('check') ?> <?= e((string) $f) ?></li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
          <a href="<?= e(url('/checkout/' . (int) $plan['id'])) ?>" class="btn btn--primary btn--block">Get started</a>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endforeach; ?>
<?php endif; ?>

<?php
/** @var array $steps @var int $doneCount @var bool $tourDone @var bool $completed */
$total = count($steps);
$pct   = $total > 0 ? (int) round($doneCount / $total * 100) : 0;
?>
<div class="page-header">
  <div>
    <h1 class="page-header__title">Welcome to MCIT 👋</h1>
    <p class="page-header__desc">Let's get your account ready. Complete these steps to make the most of your Client Area.</p>
  </div>
</div>

<section class="card onboarding-card">
  <div class="row row--between" style="margin-bottom:var(--sp-3)">
    <strong>Onboarding progress</strong>
    <span class="text-muted" style="font-size:var(--fs-sm)"><?= (int) $doneCount ?> of <?= (int) $total ?> complete</span>
  </div>
  <div class="progress progress--lg"><div class="progress__bar" style="width:<?= $pct ?>%"></div></div>

  <div class="onboarding-steps">
    <?php foreach ($steps as $i => $step): ?>
      <a class="onboarding-step <?= $step['done'] ? 'onboarding-step--done' : '' ?>" href="<?= e(url($step['href'])) ?>">
        <span class="onboarding-step__num"><?= $step['done'] ? '✓' : (int) ($i + 1) ?></span>
        <span class="onboarding-step__body">
          <span class="onboarding-step__title"><?= e($step['title']) ?></span>
          <span class="onboarding-step__desc"><?= e($step['desc']) ?></span>
        </span>
        <?= icon('arrow-right') ?>
      </a>
    <?php endforeach; ?>
  </div>

  <div class="form-actions" style="margin-top:var(--sp-5)">
    <form method="post" action="<?= e(url('/onboarding/complete')) ?>">
      <?= csrf_field() ?>
      <button type="submit" class="btn btn--primary">Finish onboarding</button>
    </form>
    <form method="post" action="<?= e(url('/onboarding/skip')) ?>">
      <?= csrf_field() ?>
      <button type="submit" class="btn btn--ghost">Skip for now</button>
    </form>
  </div>
</section>

<div class="info-box" style="margin-top:var(--sp-5)">
  <div class="info-box__title"><?= icon('sparkles') ?> Optional guided tour</div>
  You can restart the guided tour any time from the Help menu. We'll walk you through your dashboard,
  services, projects, billing and support in a few short steps.
</div>

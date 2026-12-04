<?php /** @var array $recoveryCodes */ ?>
<div class="page-header">
  <div>
    <h1 class="page-header__title">Two-factor enabled</h1>
    <p class="page-header__desc">Save these recovery codes somewhere safe.</p>
  </div>
</div>

<section class="card" style="max-width:680px">
  <div class="card__body">
    <div class="alert alert--success"><span class="alert__icon" aria-hidden="true">✓</span><div class="alert__body">Two-factor authentication is now active. You'll need your authenticator app at each sign-in.</div></div>

    <h3 class="card__title">Recovery codes</h3>
    <p class="text-muted" style="font-size:var(--fs-sm)">Each code can be used once if you lose access to your authenticator app. Store them securely — they won't be shown again.</p>

    <div class="recovery-codes" style="margin:var(--sp-4) 0">
      <?php foreach ($recoveryCodes as $code): ?>
        <code><?= e($code) ?></code>
      <?php endforeach; ?>
    </div>

    <button type="button" class="btn btn--secondary btn--sm" data-copy="<?= e(implode("\n", $recoveryCodes)) ?>"><?= icon('copy') ?> Copy all codes</button>

    <div class="form-actions" style="margin-top:var(--sp-5)">
      <a href="<?= e(url('/settings/security')) ?>" class="btn btn--primary">Done</a>
    </div>
  </div>
</section>

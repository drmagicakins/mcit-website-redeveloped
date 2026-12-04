<?php /** @var bool $twoFactor @var int $sessionCount @var ?string $lastLogin */ ?>
<div class="page-header">
  <div>
    <h1 class="page-header__title">Security</h1>
    <p class="page-header__desc">Protect your account with a strong password, two-factor authentication and session control.</p>
  </div>
</div>

<section class="card">
  <div class="security-item">
    <div class="security-item__body">
      <div class="security-item__title"><?= icon('lock') ?> Password</div>
      <div class="security-item__desc">A strong, unique password keeps your account safe.</div>
    </div>
    <a href="<?= e(url('/profile#security')) ?>" class="btn btn--secondary btn--sm">Change password</a>
  </div>

  <div class="security-item">
    <div class="security-item__body">
      <div class="security-item__title"><?= icon('shield') ?> Two-factor authentication</div>
      <div class="security-item__desc"><?= $twoFactor ? 'Enabled — your account requires a code from your authenticator app at sign-in.' : 'Not enabled. Add a second step to sign-in using an authenticator app.' ?></div>
    </div>
    <div class="row">
      <?= status_badge($twoFactor ? 'active' : 'inactive', $twoFactor ? 'Enabled' : 'Disabled') ?>
      <a href="<?= e(url('/settings/security/2fa')) ?>" class="btn btn--secondary btn--sm"><?= $twoFactor ? 'Manage' : 'Enable' ?></a>
    </div>
  </div>

  <div class="security-item">
    <div class="security-item__body">
      <div class="security-item__title"><?= icon('server') ?> Active sessions</div>
      <div class="security-item__desc"><?= (int) $sessionCount ?> device<?= $sessionCount === 1 ? '' : 's' ?> signed in to your account.</div>
    </div>
    <a href="<?= e(url('/settings/security/sessions')) ?>" class="btn btn--secondary btn--sm">Manage</a>
  </div>

  <div class="security-item">
    <div class="security-item__body">
      <div class="security-item__title"><?= icon('clock') ?> Login history</div>
      <div class="security-item__desc"><?= $lastLogin ? 'Last sign-in ' . e(datetime_fmt($lastLogin)) . '.' : 'Review recent sign-ins for anything unfamiliar.' ?></div>
    </div>
    <a href="<?= e(url('/settings/security/history')) ?>" class="btn btn--secondary btn--sm">View activity</a>
  </div>
</section>

<div class="info-box" style="margin-top:var(--sp-5)">
  <div class="info-box__title"><?= icon('help') ?> Staying secure</div>
  <?= e((string) settings('security.session_hint', 'We never ask for your password by email or phone.')) ?>
</div>

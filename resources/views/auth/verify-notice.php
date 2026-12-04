<?php /** @var string $email @var string $firstName */ ?>
<div class="auth-status">
  <div class="auth-status__icon auth-status__icon--info" aria-hidden="true">✉</div>
  <h1 class="auth__title">Verify your email</h1>
  <p class="auth__subtitle">
    We've sent a verification link to<br>
    <span class="auth-status__email"><?= e($email ?: 'your email address') ?></span>
  </p>
  <p class="auth__subtitle" style="font-size:var(--fs-sm)">
    Please click the link in that email before continuing. The link expires in 24 hours.
  </p>
</div>

<form method="post" action="<?= e(url('/verify-email/resend')) ?>" data-loading>
  <?= csrf_field() ?>
  <button type="submit" class="btn btn--secondary btn--block">Resend verification email</button>
</form>

<form method="post" action="<?= e(url('/logout')) ?>" style="margin-top:12px">
  <?= csrf_field() ?>
  <button type="submit" class="btn btn--ghost btn--block">Sign out and use a different account</button>
</form>

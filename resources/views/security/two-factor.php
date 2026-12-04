<?php /** @var bool $enabled @var ?string $secret @var ?string $uri */ ?>
<div class="page-header">
  <div>
    <h1 class="page-header__title">Two-factor authentication</h1>
    <p class="page-header__desc">Add a second step to your sign-in using an authenticator app.</p>
  </div>
  <div class="page-header__actions"><?= status_badge($enabled ? 'active' : 'inactive', $enabled ? 'Enabled' : 'Disabled') ?></div>
</div>

<?php if ($enabled): ?>
  <section class="card" style="max-width:680px">
    <div class="card__body">
      <div class="alert alert--success"><span class="alert__icon" aria-hidden="true">✓</span><div class="alert__body">Two-factor authentication is active. At sign-in you'll be asked for a 6-digit code from your authenticator app.</div></div>
      <h3 class="card__title">Disable two-factor</h3>
      <p class="text-muted" style="font-size:var(--fs-sm)">Disabling reduces your account security. Confirm your password to continue.</p>
      <form method="post" action="<?= e(url('/settings/security/2fa/disable')) ?>" data-confirm="Disable two-factor authentication?" data-loading>
        <?= csrf_field() ?>
        <div class="form-field">
          <label class="form-label" for="password">Password</label>
          <input class="input" type="password" id="password" name="password" required autocomplete="current-password">
        </div>
        <button type="submit" class="btn btn--danger">Disable two-factor</button>
      </form>
    </div>
  </section>
<?php else: ?>
  <div class="grid-2" style="align-items:start;max-width:900px">
    <section class="card">
      <div class="card__header"><h2 class="card__title">1. Scan or add the secret</h2></div>
      <div class="card__body">
        <p class="text-muted" style="font-size:var(--fs-sm);margin-top:0">Open your authenticator app (Google, Microsoft, Authy…) and add an account using this secret key:</p>
        <div class="secret-code" style="display:flex;align-items:center;justify-content:space-between;gap:8px">
          <span aria-label="Secret key"><?= e(str_split((string) $secret, 4) ? implode(' ', str_split((string) $secret, 4)) : '') ?></span>
          <button type="button" class="btn btn--ghost btn--sm" data-copy="<?= e((string) $secret) ?>"><?= icon('copy') ?> Copy</button>
        </div>
        <p class="form-hint" style="margin-top:var(--sp-3)">Account name: MCIT Client Area · Type: Time-based (TOTP) · 6 digits · 30 seconds.</p>
      </div>
    </section>

    <section class="card">
      <div class="card__header"><h2 class="card__title">2. Verify the code</h2></div>
      <div class="card__body">
        <form method="post" action="<?= e(url('/settings/security/2fa/enable')) ?>" data-loading>
          <?= csrf_field() ?>
          <div class="form-field">
            <label class="form-label" for="code">Enter the 6-digit code</label>
            <input class="input" type="text" id="code" name="code" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" required autocomplete="one-time-code" style="letter-spacing:0.3em;font-size:1.2rem;text-align:center">
          </div>
          <button type="submit" class="btn btn--primary btn--block">Enable two-factor</button>
        </form>
      </div>
    </section>
  </div>
<?php endif; ?>

<p style="margin-top:var(--sp-5)"><a href="<?= e(url('/settings/security')) ?>" class="btn btn--ghost">← Back to security</a></p>

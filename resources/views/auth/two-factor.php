<div class="auth-status">
  <div class="auth-status__icon" aria-hidden="true"><?= icon('lock') ?></div>
  <h1 class="auth__title">Two-factor authentication</h1>
  <p class="auth__subtitle">Enter the 6-digit code from your authenticator app.</p>
</div>

<form method="post" action="<?= e(url('/two-factor')) ?>" novalidate data-loading>
  <?= csrf_field() ?>

  <div class="otp-field" data-otp-group role="group" aria-label="Six digit authentication code">
    <?php for ($i = 0; $i < 6; $i++): ?>
      <input type="text" name="digits[]" inputmode="numeric" maxlength="1" pattern="[0-9]"
             autocomplete="<?= $i === 0 ? 'one-time-code' : 'off' ?>" aria-label="Digit <?= $i + 1 ?>" <?= $i === 0 ? 'autofocus' : '' ?>>
    <?php endfor; ?>
  </div>

  <div class="form-field">
    <label class="form-label" for="code" style="text-align:center">Or enter a recovery code</label>
    <input class="input" type="text" id="code" name="code" inputmode="text" autocomplete="off"
           placeholder="e.g. A1B2-C3D4">
  </div>

  <button type="submit" class="btn btn--primary btn--block btn--lg">Verify and continue</button>
</form>

<p class="auth__foot-line"><a href="<?= e(url('/login')) ?>">Cancel and sign in again</a></p>

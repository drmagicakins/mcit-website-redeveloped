<?php /** @var string $token */ ?>
<h1 class="auth__title">Choose a new password</h1>
<p class="auth__subtitle">Your new password must be at least <?= (int) PASSWORD_MIN_LENGTH ?> characters and include letters and numbers.</p>

<form method="post" action="<?= e(url('/reset-password')) ?>" novalidate data-loading>
  <?= csrf_field() ?>
  <input type="hidden" name="token" value="<?= e($token) ?>">

  <div class="form-field">
    <label class="form-label" for="password">New password</label>
    <div class="password-wrap">
      <input class="input" type="password" id="password" name="password" autocomplete="new-password"
             required data-password-input <?= error_for('password') ? 'aria-invalid="true"' : '' ?>>
      <button type="button" class="password-toggle" data-password-toggle="password" aria-pressed="false">Show</button>
    </div>
    <div class="password-meter" data-password-meter aria-hidden="true">
      <span class="password-meter__bar"></span><span class="password-meter__bar"></span>
      <span class="password-meter__bar"></span><span class="password-meter__bar"></span>
      <span class="password-meter__bar"></span>
    </div>
    <ul class="password-hint" data-password-rules="password" aria-live="polite">
      <li class="password-hint__item" data-rule="length">At least <?= (int) PASSWORD_MIN_LENGTH ?> characters</li>
      <li class="password-hint__item" data-rule="letter">A letter</li>
      <li class="password-hint__item" data-rule="number">A number</li>
    </ul>
    <?php if ($e = error_for('password')): ?><span class="field-error"><?= e($e) ?></span><?php endif; ?>
  </div>

  <div class="form-field">
    <label class="form-label" for="password_confirmation">Confirm new password</label>
    <input class="input" type="password" id="password_confirmation" name="password_confirmation"
           autocomplete="new-password" required>
  </div>

  <button type="submit" class="btn btn--primary btn--block btn--lg">Update password</button>
</form>

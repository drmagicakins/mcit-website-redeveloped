<?php
/** @var string $presetService */
$presetEmail = old('email');
$presetCompany = old('company');
?>
<h1 class="auth__title">Create your account</h1>
<p class="auth__subtitle">One secure account for all your MCIT services and projects.</p>

<form method="post" action="<?= e(url('/register')) ?>" novalidate data-loading>
  <?= csrf_field() ?>

  <div class="form-grid">
    <div class="form-field">
      <label class="form-label" for="first_name">First name <span class="form-required">*</span></label>
      <input class="input" type="text" id="first_name" name="first_name" value="<?= e(old('first_name')) ?>"
             autocomplete="given-name" required <?= error_for('first_name') ? 'aria-invalid="true"' : '' ?>>
      <?php if ($e = error_for('first_name')): ?><span class="field-error"><?= e($e) ?></span><?php endif; ?>
    </div>
    <div class="form-field">
      <label class="form-label" for="last_name">Last name <span class="form-required">*</span></label>
      <input class="input" type="text" id="last_name" name="last_name" value="<?= e(old('last_name')) ?>"
             autocomplete="family-name" required <?= error_for('last_name') ? 'aria-invalid="true"' : '' ?>>
      <?php if ($e = error_for('last_name')): ?><span class="field-error"><?= e($e) ?></span><?php endif; ?>
    </div>
  </div>

  <div class="form-field">
    <label class="form-label" for="email">Email address <span class="form-required">*</span></label>
    <input class="input" type="email" id="email" name="email" value="<?= e($presetEmail) ?>"
           autocomplete="email" required <?= error_for('email') ? 'aria-invalid="true"' : '' ?>>
    <?php if ($e = error_for('email')): ?><span class="field-error"><?= e($e) ?></span><?php endif; ?>
  </div>

  <div class="form-grid">
    <div class="form-field">
      <label class="form-label" for="phone">Phone number <span class="form-required">*</span></label>
      <input class="input" type="tel" id="phone" name="phone" value="<?= e(old('phone')) ?>"
             autocomplete="tel" required <?= error_for('phone') ? 'aria-invalid="true"' : '' ?>>
      <?php if ($e = error_for('phone')): ?><span class="field-error"><?= e($e) ?></span><?php endif; ?>
    </div>
    <div class="form-field">
      <label class="form-label" for="company">Company / Organisation</label>
      <input class="input" type="text" id="company" name="company" value="<?= e($presetCompany) ?>"
             autocomplete="organization">
    </div>
  </div>

  <div class="form-field">
    <label class="form-label" for="password">Password <span class="form-required">*</span></label>
    <div class="password-wrap">
      <input class="input" type="password" id="password" name="password" autocomplete="new-password"
             required data-password-input
             <?= error_for('password') ? 'aria-invalid="true"' : '' ?>>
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
    <label class="form-label" for="password_confirmation">Confirm password <span class="form-required">*</span></label>
    <input class="input" type="password" id="password_confirmation" name="password_confirmation"
           autocomplete="new-password" required>
  </div>

  <label class="checkbox" style="margin-bottom:8px">
    <input type="checkbox" name="terms" value="1" <?= old('terms') ? 'checked' : '' ?> required>
    <span>I agree to the <a href="<?= e(url('/legal/terms')) ?>" target="_blank" rel="noopener">Terms of Service</a></span>
  </label>
  <?php if ($e = error_for('terms')): ?><span class="field-error" style="display:block;margin:-4px 0 8px"><?= e($e) ?></span><?php endif; ?>

  <label class="checkbox" style="margin-bottom:16px">
    <input type="checkbox" name="privacy" value="1" <?= old('privacy') ? 'checked' : '' ?> required>
    <span>I agree to the <a href="<?= e(url('/legal/privacy')) ?>" target="_blank" rel="noopener">Privacy Policy</a></span>
  </label>
  <?php if ($e = error_for('privacy')): ?><span class="field-error" style="display:block;margin:-12px 0 8px"><?= e($e) ?></span><?php endif; ?>

  <button type="submit" class="btn btn--primary btn--block btn--lg">Create account</button>
</form>

<p class="auth__foot-line">Already have an account? <a href="<?= e(url('/login')) ?>">Sign in</a></p>

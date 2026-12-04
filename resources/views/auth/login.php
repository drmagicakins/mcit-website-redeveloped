<?php
/** @var string $next */
?>
<h1 class="auth__title">Welcome back</h1>
<p class="auth__subtitle">Sign in to manage your MCIT services and projects.</p>

<form method="post" action="<?= e(url('/login')) ?>" novalidate data-loading>
  <?= csrf_field() ?>
  <?php if (!empty($next) && $next !== '/dashboard'): ?>
    <input type="hidden" name="next" value="<?= e($next) ?>">
  <?php endif; ?>

  <div class="form-field">
    <label class="form-label" for="email">Email address</label>
    <input class="input" type="email" id="email" name="email" value="<?= e(old('email')) ?>"
           autocomplete="email" required autofocus
           <?= error_for('email') ? 'aria-invalid="true" aria-describedby="email-err"' : '' ?>>
    <?php if ($e = error_for('email')): ?><span class="field-error" id="email-err"><?= e($e) ?></span><?php endif; ?>
  </div>

  <div class="form-field">
    <label class="form-label" for="password">Password</label>
    <div class="password-wrap">
      <input class="input" type="password" id="password" name="password" autocomplete="current-password" required
             <?= error_for('password') ? 'aria-invalid="true"' : '' ?>>
      <button type="button" class="password-toggle" data-password-toggle="password" aria-pressed="false">Show</button>
    </div>
    <?php if ($e = error_for('password')): ?><span class="field-error"><?= e($e) ?></span><?php endif; ?>
  </div>

  <div class="auth__meta">
    <label class="checkbox">
      <input type="checkbox" name="remember" value="1" <?= old('remember') ? 'checked' : '' ?>>
      <span>Remember me</span>
    </label>
    <a href="<?= e(url('/forgot-password')) ?>">Forgot password?</a>
  </div>

  <button type="submit" class="btn btn--primary btn--block btn--lg">Sign in</button>
</form>

<p class="auth__foot-line">Don't have an account? <a href="<?= e(url('/register')) ?>">Create account</a></p>

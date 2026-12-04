<h1 class="auth__title">Reset your password</h1>
<p class="auth__subtitle">Enter your account email and we'll send you a secure reset link.</p>

<form method="post" action="<?= e(url('/forgot-password')) ?>" novalidate data-loading>
  <?= csrf_field() ?>
  <div class="form-field">
    <label class="form-label" for="email">Email address</label>
    <input class="input" type="email" id="email" name="email" value="<?= e(old('email')) ?>"
           autocomplete="email" required autofocus>
    <span class="form-hint">For your security, we don't confirm whether an email is registered.</span>
  </div>
  <button type="submit" class="btn btn--primary btn--block btn--lg">Send reset link</button>
</form>

<p class="auth__foot-line">Remembered it? <a href="<?= e(url('/login')) ?>">Back to sign in</a></p>

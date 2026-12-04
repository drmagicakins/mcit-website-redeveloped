<?php
/** @var array $user, $profile */
$name = trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''));
?>
<div class="page-header">
  <div>
    <h1 class="page-header__title">My profile</h1>
    <p class="page-header__desc">Keep your personal and company details up to date.</p>
  </div>
  <div class="page-header__actions">
    <a href="<?= e(url('/settings/security')) ?>" class="btn btn--secondary"><?= icon('shield') ?> Security</a>
  </div>
</div>

<div class="grid-2" style="align-items:start">
  <section class="card">
    <div class="card__body">
      <div class="row" style="margin-bottom:var(--sp-4)">
        <span class="avatar avatar--lg" aria-hidden="true">
          <?php if (!empty($profile['photo_path'])): ?>
            <img src="<?= e(url('/profile/photo')) ?>?v=<?= e(substr(md5((string) $profile['photo_path']), 0, 8)) ?>" alt="">
          <?php else: ?>
            <?= e(initials($name)) ?>
          <?php endif; ?>
        </span>
        <div style="flex:1">
          <div style="font-weight:650;font-size:var(--fs-md)"><?= e($name ?: 'Customer') ?></div>
          <div class="text-muted" style="font-size:var(--fs-sm)"><?= e($user['email'] ?? '') ?></div>
          <?php if (!empty($profile['customer_code'])): ?><div class="text-muted" style="font-size:var(--fs-xs)">Customer ID <?= e($profile['customer_code']) ?></div><?php endif; ?>
        </div>
      </div>
      <form method="post" action="<?= e(url('/profile/photo')) ?>" enctype="multipart/form-data" data-loading>
        <?= csrf_field() ?>
        <div class="file-drop" data-file-drop tabindex="0" role="button" aria-label="Upload profile photo">
          <?= icon('upload') ?>
          <span class="file-drop__text">Upload a profile photo (JPG, PNG, WebP)</span>
          <input type="file" name="photo" accept="image/jpeg,image/png,image/webp" required>
          <div data-file-list></div>
        </div>
        <button type="submit" class="btn btn--secondary btn--sm" style="margin-top:var(--sp-3)">Update photo</button>
      </form>
    </div>
  </section>

  <section class="card" id="security">
    <div class="card__header"><h2 class="card__title">Change password</h2></div>
    <div class="card__body">
      <form method="post" action="<?= e(url('/profile/password')) ?>" novalidate data-loading>
        <?= csrf_field() ?>
        <div class="form-field">
          <label class="form-label" for="current_password">Current password</label>
          <input class="input" type="password" id="current_password" name="current_password" autocomplete="current-password" required>
        </div>
        <div class="form-field">
          <label class="form-label" for="new_password">New password</label>
          <input class="input" type="password" id="new_password" name="new_password" autocomplete="new-password" required data-password-input>
          <div class="password-meter" data-password-meter aria-hidden="true">
            <span class="password-meter__bar"></span><span class="password-meter__bar"></span><span class="password-meter__bar"></span><span class="password-meter__bar"></span><span class="password-meter__bar"></span>
          </div>
          <?php if ($e = error_for('new_password')): ?><span class="field-error"><?= e($e) ?></span><?php endif; ?>
        </div>
        <div class="form-field">
          <label class="form-label" for="new_password_confirmation">Confirm new password</label>
          <input class="input" type="password" id="new_password_confirmation" name="new_password_confirmation" autocomplete="new-password" required>
        </div>
        <button type="submit" class="btn btn--primary">Update password</button>
      </form>
    </div>
  </section>
</div>

<section class="card" style="margin-top:var(--sp-5)">
  <div class="card__header"><h2 class="card__title">Personal &amp; company information</h2></div>
  <div class="card__body">
    <form method="post" action="<?= e(url('/profile')) ?>" novalidate data-loading>
      <?= csrf_field() ?>
      <div class="form-grid">
        <div class="form-field">
          <label class="form-label" for="first_name">First name <span class="form-required">*</span></label>
          <input class="input" type="text" id="first_name" name="first_name" value="<?= e(old('first_name', $user['first_name'] ?? '')) ?>" required>
          <?php if ($e = error_for('first_name')): ?><span class="field-error"><?= e($e) ?></span><?php endif; ?>
        </div>
        <div class="form-field">
          <label class="form-label" for="last_name">Last name <span class="form-required">*</span></label>
          <input class="input" type="text" id="last_name" name="last_name" value="<?= e(old('last_name', $user['last_name'] ?? '')) ?>" required>
          <?php if ($e = error_for('last_name')): ?><span class="field-error"><?= e($e) ?></span><?php endif; ?>
        </div>
      </div>
      <div class="form-grid">
        <div class="form-field">
          <label class="form-label" for="email_display">Email address</label>
          <input class="input" type="email" id="email_display" value="<?= e($user['email'] ?? '') ?>" disabled>
          <span class="form-hint">Contact support to change your email address.</span>
        </div>
        <div class="form-field">
          <label class="form-label" for="phone">Phone number</label>
          <input class="input" type="tel" id="phone" name="phone" value="<?= e(old('phone', $user['phone'] ?? '')) ?>">
          <?php if ($e = error_for('phone')): ?><span class="field-error"><?= e($e) ?></span><?php endif; ?>
        </div>
      </div>

      <h3 class="card__title" id="company" style="margin:var(--sp-3) 0">Company information</h3>
      <div class="form-grid">
        <div class="form-field">
          <label class="form-label" for="company_name">Company name</label>
          <input class="input" type="text" id="company_name" name="company_name" value="<?= e(old('company_name', $profile['company_name'] ?? '')) ?>">
        </div>
        <div class="form-field">
          <label class="form-label" for="company_website">Company website</label>
          <input class="input" type="url" id="company_website" name="company_website" value="<?= e(old('company_website', $profile['company_website'] ?? '')) ?>" placeholder="https://">
          <?php if ($e = error_for('company_website')): ?><span class="field-error"><?= e($e) ?></span><?php endif; ?>
        </div>
      </div>
      <div class="form-grid">
        <div class="form-field">
          <label class="form-label" for="industry">Industry</label>
          <input class="input" type="text" id="industry" name="industry" value="<?= e(old('industry', $profile['industry'] ?? '')) ?>">
        </div>
        <div class="form-field">
          <label class="form-label" for="business_address">Business address</label>
          <input class="input" type="text" id="business_address" name="business_address" value="<?= e(old('business_address', $profile['business_address'] ?? '')) ?>">
        </div>
      </div>
      <div class="form-grid form-grid--3">
        <div class="form-field">
          <label class="form-label" for="city">City</label>
          <input class="input" type="text" id="city" name="city" value="<?= e(old('city', $profile['city'] ?? '')) ?>">
        </div>
        <div class="form-field">
          <label class="form-label" for="state">State</label>
          <input class="input" type="text" id="state" name="state" value="<?= e(old('state', $profile['state'] ?? '')) ?>">
        </div>
        <div class="form-field">
          <label class="form-label" for="country">Country</label>
          <input class="input" type="text" id="country" name="country" value="<?= e(old('country', $profile['country'] ?? 'Nigeria')) ?>">
        </div>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn--primary">Save changes</button>
      </div>
    </form>
  </div>
</section>

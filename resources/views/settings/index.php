<?php /** @var array $user, $timezones, $locales */ ?>
<div class="page-header">
  <div>
    <h1 class="page-header__title">Account settings</h1>
    <p class="page-header__desc">Language, timezone and account preferences.</p>
  </div>
</div>

<div class="grid-2" style="align-items:start">
  <section class="card">
    <div class="card__header"><h2 class="card__title">Preferences</h2></div>
    <div class="card__body">
      <form method="post" action="<?= e(url('/settings')) ?>" data-loading>
        <?= csrf_field() ?>
        <div class="form-field">
          <label class="form-label" for="locale">Language</label>
          <select class="select" id="locale" name="locale">
            <?php foreach ($locales as $code => $label): ?>
              <option value="<?= e($code) ?>" <?= ($user['locale'] ?? 'en') === $code ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-field">
          <label class="form-label" for="timezone">Timezone</label>
          <select class="select" id="timezone" name="timezone">
            <?php foreach ($timezones as $tz): ?>
              <option value="<?= e($tz) ?>" <?= ($user['timezone'] ?? APP_TIMEZONE) === $tz ? 'selected' : '' ?>><?= e($tz) ?></option>
            <?php endforeach; ?>
          </select>
          <span class="form-hint">Dates and times across your account use this timezone.</span>
        </div>
        <button type="submit" class="btn btn--primary">Save settings</button>
      </form>
    </div>
  </section>

  <div class="stack">
    <section class="card">
      <div class="card__header"><h2 class="card__title">Quick links</h2></div>
      <div class="card__body">
        <div class="btn-row">
          <a href="<?= e(url('/settings/notifications')) ?>" class="btn btn--secondary btn--sm">Notification preferences</a>
          <a href="<?= e(url('/settings/security')) ?>" class="btn btn--secondary btn--sm">Security</a>
          <a href="<?= e(url('/profile')) ?>" class="btn btn--secondary btn--sm">Profile</a>
        </div>
      </div>
    </section>

    <section class="card" id="danger" style="border-color:#f4c8c4">
      <div class="card__header"><h2 class="card__title" style="color:var(--danger)">Deactivate account</h2></div>
      <div class="card__body">
        <p class="text-muted" style="font-size:var(--fs-sm);margin-top:0">
          Deactivating signs you out and disables access. Financial records required for accounting are retained; your data is not immediately erased.
          Contact MCIT support to restore access.
        </p>
        <form method="post" action="<?= e(url('/settings/deactivate')) ?>" data-confirm="Deactivate your account? You will be signed out." data-loading>
          <?= csrf_field() ?>
          <div class="form-field">
            <label class="form-label" for="deactivate_password">Confirm your password</label>
            <input class="input" type="password" id="deactivate_password" name="password" required autocomplete="current-password">
          </div>
          <div class="form-field">
            <label class="form-label" for="confirm">Type <strong>DEACTIVATE</strong> to confirm</label>
            <input class="input" type="text" id="confirm" name="confirm" required autocomplete="off">
          </div>
          <button type="submit" class="btn btn--danger">Deactivate my account</button>
        </form>
      </div>
    </section>
  </div>
</div>

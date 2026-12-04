<?php /** @var array $prefs */
$items = [
    'email_invoices'         => ['Invoice notifications', 'New invoices and invoice reminders.'],
    'email_payments'         => ['Payment confirmations', 'Receipts and payment confirmations.'],
    'email_projects'         => ['Project updates', 'Progress, stage changes and messages.'],
    'email_support'          => ['Support responses', 'Replies to your support tickets.'],
    'email_domain_renewals'  => ['Domain renewal reminders', 'Before your domains expire.'],
    'email_hosting_renewals' => ['Hosting renewal reminders', 'Before your hosting renews.'],
    'email_security_alerts'  => ['Security alerts', 'Important sign-in and account security alerts. Always on.'],
];
?>
<div class="page-header">
  <div>
    <h1 class="page-header__title">Notification preferences</h1>
    <p class="page-header__desc">Choose which emails MCIT sends you. Security alerts are always enabled for your protection.</p>
  </div>
</div>

<section class="card" style="max-width:760px">
  <div class="card__body">
    <form method="post" action="<?= e(url('/settings/notifications')) ?>" data-loading>
      <?= csrf_field() ?>
      <div class="stack">
        <?php foreach ($items as $key => [$label, $desc]):
            $locked = $key === 'email_security_alerts';
            $checked = $locked || (int) ($prefs[$key] ?? 1) === 1;
        ?>
          <div class="security-item" style="padding:var(--sp-3) 0">
            <div class="security-item__body">
              <div class="security-item__title"><?= e($label) ?></div>
              <div class="security-item__desc"><?= e($desc) ?></div>
            </div>
            <label class="checkbox">
              <input type="checkbox" name="<?= e($key) ?>" value="1" <?= $checked ? 'checked' : '' ?> <?= $locked ? 'disabled' : '' ?>>
              <span><?= $locked ? 'Required' : 'Enabled' ?></span>
            </label>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="form-actions" style="margin-top:var(--sp-4)">
        <button type="submit" class="btn btn--primary">Save preferences</button>
      </div>
    </form>
  </div>
</section>

<?php /** @var array $payment */ ?>
<div class="page-header">
  <div>
    <span class="text-muted" style="font-size:var(--fs-sm);font-weight:600">Payment</span>
    <h1 class="page-header__title"><?= e($payment['reference']) ?></h1>
    <p class="page-header__desc"><?= e(date_fmt($payment['paid_at'] ?: $payment['created_at'])) ?></p>
  </div>
  <div class="page-header__actions"><?= status_badge($payment['status']) ?></div>
</div>

<section class="card" style="max-width:680px">
  <div class="card__body">
    <dl class="dl">
      <dt>Reference</dt><dd><?= e($payment['reference']) ?></dd>
      <dt>Amount</dt><dd><?= e(money($payment['amount'])) ?> <?= e($payment['currency']) ?></dd>
      <dt>Gateway</dt><dd><?= e(ucfirst($payment['gateway'])) ?></dd>
      <dt>Method</dt><dd><?= e($payment['method'] ?? '—') ?></dd>
      <dt>Status</dt><dd><?= status_badge($payment['status']) ?></dd>
      <dt>Created</dt><dd><?= e(datetime_fmt($payment['created_at'])) ?></dd>
      <?php if (!empty($payment['paid_at'])): ?><dt>Paid</dt><dd><?= e(datetime_fmt($payment['paid_at'])) ?></dd><?php endif; ?>
      <?php if (!empty($payment['failure_reason'])): ?><dt>Note</dt><dd><?= e($payment['failure_reason']) ?></dd><?php endif; ?>
    </dl>
    <div style="margin-top:var(--sp-4)" class="btn-row">
      <?php if (!empty($payment['invoice_id'])): ?><a href="<?= e(url('/invoices/' . (int) $payment['invoice_id'])) ?>" class="btn btn--secondary">View invoice</a><?php endif; ?>
      <a href="<?= e(url('/payments')) ?>" class="btn btn--ghost">← All payments</a>
    </div>
  </div>
</section>

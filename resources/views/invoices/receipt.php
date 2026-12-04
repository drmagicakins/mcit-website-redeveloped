<?php /** @var array $invoice, $payment, $items */ ?>
<div class="page-header no-print">
  <div>
    <h1 class="page-header__title">Receipt</h1>
    <p class="page-header__desc">Payment confirmation for <?= e($invoice['invoice_number']) ?></p>
  </div>
  <div class="page-header__actions">
    <a href="<?= e(url('/invoices/' . (int) $invoice['id'])) ?>" class="btn btn--secondary">View invoice</a>
    <button type="button" class="btn btn--secondary" data-print><?= icon('document') ?> Print</button>
  </div>
</div>

<article class="invoice-doc">
  <div class="invoice-doc__top">
    <div>
      <div class="invoice-doc__brand">
        <span class="brand-mark" aria-hidden="true">MC</span>
        <div><div style="font-weight:750;letter-spacing:.04em">MCIT</div><div style="font-size:var(--fs-xs);color:var(--text-muted)">Payment Receipt</div></div>
      </div>
      <div class="invoice-doc__company">
        <strong><?= e(COMPANY_LEGAL_NAME) ?></strong><br><?= e(COMPANY_ADDRESS) ?><br>RC <?= e(COMPANY_RC) ?>
      </div>
    </div>
    <div class="invoice-doc__meta">
      <div class="invoice-doc__label">Receipt for</div>
      <div class="invoice-doc__number"><?= e($invoice['invoice_number']) ?></div>
      <div class="invoice-doc__status"><?= status_badge('successful', 'Paid') ?></div>
    </div>
  </div>

  <div class="invoice-doc__parties">
    <div>
      <div class="invoice-doc__label">Received from</div>
      <div style="font-weight:600"><?= e($invoice['customer_name'] ?: 'Customer') ?></div>
      <div style="font-size:var(--fs-sm);color:#33475b"><?= e($invoice['customer_email'] ?? '') ?></div>
    </div>
    <div>
      <div class="invoice-doc__label">Payment details</div>
      <div style="font-size:var(--fs-sm)">
        Reference: <strong><?= e($payment['reference']) ?></strong><br>
        Method: <?= e($payment['method'] ?? ucfirst($payment['gateway'])) ?><br>
        Date: <?= e(date_fmt($payment['paid_at'])) ?>
      </div>
    </div>
  </div>

  <div class="invoice-doc__totals">
    <div class="invoice-doc__total-row invoice-doc__total-row--grand"><span>Amount paid</span><span><?= e(money($payment['amount'])) ?></span></div>
  </div>

  <div class="invoice-doc__footer">This receipt confirms a successful payment. <?= e(COMPANY_EMAIL) ?></div>
</article>

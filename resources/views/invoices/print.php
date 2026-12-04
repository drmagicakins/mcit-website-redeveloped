<?php
/** @var array $invoice @var array $items */
$balance = (float) $invoice['total'] - (float) $invoice['amount_paid'];
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($invoice['invoice_number']) ?> · MCIT</title>
<link rel="stylesheet" href="<?= e(assets('css/app/tokens.css')) ?>">
<link rel="stylesheet" href="<?= e(assets('css/app/base.css')) ?>">
<link rel="stylesheet" href="<?= e(assets('css/app/components.css')) ?>">
<link rel="stylesheet" href="<?= e(assets('css/app/pages.css')) ?>">
<style>body{background:#fff;padding:24px}.invoice-doc{border:0;box-shadow:none;max-width:820px}</style>
</head>
<body data-print-on-load>
<article class="invoice-doc">
  <div class="invoice-doc__top">
    <div>
      <div class="invoice-doc__brand">
        <span class="brand-mark" aria-hidden="true">MC</span>
        <div><div style="font-weight:750;letter-spacing:.04em">MCIT</div><div style="font-size:.72rem;color:#52677D">Client Area</div></div>
      </div>
      <div class="invoice-doc__company">
        <strong><?= e(COMPANY_LEGAL_NAME) ?></strong><br>
        <?= e(COMPANY_ADDRESS) ?><br>
        RC <?= e(COMPANY_RC) ?> · <?= e(COMPANY_EMAIL) ?><br>
        <?= e(COMPANY_PHONE_1) ?>
      </div>
    </div>
    <div class="invoice-doc__meta">
      <div class="invoice-doc__label">Invoice</div>
      <div class="invoice-doc__number"><?= e($invoice['invoice_number']) ?></div>
      <?php $label = App\Support\Status::label($invoice['status']); ?>
      <div class="invoice-doc__status"><span class="badge badge--<?= e(App\Support\Status::tone($invoice['status'])) ?>"><?= e($label) ?></span></div>
      <div style="margin-top:12px;font-size:.85rem">
        <div>Issued: <?= e(date_fmt($invoice['issued_at'])) ?></div>
        <div>Due: <?= e(date_fmt($invoice['due_at'])) ?></div>
      </div>
    </div>
  </div>

  <div class="invoice-doc__parties">
    <div>
      <div class="invoice-doc__label">Billed to</div>
      <div style="font-weight:600"><?= e($invoice['customer_name'] ?: 'Customer') ?></div>
      <div style="font-size:.85rem;color:#33475b"><?= e($invoice['customer_email'] ?? '') ?></div>
      <?php if (!empty($invoice['customer_address'])): ?><div style="font-size:.85rem;color:#33475b"><?= e($invoice['customer_address']) ?></div><?php endif; ?>
    </div>
    <div>
      <div class="invoice-doc__label">Summary</div>
      <div style="font-size:.85rem">Paid: <strong><?= e(money($invoice['amount_paid'])) ?></strong><br>Balance: <strong><?= e(money(max(0, $balance))) ?></strong></div>
    </div>
  </div>

  <table class="invoice-doc__table">
    <thead><tr><th>Description</th><th style="text-align:center">Qty</th><th style="text-align:right">Unit</th><th style="text-align:right">Amount</th></tr></thead>
    <tbody>
      <?php foreach ($items as $it): ?>
        <tr>
          <td><?= e($it['description']) ?></td>
          <td style="text-align:center"><?= rtrim(rtrim(number_format((float) $it['quantity'], 2), '0'), '.') ?></td>
          <td style="text-align:right"><?= e(money($it['unit_price'])) ?></td>
          <td style="text-align:right"><?= e(money($it['line_total'])) ?></td>
        </tr>
      <?php endforeach; ?>
      <?php if ($items === []): ?>
        <tr><td><?= e($invoice['description']) ?></td><td style="text-align:center">1</td><td style="text-align:right"><?= e(money($invoice['subtotal'])) ?></td><td style="text-align:right"><?= e(money($invoice['subtotal'])) ?></td></tr>
      <?php endif; ?>
    </tbody>
  </table>

  <div class="invoice-doc__totals">
    <div class="invoice-doc__total-row"><span>Subtotal</span><span><?= e(money($invoice['subtotal'])) ?></span></div>
    <?php if ((float) $invoice['discount'] > 0): ?><div class="invoice-doc__total-row"><span>Discount</span><span>−<?= e(money($invoice['discount'])) ?></span></div><?php endif; ?>
    <?php if ((float) $invoice['tax'] > 0): ?><div class="invoice-doc__total-row"><span>Tax</span><span><?= e(money($invoice['tax'])) ?></span></div><?php endif; ?>
    <div class="invoice-doc__total-row invoice-doc__total-row--grand"><span>Total</span><span><?= e(money($invoice['total'])) ?></span></div>
  </div>

  <div class="invoice-doc__footer">Thank you for your business · <?= e(COMPANY_LEGAL_NAME) ?> · RC <?= e(COMPANY_RC) ?></div>
</article>
</body>
</html>

<?php /** @var array $invoice, $items, $payments */
$payable = in_array($invoice['status'], ['pending', 'overdue'], true);
$balance = (float) $invoice['total'] - (float) $invoice['amount_paid'];
$gateways = \App\Providers\Payment\PaymentGatewayFactory::available();
?>
<div class="page-header no-print">
  <div>
    <h1 class="page-header__title"><?= e($invoice['invoice_number']) ?></h1>
    <p class="page-header__desc"><?= e($invoice['description']) ?></p>
  </div>
  <div class="page-header__actions">
    <a href="<?= e(url('/invoices/' . (int) $invoice['id'] . '/pdf')) ?>" target="_blank" rel="noopener" class="btn btn--secondary"><?= icon('download') ?> Download</a>
    <button type="button" class="btn btn--secondary" data-print><?= icon('document') ?> Print</button>
    <?php if ($payable): ?><a href="#pay" class="btn btn--primary"><?= icon('billing') ?> Pay now</a><?php endif; ?>
  </div>
</div>

<article class="invoice-doc">
  <div class="invoice-doc__top">
    <div>
      <div class="invoice-doc__brand">
        <span class="brand-mark" aria-hidden="true">MC</span>
        <div>
          <div style="font-weight:750;letter-spacing:.04em">MCIT</div>
          <div style="font-size:var(--fs-xs);color:var(--text-muted)">Client Area</div>
        </div>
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
      <div class="invoice-doc__status"><?= status_badge($invoice['status']) ?></div>
      <div style="margin-top:var(--sp-3);font-size:var(--fs-sm)">
        <div><span class="text-muted">Issued:</span> <?= e(date_fmt($invoice['issued_at'])) ?></div>
        <div><span class="text-muted">Due:</span> <?= e(date_fmt($invoice['due_at'])) ?></div>
      </div>
    </div>
  </div>

  <div class="invoice-doc__parties">
    <div>
      <div class="invoice-doc__label">Billed to</div>
      <div style="font-weight:600"><?= e($invoice['customer_name'] ?: 'Customer') ?></div>
      <div style="font-size:var(--fs-sm);color:#33475b"><?= e($invoice['customer_email'] ?? '') ?></div>
      <?php if (!empty($invoice['customer_address'])): ?><div style="font-size:var(--fs-sm);color:#33475b"><?= e($invoice['customer_address']) ?></div><?php endif; ?>
    </div>
    <div>
      <div class="invoice-doc__label">Payment status</div>
      <div style="font-size:var(--fs-sm)">
        Paid to date: <strong><?= e(money($invoice['amount_paid'])) ?></strong><br>
        Balance: <strong><?= e(money($balance)) ?></strong>
      </div>
    </div>
  </div>

  <table class="invoice-doc__table">
    <thead><tr><th>Description</th><th style="text-align:center">Qty</th><th style="text-align:right">Unit price</th><th style="text-align:right">Amount</th></tr></thead>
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
    <?php if ((float) $invoice['amount_paid'] > 0): ?><div class="invoice-doc__total-row"><span>Amount paid</span><span><?= e(money($invoice['amount_paid'])) ?></span></div><?php endif; ?>
    <?php if ($balance > 0 && $payable): ?><div class="invoice-doc__total-row"><strong>Balance due</strong><span><strong><?= e(money($balance)) ?></strong></span></div><?php endif; ?>
  </div>

  <?php if (!empty($invoice['notes'])): ?>
    <div class="invoice-doc__notes"><?= nl2p($invoice['notes']) ?></div>
  <?php endif; ?>

  <?php if ($payments !== []): ?>
    <h3 style="margin-top:var(--sp-6);font-size:var(--fs-md)">Payment history</h3>
    <table class="invoice-doc__table">
      <thead><tr><th>Date</th><th>Reference</th><th>Method</th><th style="text-align:right">Amount</th></tr></thead>
      <tbody>
        <?php foreach ($payments as $p): ?>
          <tr>
            <td><?= e(date_fmt($p['paid_at'])) ?></td>
            <td><?= e($p['reference']) ?></td>
            <td><?= e($p['method'] ?? ucfirst($p['gateway'])) ?></td>
            <td style="text-align:right"><?= e(money($p['amount'])) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>

  <div class="invoice-doc__footer">
    Thank you for your business. <?= e(COMPANY_LEGAL_NAME) ?> · <?= e(COMPANY_EMAIL) ?> · <?= e(COMPANY_PHONE_1) ?>
  </div>
</article>

<?php if ($payable): ?>
  <section class="card no-print" id="pay" style="max-width:900px;margin:var(--sp-5) auto 0">
    <div class="card__header"><h2 class="card__title">Pay this invoice</h2></div>
    <div class="card__body">
      <?php if ($gateways === []): ?>
        <div class="alert alert--info">
          <span class="alert__icon" aria-hidden="true">i</span>
          <div class="alert__body">Online payment is being set up. Please contact MCIT support to complete payment for this invoice
            (<?= e(COMPANY_EMAIL) ?> · <?= e(COMPANY_PHONE_1) ?>).</div>
        </div>
      <?php else: ?>
        <p class="text-muted" style="font-size:var(--fs-sm);margin-top:0">Amount due: <strong><?= e(money($balance)) ?></strong>. You'll be redirected to a secure payment page.</p>
        <form method="post" action="<?= e(url('/invoices/' . (int) $invoice['id'] . '/pay')) ?>" data-loading>
          <?= csrf_field() ?>
          <?php if (count($gateways) > 1): ?>
            <div class="form-field" style="max-width:280px">
              <label class="form-label" for="gateway">Payment method</label>
              <select class="select" id="gateway" name="gateway">
                <?php foreach ($gateways as $g): ?><option value="<?= e($g) ?>"><?= e(ucfirst($g)) ?></option><?php endforeach; ?>
              </select>
            </div>
          <?php else: ?>
            <input type="hidden" name="gateway" value="<?= e($gateways[0]) ?>">
          <?php endif; ?>
          <button type="submit" class="btn btn--primary btn--lg">Pay <?= e(money($balance)) ?> securely</button>
        </form>
      <?php endif; ?>
    </div>
  </section>
<?php endif; ?>

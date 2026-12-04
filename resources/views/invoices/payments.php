<?php /** @var array $payments, $counts */ ?>
<div class="page-header">
  <div>
    <h1 class="page-header__title">Payments</h1>
    <p class="page-header__desc">Every payment made to MCIT from this account.</p>
  </div>
</div>

<?php if ($payments === []): ?>
  <div class="card"><div class="empty-state"><div class="empty-state__icon"><?= icon('payment') ?></div><div class="empty-state__title">No payments yet.</div><div class="empty-state__text">Once you pay an invoice, the payment history appears here.</div><a href="<?= e(url('/invoices')) ?>" class="btn btn--primary">View invoices</a></div></div>
<?php else: ?>
  <section class="card"><div class="table-wrap"><table class="table table--responsive">
    <thead><tr><th>Date</th><th>Reference</th><th>Invoice</th><th>Method</th><th class="num">Amount</th><th>Status</th><th></th></tr></thead>
    <tbody>
      <?php foreach ($payments as $p): ?>
        <tr>
          <td data-label="Date" class="nowrap"><?= e(date_fmt($p['paid_at'] ?: $p['created_at'])) ?></td>
          <td data-label="Reference" class="cell-strong"><?= e($p['reference']) ?></td>
          <td data-label="Invoice"><?= e($p['invoice_number'] ?? '—') ?></td>
          <td data-label="Method"><?= e($p['method'] ?? ucfirst($p['gateway'])) ?></td>
          <td data-label="Amount" class="num"><?= e(money($p['amount'])) ?></td>
          <td data-label="Status"><?= status_badge($p['status']) ?></td>
          <td data-label=""><a class="btn btn--ghost btn--sm" href="<?= e(url('/payments/' . (int) $p['id'])) ?>">View</a></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table></div></section>
<?php endif; ?>

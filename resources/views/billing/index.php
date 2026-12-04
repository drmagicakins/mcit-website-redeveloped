<?php
/** @var array $overview, $invoices, $payments, $subscriptions @var string $tab */
$tabs = [
    'invoices'      => 'Invoices',
    'payments'      => 'Payments',
    'subscriptions' => 'Subscriptions',
    'receipts'      => 'Receipts',
];
?>
<div class="page-header">
  <div>
    <h1 class="page-header__title">Billing</h1>
    <p class="page-header__desc">Invoices, payments and upcoming renewals.</p>
  </div>
  <div class="page-header__actions">
    <a href="<?= e(url('/renewals')) ?>" class="btn btn--secondary">Renewals</a>
  </div>
</div>

<div class="stat-grid" style="grid-template-columns:repeat(3,minmax(0,1fr))">
  <div class="stat <?= $overview['outstanding'] > 0 ? 'stat--attention' : '' ?>">
    <div class="stat__top"><span class="stat__label">Outstanding</span><span class="stat__icon"><?= icon('billing') ?></span></div>
    <span class="stat__value" style="font-size:1.5rem"><?= e(money($overview['outstanding'])) ?></span>
  </div>
  <div class="stat stat--success">
    <div class="stat__top"><span class="stat__label">Paid this year</span><span class="stat__icon"><?= icon('payment') ?></span></div>
    <span class="stat__value" style="font-size:1.5rem"><?= e(money($overview['paid_year'])) ?></span>
  </div>
  <div class="stat">
    <div class="stat__top"><span class="stat__label">Next renewal</span><span class="stat__icon"><?= icon('calendar') ?></span></div>
    <span class="stat__value" style="font-size:1.5rem"><?= e($overview['next_renewal'] ? date_fmt($overview['next_renewal']) : '—') ?></span>
  </div>
</div>

<div class="tabs">
  <div class="tabs__list" aria-label="Billing sections">
    <?php foreach ($tabs as $key => $label): ?>
      <a class="tab-link" href="<?= e(url('/billing?tab=' . $key)) ?>" <?= $tab === $key ? 'aria-current="page"' : '' ?>><?= e($label) ?></a>
    <?php endforeach; ?>
  </div>
</div>

<?php if ($tab === 'invoices'): ?>
  <?php if ($invoices === []): ?>
    <div class="card"><div class="empty-state"><div class="empty-state__icon"><?= icon('invoice') ?></div><div class="empty-state__title">No invoices yet.</div><div class="empty-state__text">Your invoices will appear here once you purchase an MCIT service.</div><a href="<?= e(url('/services/catalogue')) ?>" class="btn btn--primary">Browse services</a></div></div>
  <?php else: ?>
    <section class="card"><div class="table-wrap"><table class="table table--responsive">
      <thead><tr><th>Invoice</th><th>Description</th><th>Date</th><th class="num">Amount</th><th>Status</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($invoices as $i): ?>
          <tr>
            <td data-label="Invoice" class="cell-strong"><?= e($i['invoice_number']) ?></td>
            <td data-label="Description"><?= e($i['description']) ?></td>
            <td data-label="Date" class="nowrap"><?= e(date_fmt($i['issued_at'])) ?></td>
            <td data-label="Amount" class="num"><?= e(money($i['total'])) ?></td>
            <td data-label="Status"><?= status_badge($i['status']) ?></td>
            <td data-label=""><a class="btn btn--ghost btn--sm" href="<?= e(url('/invoices/' . (int) $i['id'])) ?>">View</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table></div></section>
  <?php endif; ?>

<?php elseif ($tab === 'payments'): ?>
  <?php if ($payments === []): ?>
    <div class="card"><div class="empty-state"><div class="empty-state__icon"><?= icon('payment') ?></div><div class="empty-state__title">No payments recorded.</div></div></div>
  <?php else: ?>
    <section class="card"><div class="table-wrap"><table class="table table--responsive">
      <thead><tr><th>Date</th><th>Reference</th><th>Invoice</th><th>Method</th><th class="num">Amount</th><th>Status</th></tr></thead>
      <tbody>
        <?php foreach ($payments as $p): ?>
          <tr>
            <td data-label="Date" class="nowrap"><?= e(date_fmt($p['paid_at'] ?: $p['created_at'])) ?></td>
            <td data-label="Reference" class="cell-strong"><?= e($p['reference']) ?></td>
            <td data-label="Invoice"><?= e($p['invoice_number'] ?? '—') ?></td>
            <td data-label="Method"><?= e($p['method'] ?? ucfirst($p['gateway'])) ?></td>
            <td data-label="Amount" class="num"><?= e(money($p['amount'])) ?></td>
            <td data-label="Status"><?= status_badge($p['status']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table></div></section>
  <?php endif; ?>

<?php elseif ($tab === 'subscriptions'): ?>
  <?php if ($subscriptions === []): ?>
    <div class="card"><div class="empty-state"><div class="empty-state__icon"><?= icon('repeat') ?></div><div class="empty-state__title">No active subscriptions.</div></div></div>
  <?php else: ?>
    <section class="card"><div class="table-wrap"><table class="table table--responsive">
      <thead><tr><th>Subscription</th><th>Cycle</th><th class="num">Amount</th><th>Next renewal</th><th>Status</th></tr></thead>
      <tbody>
        <?php foreach ($subscriptions as $s): ?>
          <tr>
            <td data-label="Subscription" class="cell-strong"><?= e($s['label']) ?></td>
            <td data-label="Cycle"><?= e(ucfirst($s['billing_cycle'])) ?></td>
            <td data-label="Amount" class="num"><?= e(money($s['amount'])) ?></td>
            <td data-label="Next renewal" class="nowrap"><?= e(date_fmt($s['next_renewal_at'])) ?></td>
            <td data-label="Status"><?= status_badge($s['status']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table></div></section>
  <?php endif; ?>

<?php else: /* receipts */ ?>
  <?php $paid = array_values(array_filter($invoices, fn ($i) => $i['status'] === 'paid')); ?>
  <?php if ($paid === []): ?>
    <div class="card"><div class="empty-state"><div class="empty-state__icon"><?= icon('document') ?></div><div class="empty-state__title">No receipts yet.</div><div class="empty-state__text">Receipts appear here once an invoice is paid.</div></div></div>
  <?php else: ?>
    <section class="card">
      <?php foreach ($paid as $i): ?>
        <div class="list-row">
          <div class="list-row__main">
            <div class="list-row__title"><?= e($i['invoice_number']) ?> · <?= e($i['description']) ?></div>
            <div class="list-row__meta">Paid <?= e(date_fmt($i['paid_at'])) ?> · <?= e(money($i['total'])) ?></div>
          </div>
          <a class="btn btn--secondary btn--sm" href="<?= e(url('/invoices/' . (int) $i['id'] . '/receipt')) ?>">Receipt</a>
        </div>
      <?php endforeach; ?>
    </section>
  <?php endif; ?>
<?php endif; ?>

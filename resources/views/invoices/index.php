<?php /** @var array $invoices, $counts @var string $status, $search */
$tabs = ['', 'pending', 'overdue', 'paid', 'draft', 'cancelled'];
?>
<div class="page-header">
  <div>
    <h1 class="page-header__title">Invoices</h1>
    <p class="page-header__desc"><?= (int) ($counts['outstanding'] > 0 ? ($counts['by_status']['pending'] ?? 0) + ($counts['by_status']['overdue'] ?? 0) : 0) ?> open · <?= e(money($counts['outstanding'])) ?> outstanding</p>
  </div>
</div>

<div class="tabs" style="margin-bottom:var(--sp-4)">
  <div class="tabs__list" aria-label="Filter invoices">
    <?php foreach ($tabs as $t): ?>
      <a class="tab-link" href="<?= e(url('/invoices' . ($t !== '' ? '?status=' . $t : ''))) ?>" <?= $status === $t ? 'aria-current="page"' : '' ?>>
        <?= $t === '' ? 'All' : e(status_label($t)) ?>
      </a>
    <?php endforeach; ?>
  </div>
</div>

<form class="row" method="get" action="<?= e(url('/invoices')) ?>" style="margin-bottom:var(--sp-4)">
  <?php if ($status !== ''): ?><input type="hidden" name="status" value="<?= e($status) ?>"><?php endif; ?>
  <input class="input" type="search" name="q" value="<?= e($search) ?>" placeholder="Search invoices…" style="max-width:320px" aria-label="Search invoices">
  <button class="btn btn--secondary" type="submit">Search</button>
</form>

<?php if ($invoices === []): ?>
  <div class="card"><div class="empty-state"><div class="empty-state__icon"><?= icon('invoice') ?></div><div class="empty-state__title">No invoices found.</div><div class="empty-state__text">Your invoices will appear here once you purchase an MCIT service.</div></div></div>
<?php else: ?>
  <section class="card"><div class="table-wrap"><table class="table table--responsive">
    <thead><tr><th>Invoice</th><th>Description</th><th>Date</th><th>Due date</th><th class="num">Amount</th><th>Status</th><th></th></tr></thead>
    <tbody>
      <?php foreach ($invoices as $i): ?>
        <tr>
          <td data-label="Invoice" class="cell-strong"><?= e($i['invoice_number']) ?></td>
          <td data-label="Description"><?= e($i['description']) ?></td>
          <td data-label="Date" class="nowrap"><?= e(date_fmt($i['issued_at'])) ?></td>
          <td data-label="Due date" class="nowrap"><?= e(date_fmt($i['due_at'])) ?></td>
          <td data-label="Amount" class="num"><?= e(money($i['total'])) ?></td>
          <td data-label="Status"><?= status_badge($i['status']) ?></td>
          <td data-label="">
            <div class="btn-row">
              <a class="btn btn--ghost btn--sm" href="<?= e(url('/invoices/' . (int) $i['id'])) ?>">View</a>
              <?php if (in_array($i['status'], ['pending', 'overdue'], true)): ?>
                <a class="btn btn--primary btn--sm" href="<?= e(url('/invoices/' . (int) $i['id'] . '?pay=1#pay')) ?>">Pay</a>
              <?php endif; ?>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table></div></section>
<?php endif; ?>

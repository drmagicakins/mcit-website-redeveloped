<?php /** @var array $renewals */ ?>
<div class="page-header">
  <div>
    <h1 class="page-header__title">Renewals</h1>
    <p class="page-header__desc">Services approaching their renewal date. Renew early to avoid downtime.</p>
  </div>
</div>

<?php if ($renewals === []): ?>
  <div class="card"><div class="empty-state"><div class="empty-state__icon"><?= icon('calendar') ?></div><div class="empty-state__title">Nothing due for renewal.</div><div class="empty-state__text">You'll see upcoming renewals here.</div></div></div>
<?php else: ?>
  <section class="card"><div class="table-wrap"><table class="table table--responsive">
    <thead><tr><th>Item</th><th>Type</th><th>Renews on</th><th class="num">Amount</th><th>Status</th></tr></thead>
    <tbody>
      <?php foreach ($renewals as $r):
          $days = (int) ceil((strtotime((string) $r['next_renewal_at']) - time()) / 86400);
      ?>
        <tr>
          <td data-label="Item" class="cell-strong"><?= e($r['label']) ?></td>
          <td data-label="Type"><?= e($r['subscription_type']) ?></td>
          <td data-label="Renews on" class="nowrap">
            <?= e(date_fmt($r['next_renewal_at'])) ?>
            <?php if ($days <= 14): ?><span class="badge badge--warning" style="margin-left:6px"><?= $days <= 0 ? 'Due now' : 'in ' . $days . 'd' ?></span><?php endif; ?>
          </td>
          <td data-label="Amount" class="num"><?= e(money($r['amount'])) ?></td>
          <td data-label="Status"><?= status_badge($r['status']) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table></div></section>
<?php endif; ?>

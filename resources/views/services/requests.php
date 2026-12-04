<?php /** @var array $requests */ ?>
<div class="page-header">
  <div>
    <h1 class="page-header__title">Service requests</h1>
    <p class="page-header__desc">Track the quotes and progress of services you've asked us to build.</p>
  </div>
  <div class="page-header__actions">
    <a href="<?= e(url('/services/request')) ?>" class="btn btn--primary">New request</a>
  </div>
</div>

<?php if ($requests === []): ?>
  <div class="card">
    <div class="empty-state">
      <div class="empty-state__icon"><?= icon('message') ?></div>
      <div class="empty-state__title">No service requests yet.</div>
      <div class="empty-state__text">Tell us what you need and we'll prepare a quote.</div>
      <a href="<?= e(url('/services/request')) ?>" class="btn btn--primary">Request a service</a>
    </div>
  </div>
<?php else: ?>
  <section class="card">
    <div class="table-wrap">
      <table class="table table--responsive">
        <thead>
          <tr><th>Request</th><th>Title</th><th>Category</th><th>Submitted</th><th class="num">Quote</th><th>Status</th><th></th></tr>
        </thead>
        <tbody>
          <?php foreach ($requests as $r): ?>
            <tr>
              <td data-label="Request" class="cell-strong"><?= e($r['request_code']) ?></td>
              <td data-label="Title"><?= e($r['title']) ?></td>
              <td data-label="Category"><?= e($r['category_name'] ?? '—') ?></td>
              <td data-label="Submitted" class="nowrap"><?= e(date_fmt($r['created_at'])) ?></td>
              <td data-label="Quote" class="num"><?= $r['quote_amount'] !== null ? e(money($r['quote_amount'])) : '—' ?></td>
              <td data-label="Status"><?= status_badge($r['status']) ?></td>
              <td data-label=""><a class="btn btn--ghost btn--sm" href="<?= e(url('/service-requests/' . (int) $r['id'])) ?>">View</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
<?php endif; ?>

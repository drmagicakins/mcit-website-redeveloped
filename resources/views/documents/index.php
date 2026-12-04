<?php /** @var array $documents, $categories @var string $category */ ?>
<div class="page-header">
  <div>
    <h1 class="page-header__title">Documents</h1>
    <p class="page-header__desc">Contracts, quotations, invoices, receipts, project documents and reports.</p>
  </div>
</div>

<?php if ($categories !== []): ?>
  <div class="tabs" style="margin-bottom:var(--sp-4)">
    <div class="tabs__list" aria-label="Filter documents">
      <a class="tab-link" href="<?= e(url('/documents')) ?>" <?= $category === '' ? 'aria-current="page"' : '' ?>>All</a>
      <?php foreach ($categories as $cat => $count): ?>
        <a class="tab-link" href="<?= e(url('/documents?category=' . urlencode((string) $cat))) ?>" <?= $category === $cat ? 'aria-current="page"' : '' ?>>
          <?= e(ucfirst((string) $cat)) ?> <span class="tab-link__count"><?= (int) $count ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
<?php endif; ?>

<?php if ($documents === []): ?>
  <div class="card"><div class="empty-state"><div class="empty-state__icon"><?= icon('document') ?></div><div class="empty-state__title">No documents yet.</div><div class="empty-state__text">Documents MCIT shares with you — contracts, reports and more — will appear here.</div></div></div>
<?php else: ?>
  <section class="card"><div class="table-wrap"><table class="table table--responsive">
    <thead><tr><th>Document</th><th>Category</th><th>Date</th><th class="num">Size</th><th></th></tr></thead>
    <tbody>
      <?php foreach ($documents as $d): ?>
        <tr>
          <td data-label="Document" class="cell-strong"><?= e($d['title']) ?></td>
          <td data-label="Category"><?= e(ucfirst((string) $d['category'])) ?></td>
          <td data-label="Date" class="nowrap"><?= e(date_fmt($d['created_at'])) ?></td>
          <td data-label="Size" class="num"><?= e(human_bytes((int) $d['file_size'])) ?></td>
          <td data-label=""><a class="btn btn--ghost btn--sm" href="<?= e(url('/download/document/' . (int) $d['id'])) ?>"><?= icon('download') ?> Download</a></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table></div></section>
<?php endif; ?>

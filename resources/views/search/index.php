<?php /** @var string $query @var array $groups */ ?>
<div class="page-header">
  <div>
    <h1 class="page-header__title">Search</h1>
    <p class="page-header__desc">Find anything in your account — services, projects, invoices, domains, tickets and documents.</p>
  </div>
</div>

<form class="row" method="get" action="<?= e(url('/search')) ?>" style="margin-bottom:var(--sp-6)">
  <input class="input" type="search" name="q" value="<?= e($query) ?>" placeholder="Search your account…"
         style="max-width:420px" aria-label="Search your account" autofocus>
  <button class="btn btn--primary" type="submit">Search</button>
</form>

<?php if ($query === ''): ?>
  <div class="card"><div class="empty-state"><div class="empty-state__icon"><?= icon('search') ?></div><div class="empty-state__title">Search your account.</div><div class="empty-state__text">Type a keyword above to find invoices, projects, tickets and more.</div></div></div>
<?php elseif ($groups === []): ?>
  <div class="card"><div class="empty-state"><div class="empty-state__icon"><?= icon('search') ?></div><div class="empty-state__title">No results for "<?= e($query) ?>".</div><div class="empty-state__text">Try a different keyword, or contact support if you need help finding something.</div></div></div>
<?php else: ?>
  <?php foreach ($groups as $key => $group): ?>
    <div class="search-group">
      <div class="search-group__title"><?= e($group['label']) ?></div>
      <?php foreach ($group['items'] as $item): ?>
        <a class="search-result" href="<?= e(url($item['href'])) ?>">
          <div class="search-result__title"><?= e($item['title']) ?></div>
          <div class="search-result__meta"><?= e($item['meta']) ?></div>
        </a>
      <?php endforeach; ?>
    </div>
  <?php endforeach; ?>
<?php endif; ?>

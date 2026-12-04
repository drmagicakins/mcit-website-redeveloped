<?php /** @var array $byCategory */ ?>
<div class="page-header">
  <div>
    <h1 class="page-header__title">Knowledge base</h1>
    <p class="page-header__desc">Answers to common questions about your MCIT services.</p>
  </div>
  <div class="page-header__actions">
    <a href="<?= e(url('/support/new')) ?>" class="btn btn--primary">Contact support</a>
  </div>
</div>

<?php if ($byCategory === []): ?>
  <div class="card"><div class="empty-state"><div class="empty-state__icon"><?= icon('book') ?></div><div class="empty-state__title">Articles are on the way.</div><div class="empty-state__text">In the meantime, our team is happy to help.</div><a href="<?= e(url('/support/new')) ?>" class="btn btn--primary">Contact support</a></div></div>
<?php else: ?>
  <div class="grid-2">
    <?php foreach ($byCategory as $category => $articles): ?>
      <section class="card">
        <div class="card__header"><h2 class="card__title"><?= e(ucfirst((string) $category)) ?></h2></div>
        <div class="card__body">
          <div class="stack">
            <?php foreach ($articles as $a): ?>
              <div class="search-result">
                <div class="search-result__title"><?= e($a['title']) ?></div>
                <div class="search-result__meta"><?= e($a['excerpt']) ?></div>
                <details style="margin-top:8px">
                  <summary style="cursor:pointer;font-size:var(--fs-sm);color:var(--blue);font-weight:600">Read more</summary>
                  <div style="margin-top:8px;font-size:var(--fs-sm);color:#33475b;line-height:1.6"><?= nl2p(strip_tags((string) $a['body'])) ?></div>
                </details>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </section>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php /** @var array $req @var array $items @var array $files */ ?>
<div class="page-header">
  <div>
    <span class="text-muted" style="font-size:var(--fs-sm);font-weight:600"><?= e($req['request_code']) ?></span>
    <h1 class="page-header__title"><?= e($req['title']) ?></h1>
    <p class="page-header__desc"><?= e($req['category_name'] ?? 'Service request') ?> · submitted <?= e(date_fmt($req['created_at'])) ?></p>
  </div>
  <div class="page-header__actions"><?= status_badge($req['status']) ?></div>
</div>

<div class="grid-2">
  <section class="card">
    <div class="card__header"><h2 class="card__title">Details</h2></div>
    <div class="card__body">
      <dl class="dl">
        <dt>Category</dt><dd><?= e($req['category_name'] ?? '—') ?></dd>
        <dt>Estimated budget</dt><dd><?= $req['estimated_budget'] !== null ? e(money($req['estimated_budget'])) : '—' ?></dd>
        <dt>Preferred deadline</dt><dd><?= e(date_fmt($req['preferred_deadline'])) ?></dd>
        <dt>Submitted</dt><dd><?= e(datetime_fmt($req['created_at'])) ?></dd>
      </dl>
      <h3 class="card__title" style="margin-top:var(--sp-5)">Description</h3>
      <div style="font-size:var(--fs-sm);color:#33475b;line-height:1.65"><?= nl2p($req['description']) ?></div>

      <?php if ($items !== []): ?>
        <h3 class="card__title" style="margin-top:var(--sp-5)">Line items</h3>
        <div class="table-wrap">
          <table class="table">
            <thead><tr><th>Description</th><th class="num">Qty</th><th class="num">Unit price</th><th class="num">Total</th></tr></thead>
            <tbody>
              <?php foreach ($items as $it): ?>
                <tr>
                  <td><?= e($it['description']) ?></td>
                  <td class="num"><?= (int) $it['quantity'] ?></td>
                  <td class="num"><?= e(money($it['unit_price'])) ?></td>
                  <td class="num"><?= e(money((float) $it['quantity'] * (float) $it['unit_price'])) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <div class="stack">
    <?php if ($req['status'] === 'quoted'): ?>
      <section class="card">
        <div class="card__header"><h2 class="card__title">Your quote</h2></div>
        <div class="card__body">
          <div class="stat__value" style="font-size:1.6rem"><?= e(money($req['quote_amount'])) ?></div>
          <?php if (!empty($req['quote_notes'])): ?><p class="text-muted" style="font-size:var(--fs-sm)"><?= nl2p($req['quote_notes']) ?></p><?php endif; ?>
          <form method="post" action="<?= e(url('/service-requests/' . (int) $req['id'] . '/approve')) ?>" data-confirm="Approve this quote? We'll prepare an invoice next.">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn--primary btn--block"><?= icon('check') ?> Approve quote</button>
          </form>
          <p class="text-muted" style="font-size:var(--fs-xs);margin-top:var(--sp-3)">Approve to move forward. An invoice will be generated for your review.</p>
        </div>
      </section>
    <?php endif; ?>

    <section class="card">
      <div class="card__header"><h2 class="card__title">Attachments</h2></div>
      <div class="card__body">
        <?php if ($files === []): ?>
          <p class="text-muted" style="font-size:var(--fs-sm);margin:0">No files were attached to this request.</p>
        <?php else: ?>
          <div class="activity-feed">
            <?php foreach ($files as $f): ?>
              <div class="activity-item" style="align-items:center">
                <span class="activity-item__dot"></span>
                <div style="flex:1;min-width:0">
                  <div style="font-size:var(--fs-sm);font-weight:550;overflow:hidden;text-overflow:ellipsis"><?= e($f['original_name']) ?></div>
                  <div class="text-muted" style="font-size:var(--fs-xs)"><?= e(human_bytes((int) $f['file_size'])) ?></div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </section>

    <a href="<?= e(url('/service-requests')) ?>" class="btn btn--ghost">← All requests</a>
  </div>
</div>

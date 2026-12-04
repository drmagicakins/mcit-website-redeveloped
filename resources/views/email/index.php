<?php /** @var array $services */ ?>
<div class="page-header">
  <div>
    <h1 class="page-header__title">Email services</h1>
    <p class="page-header__desc">Business mailboxes on your domains. Mailbox passwords are never shown here.</p>
  </div>
</div>

<?php if ($services === []): ?>
  <div class="card"><div class="empty-state"><div class="empty-state__icon"><?= icon('mail') ?></div><div class="empty-state__title">No email services yet.</div><div class="empty-state__text">Business email is available with hosting plans or as a standalone service.</div><a href="<?= e(url('/services/catalogue')) ?>" class="btn btn--primary">Browse services</a></div></div>
<?php else: ?>
  <div class="stack">
    <?php foreach ($services as $s): ?>
      <section class="card">
        <div class="card__header">
          <div>
            <h2 class="card__title"><?= e($s['service_name']) ?></h2>
            <p class="card__subtitle"><?= e($s['domain_name']) ?> · renews <?= e(date_fmt($s['renews_at'])) ?></p>
          </div>
          <div class="row"><?= status_badge($s['status']) ?>
            <a href="<?= e(url('/email-services/' . (int) $s['id'])) ?>" class="btn btn--secondary btn--sm">Manage</a>
          </div>
        </div>
        <?php if ($s['accounts'] === []): ?>
          <div class="card__body"><p class="text-muted" style="font-size:var(--fs-sm);margin:0">No mailboxes in this service yet.</p></div>
        <?php else: ?>
          <div class="table-wrap"><table class="table table--responsive">
            <thead><tr><th>Mailbox</th><th>Display name</th><th class="num">Quota</th><th>Status</th></tr></thead>
            <tbody>
              <?php foreach ($s['accounts'] as $a): ?>
                <tr>
                  <td data-label="Mailbox" class="cell-strong"><?= e($a['email_address']) ?></td>
                  <td data-label="Display name"><?= e($a['display_name'] ?? '—') ?></td>
                  <td data-label="Quota" class="num"><?= e(human_bytes((int) $a['used_mb'] * 1048576)) ?> / <?= e(human_bytes((int) $a['quota_mb'] * 1048576)) ?></td>
                  <td data-label="Status"><?= status_badge($a['status']) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table></div>
        <?php endif; ?>
      </section>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

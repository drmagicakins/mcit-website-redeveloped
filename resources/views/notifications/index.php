<?php /** @var array $notifications @var string $type @var int $unread */
$types = ['', 'billing', 'service', 'project', 'support', 'security', 'system'];
$iconFor = static fn (string $t): string => match ($t) {
    'billing' => 'billing', 'service' => 'services', 'project' => 'projects',
    'support' => 'support', 'security' => 'shield', default => 'bell',
};
?>
<div class="page-header">
  <div>
    <h1 class="page-header__title">Notifications</h1>
    <p class="page-header__desc"><?= (int) $unread ?> unread</p>
  </div>
  <div class="page-header__actions">
    <?php if ($unread > 0): ?>
      <form method="post" action="<?= e(url('/notifications/read-all')) ?>">
        <?= csrf_field() ?>
        <button type="submit" class="btn btn--secondary btn--sm">Mark all as read</button>
      </form>
    <?php endif; ?>
  </div>
</div>

<div class="tabs" style="margin-bottom:var(--sp-4)">
  <div class="tabs__list" aria-label="Filter notifications">
    <?php foreach ($types as $t): ?>
      <a class="tab-link" href="<?= e(url('/notifications' . ($t !== '' ? '?type=' . $t : ''))) ?>" <?= $type === $t ? 'aria-current="page"' : '' ?>>
        <?= $t === '' ? 'All' : e(ucfirst($t)) ?>
      </a>
    <?php endforeach; ?>
  </div>
</div>

<?php if ($notifications === []): ?>
  <div class="card"><div class="empty-state"><div class="empty-state__icon"><?= icon('bell') ?></div><div class="empty-state__title">You're all caught up.</div><div class="empty-state__text">You have no notifications right now.</div></div></div>
<?php else: ?>
  <section class="card">
    <?php foreach ($notifications as $n):
        $isUnread = empty($n['read_at']);
    ?>
      <div class="notif-row <?= $isUnread ? 'notif-row--unread' : '' ?>">
        <span class="notif-row__icon"><?= icon($iconFor((string) $n['type'])) ?></span>
        <div class="notif-row__body">
          <div class="notif-row__title">
            <?php if (!empty($n['url'])): ?><a href="<?= e(url($n['url'])) ?>"><?= e($n['title']) ?></a><?php else: ?><?= e($n['title']) ?><?php endif; ?>
            <?php if ($isUnread): ?><span class="badge badge--info" style="margin-left:6px">New</span><?php endif; ?>
          </div>
          <div class="notif-row__text"><?= e($n['body']) ?></div>
        </div>
        <div style="display:flex;flex-direction:column;align-items:flex-end;gap:6px">
          <span class="notif-row__time"><?= e(time_ago($n['created_at'])) ?></span>
          <?php if ($isUnread): ?>
            <form method="post" action="<?= e(url('/notifications/' . (int) $n['id'] . '/read')) ?>">
              <?= csrf_field() ?>
              <button type="submit" class="btn btn--ghost btn--sm">Mark read</button>
            </form>
          <?php endif; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </section>
<?php endif; ?>

<?php /** @var array $sessions */ ?>
<div class="page-header">
  <div>
    <h1 class="page-header__title">Active sessions</h1>
    <p class="page-header__desc">Devices currently signed in to your account. Sign out anything you don't recognise.</p>
  </div>
  <div class="page-header__actions">
    <form method="post" action="<?= e(url('/settings/security/sessions/revoke-others')) ?>" data-confirm="Sign out all other devices?">
      <?= csrf_field() ?>
      <button type="submit" class="btn btn--danger btn--sm">Logout all other devices</button>
    </form>
  </div>
</div>

<section class="card">
  <?php if ($sessions === []): ?>
    <div class="empty-state"><div class="empty-state__icon"><?= icon('server') ?></div><div class="empty-state__title">No active sessions.</div></div>
  <?php else: ?>
    <?php foreach ($sessions as $s): ?>
      <div class="session-row">
        <span class="session-row__icon"><?= icon($s['platform'] === 'Android' || $s['platform'] === 'iOS' ? 'user' : 'server') ?></span>
        <div class="session-row__body">
          <div class="session-row__device">
            <?= e($s['device_label'] ?: trim(($s['browser'] ?? '') . ' on ' . ($s['platform'] ?? ''))) ?>
            <?php if (!empty($s['is_current'])): ?><span class="badge badge--success">Current session</span><?php endif; ?>
          </div>
          <div class="session-row__meta">
            <?= e($s['location'] ?? 'Unknown location') ?> · <?= e($s['ip_address'] ?? '') ?> · last active <?= e(time_ago($s['last_seen_at'])) ?>
          </div>
        </div>
        <?php if (!empty($s['is_current'])): ?>
          <form method="post" action="<?= e(url('/logout')) ?>">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn--secondary btn--sm">Logout this device</button>
          </form>
        <?php else: ?>
          <form method="post" action="<?= e(url('/settings/security/sessions/' . (int) $s['id'] . '/revoke')) ?>">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn--danger btn--sm">Sign out</button>
          </form>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</section>

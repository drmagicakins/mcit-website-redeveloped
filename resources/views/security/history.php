<?php /** @var array $history */ ?>
<div class="page-header">
  <div>
    <h1 class="page-header__title">Login history</h1>
    <p class="page-header__desc">Recent successful sign-ins to your account. Report anything unfamiliar to support.</p>
  </div>
</div>

<?php if ($history === []): ?>
  <div class="card"><div class="empty-state"><div class="empty-state__icon"><?= icon('clock') ?></div><div class="empty-state__title">No sign-ins recorded yet.</div></div></div>
<?php else: ?>
  <section class="card"><div class="table-wrap"><table class="table table--responsive">
    <thead><tr><th>Date &amp; time</th><th>Device</th><th>Browser</th><th>Location</th><th>IP address</th></tr></thead>
    <tbody>
      <?php foreach ($history as $h): ?>
        <tr>
          <td data-label="Date" class="nowrap"><?= e(datetime_fmt($h['created_at'])) ?></td>
          <td data-label="Device"><?= e($h['platform'] ?? 'Unknown') ?></td>
          <td data-label="Browser"><?= e($h['browser'] ?? 'Unknown') ?></td>
          <td data-label="Location"><?= e($h['location'] ?? '—') ?></td>
          <td data-label="IP address"><?= e($h['ip_address'] ?? '—') ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table></div></section>
<?php endif; ?>

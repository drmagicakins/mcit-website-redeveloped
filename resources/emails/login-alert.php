<?php
/** Login alert — expects $firstName, $when, $device, $ip */
$subject = 'New sign-in to your MCIT account';
ob_start(); ?>
<h2 style="margin:0 0 12px;font-size:20px;color:#031A3D;">New sign-in detected</h2>
<p style="margin:0 0 16px;">Hi <?= e($firstName ?? 'there') ?>, there was a new sign-in to your MCIT Client Area account:</p>
<table role="presentation" cellpadding="0" cellspacing="0" style="width:100%;background:#F5F9FF;border-radius:8px;padding:8px;margin:0 0 16px;">
  <tr><td style="padding:8px 12px;font-size:13px;color:#52677D;">When</td><td style="padding:8px 12px;font-size:13px;font-weight:600;"><?= e($when ?? 'just now') ?></td></tr>
  <tr><td style="padding:8px 12px;font-size:13px;color:#52677D;">Device</td><td style="padding:8px 12px;font-size:13px;font-weight:600;"><?= e($device ?? 'Unknown device') ?></td></tr>
  <tr><td style="padding:8px 12px;font-size:13px;color:#52677D;">IP address</td><td style="padding:8px 12px;font-size:13px;font-weight:600;"><?= e($ip ?? '—') ?></td></tr>
</table>
<p style="margin:0 0 16px;">If this was you, no action is needed. If you don't recognise this activity, change your password and review your active sessions immediately.</p>
<p style="margin:24px 0;">
  <a href="<?= e($appUrl . '/settings/security') ?>" style="display:inline-block;background:#086BFF;color:#fff;text-decoration:none;font-weight:600;padding:12px 22px;border-radius:8px;">Review account security</a>
</p>
<?php
$innerHtml = ob_get_clean();
require RESOURCE_PATH . '/emails/layouts/base.php';

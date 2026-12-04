<?php
/** Password reset — expects $firstName, $link, $expires */
$subject = 'Reset your MCIT Client Area password';
ob_start(); ?>
<h2 style="margin:0 0 12px;font-size:20px;color:#031A3D;">Reset your password</h2>
<p style="margin:0 0 16px;">Hi <?= e($firstName ?? 'there') ?>, we received a request to reset the password for your MCIT Client Area account.</p>
<p style="margin:24px 0;">
  <a href="<?= e($link) ?>" style="display:inline-block;background:#086BFF;color:#fff;text-decoration:none;font-weight:600;padding:12px 22px;border-radius:8px;">Choose a new password</a>
</p>
<p style="margin:0 0 8px;font-size:13px;color:#52677D;">This link expires in <?= e($expires ?? '60 minutes') ?>. If the button doesn't work, copy this address into your browser:</p>
<p style="margin:0 0 16px;font-size:12px;word-break:break-all;color:#086BFF;"><?= e($link) ?></p>
<p style="margin:0;font-size:13px;color:#52677D;">If you didn't request this, no action is needed — your password will not change.</p>
<?php
$innerHtml = ob_get_clean();
require RESOURCE_PATH . '/emails/layouts/base.php';

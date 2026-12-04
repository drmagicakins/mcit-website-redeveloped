<?php
/** Verify email — expects $firstName, $link, $expires */
$subject = 'Verify your MCIT Client Area email';
ob_start(); ?>
<h2 style="margin:0 0 12px;font-size:20px;color:#031A3D;">Welcome to MCIT, <?= e($firstName ?? 'there') ?> 👋</h2>
<p style="margin:0 0 16px;">Thanks for creating your MCIT Client Area account. Please confirm your email address to activate it.</p>
<p style="margin:24px 0;">
  <a href="<?= e($link) ?>" style="display:inline-block;background:#086BFF;color:#fff;text-decoration:none;font-weight:600;padding:12px 22px;border-radius:8px;">Verify my email</a>
</p>
<p style="margin:0 0 8px;font-size:13px;color:#52677D;">This link expires in <?= e($expires ?? '24 hours') ?>. If the button doesn't work, copy this address into your browser:</p>
<p style="margin:0 0 16px;font-size:12px;word-break:break-all;color:#086BFF;"><?= e($link) ?></p>
<p style="margin:0;font-size:13px;color:#52677D;">If you didn't create this account, you can safely ignore this email.</p>
<?php
$innerHtml = ob_get_clean();
require RESOURCE_PATH . '/emails/layouts/base.php';

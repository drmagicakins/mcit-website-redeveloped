<?php
/** Service activated — expects $firstName, $serviceName, $link */
$subject = 'Your MCIT service is now active';
ob_start(); ?>
<h2 style="margin:0 0 12px;font-size:20px;color:#031A3D;">Your service is live 🎉</h2>
<p style="margin:0 0 16px;">Hi <?= e($firstName ?? 'there') ?>, <strong><?= e($serviceName ?? 'your service') ?></strong> is now active on your account.</p>
<p style="margin:24px 0;">
  <a href="<?= e($link ?? $appUrl . '/services') ?>" style="display:inline-block;background:#086BFF;color:#fff;text-decoration:none;font-weight:600;padding:12px 22px;border-radius:8px;">View my services</a>
</p>
<?php
$innerHtml = ob_get_clean();
require RESOURCE_PATH . '/emails/layouts/base.php';

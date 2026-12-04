<?php
/** Service suspended — expects $firstName, $serviceName, $reason, $link */
$subject = 'Important: your MCIT service is suspended';
ob_start(); ?>
<h2 style="margin:0 0 12px;font-size:20px;color:#031A3D;">Your service has been suspended</h2>
<p style="margin:0 0 16px;">Hi <?= e($firstName ?? 'there') ?>, <strong><?= e($serviceName ?? 'a service') ?></strong> on your account has been suspended.</p>
<?php if (!empty($reason)): ?>
<p style="margin:0 0 16px;padding:12px 16px;background:#FEF2F2;border-left:3px solid #e5484d;border-radius:6px;color:#8f1d13;"><?= e($reason) ?></p>
<?php endif; ?>
<p style="margin:0 0 16px;">Please contact MCIT support so we can help restore it as quickly as possible.</p>
<p style="margin:24px 0;">
  <a href="<?= e($link ?? $appUrl . '/support/new') ?>" style="display:inline-block;background:#086BFF;color:#fff;text-decoration:none;font-weight:600;padding:12px 22px;border-radius:8px;">Contact support</a>
</p>
<?php
$innerHtml = ob_get_clean();
require RESOURCE_PATH . '/emails/layouts/base.php';

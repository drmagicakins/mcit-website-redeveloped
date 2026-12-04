<?php
/** Welcome — expects $firstName */
$subject = 'Welcome to MCIT';
ob_start(); ?>
<h2 style="margin:0 0 12px;font-size:20px;color:#031A3D;">Welcome aboard, <?= e($firstName ?? 'there') ?> 👋</h2>
<p style="margin:0 0 16px;">Your MCIT Client Area account is ready. From here you can track projects, pay invoices, manage hosting and domains, and talk to our team — all in one place.</p>
<p style="margin:24px 0;">
  <a href="<?= e($appUrl . '/dashboard') ?>" style="display:inline-block;background:#086BFF;color:#fff;text-decoration:none;font-weight:600;padding:12px 22px;border-radius:8px;">Open my dashboard</a>
</p>
<p style="margin:0;font-size:13px;color:#52677D;">Need a hand getting started? Reply to your first support ticket from the Help menu and we'll guide you.</p>
<?php
$innerHtml = ob_get_clean();
require RESOURCE_PATH . '/emails/layouts/base.php';

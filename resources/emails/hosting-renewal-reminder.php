<?php
/** Hosting renewal reminder — expects $firstName, $domain, $expires, $link */
$subject = 'Hosting renewal reminder: ' . ($domain ?? '');
ob_start(); ?>
<h2 style="margin:0 0 12px;font-size:20px;color:#031A3D;">Your hosting renews soon</h2>
<p style="margin:0 0 16px;">Hi <?= e($firstName ?? 'there') ?>, hosting for <strong><?= e($domain ?? '') ?></strong> is due for renewal on <strong><?= e($expires ?? '') ?></strong>.</p>
<p style="margin:0 0 16px;">Renew before the expiry date to keep your website and email online.</p>
<p style="margin:24px 0;">
  <a href="<?= e($link ?? $appUrl . '/renewals') ?>" style="display:inline-block;background:#086BFF;color:#fff;text-decoration:none;font-weight:600;padding:12px 22px;border-radius:8px;">Renew hosting</a>
</p>
<?php
$innerHtml = ob_get_clean();
require RESOURCE_PATH . '/emails/layouts/base.php';

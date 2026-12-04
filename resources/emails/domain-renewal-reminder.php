<?php
/** Domain renewal reminder — expects $firstName, $domain, $expires, $link */
$subject = 'Domain renewal reminder: ' . ($domain ?? '');
ob_start(); ?>
<h2 style="margin:0 0 12px;font-size:20px;color:#031A3D;">Your domain renews soon</h2>
<p style="margin:0 0 16px;">Hi <?= e($firstName ?? 'there') ?>, your domain <strong><?= e($domain ?? '') ?></strong> is due for renewal on <strong><?= e($expires ?? '') ?></strong>.</p>
<p style="margin:0 0 16px;">Renew before the expiry date to avoid downtime or losing the domain.</p>
<p style="margin:24px 0;">
  <a href="<?= e($link ?? $appUrl . '/renewals') ?>" style="display:inline-block;background:#086BFF;color:#fff;text-decoration:none;font-weight:600;padding:12px 22px;border-radius:8px;">Renew now</a>
</p>
<?php
$innerHtml = ob_get_clean();
require RESOURCE_PATH . '/emails/layouts/base.php';

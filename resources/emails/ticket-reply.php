<?php
/** Ticket reply — expects $firstName, $ticketCode, $author, $link */
$subject = 'New reply on support ticket ' . ($ticketCode ?? '');
ob_start(); ?>
<h2 style="margin:0 0 12px;font-size:20px;color:#031A3D;">New reply on your ticket</h2>
<p style="margin:0 0 16px;">Hi <?= e($firstName ?? 'there') ?>, <?= e($author ?? 'MCIT Support') ?> replied to your ticket <strong><?= e($ticketCode ?? '') ?></strong>.</p>
<p style="margin:24px 0;">
  <a href="<?= e($link ?? $appUrl . '/support') ?>" style="display:inline-block;background:#086BFF;color:#fff;text-decoration:none;font-weight:600;padding:12px 22px;border-radius:8px;">View reply</a>
</p>
<?php
$innerHtml = ob_get_clean();
require RESOURCE_PATH . '/emails/layouts/base.php';

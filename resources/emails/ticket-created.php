<?php
/** Ticket created — expects $firstName, $ticketCode, $subject, $link */
$subject = 'Support ticket ' . ($ticketCode ?? '') . ' received';
ob_start(); ?>
<h2 style="margin:0 0 12px;font-size:20px;color:#031A3D;">We've received your request</h2>
<p style="margin:0 0 16px;">Hi <?= e($firstName ?? 'there') ?>, your support ticket <strong><?= e($ticketCode ?? '') ?></strong> has been created.</p>
<table role="presentation" cellpadding="0" cellspacing="0" style="width:100%;background:#F5F9FF;border-radius:8px;padding:8px;margin:0 0 16px;">
  <tr><td style="padding:8px 12px;font-size:13px;color:#52677D;">Ticket</td><td style="padding:8px 12px;font-size:13px;font-weight:600;"><?= e($ticketCode ?? '') ?></td></tr>
  <tr><td style="padding:8px 12px;font-size:13px;color:#52677D;">Subject</td><td style="padding:8px 12px;font-size:13px;font-weight:600;"><?= e($subject ?? '') ?></td></tr>
</table>
<p style="margin:0 0 16px;">Our team will respond as soon as possible. You can reply directly on the ticket page.</p>
<p style="margin:24px 0;">
  <a href="<?= e($link ?? $appUrl . '/support') ?>" style="display:inline-block;background:#086BFF;color:#fff;text-decoration:none;font-weight:600;padding:12px 22px;border-radius:8px;">View ticket</a>
</p>
<?php
$innerHtml = ob_get_clean();
require RESOURCE_PATH . '/emails/layouts/base.php';

<?php
/** Invoice created — expects $firstName, $invoiceNumber, $amount, $dueDate, $link */
$subject = 'Invoice ' . ($invoiceNumber ?? '') . ' from MCIT';
ob_start(); ?>
<h2 style="margin:0 0 12px;font-size:20px;color:#031A3D;">Your invoice is ready</h2>
<p style="margin:0 0 16px;">Hi <?= e($firstName ?? 'there') ?>, a new invoice has been generated on your account.</p>
<table role="presentation" cellpadding="0" cellspacing="0" style="width:100%;background:#F5F9FF;border-radius:8px;padding:8px;margin:0 0 16px;">
  <tr><td style="padding:8px 12px;font-size:13px;color:#52677D;">Invoice</td><td style="padding:8px 12px;font-size:13px;font-weight:600;"><?= e($invoiceNumber ?? '') ?></td></tr>
  <tr><td style="padding:8px 12px;font-size:13px;color:#52677D;">Amount</td><td style="padding:8px 12px;font-size:13px;font-weight:600;"><?= e(money($amount ?? 0)) ?></td></tr>
  <tr><td style="padding:8px 12px;font-size:13px;color:#52677D;">Due date</td><td style="padding:8px 12px;font-size:13px;font-weight:600;"><?= e($dueDate ?? '—') ?></td></tr>
</table>
<p style="margin:24px 0;">
  <a href="<?= e($link ?? $appUrl . '/invoices') ?>" style="display:inline-block;background:#086BFF;color:#fff;text-decoration:none;font-weight:600;padding:12px 22px;border-radius:8px;">View &amp; pay invoice</a>
</p>
<?php
$innerHtml = ob_get_clean();
require RESOURCE_PATH . '/emails/layouts/base.php';

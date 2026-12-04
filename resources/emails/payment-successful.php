<?php
/** Payment successful — expects $firstName, $amount, $reference, $invoiceNumber */
$subject = 'Payment received — thank you';
ob_start(); ?>
<h2 style="margin:0 0 12px;font-size:20px;color:#031A3D;">Payment received ✓</h2>
<p style="margin:0 0 16px;">Hi <?= e($firstName ?? 'there') ?>, we've received your payment. Thank you!</p>
<table role="presentation" cellpadding="0" cellspacing="0" style="width:100%;background:#ECFDF5;border-radius:8px;padding:8px;margin:0 0 16px;">
  <tr><td style="padding:8px 12px;font-size:13px;color:#0b5b41;">Amount</td><td style="padding:8px 12px;font-size:13px;font-weight:700;color:#0b5b41;"><?= e(money($amount ?? 0)) ?></td></tr>
  <tr><td style="padding:8px 12px;font-size:13px;color:#0b5b41;">Reference</td><td style="padding:8px 12px;font-size:13px;font-weight:600;color:#0b5b41;"><?= e($reference ?? '') ?></td></tr>
  <?php if (!empty($invoiceNumber)): ?><tr><td style="padding:8px 12px;font-size:13px;color:#0b5b41;">Invoice</td><td style="padding:8px 12px;font-size:13px;font-weight:600;color:#0b5b41;"><?= e($invoiceNumber) ?></td></tr><?php endif; ?>
</table>
<p style="margin:24px 0;">
  <a href="<?= e($appUrl . '/payments') ?>" style="display:inline-block;background:#086BFF;color:#fff;text-decoration:none;font-weight:600;padding:12px 22px;border-radius:8px;">View payment history</a>
</p>
<?php
$innerHtml = ob_get_clean();
require RESOURCE_PATH . '/emails/layouts/base.php';

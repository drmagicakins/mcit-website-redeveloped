<?php
/** Payment failed — expects $firstName, $amount, $invoiceNumber, $reason */
$subject = 'Payment could not be completed';
ob_start(); ?>
<h2 style="margin:0 0 12px;font-size:20px;color:#031A3D;">We couldn't complete your payment</h2>
<p style="margin:0 0 16px;">Hi <?= e($firstName ?? 'there') ?>, your recent payment attempt was not successful.</p>
<table role="presentation" cellpadding="0" cellspacing="0" style="width:100%;background:#FEF2F2;border-radius:8px;padding:8px;margin:0 0 16px;">
  <tr><td style="padding:8px 12px;font-size:13px;color:#8f1d13;">Amount</td><td style="padding:8px 12px;font-size:13px;font-weight:600;color:#8f1d13;"><?= e(money($amount ?? 0)) ?></td></tr>
  <?php if (!empty($invoiceNumber)): ?><tr><td style="padding:8px 12px;font-size:13px;color:#8f1d13;">Invoice</td><td style="padding:8px 12px;font-size:13px;font-weight:600;color:#8f1d13;"><?= e($invoiceNumber) ?></td></tr><?php endif; ?>
  <?php if (!empty($reason)): ?><tr><td style="padding:8px 12px;font-size:13px;color:#8f1d13;">Reason</td><td style="padding:8px 12px;font-size:13px;color:#8f1d13;"><?= e($reason) ?></td></tr><?php endif; ?>
</table>
<p style="margin:0 0 16px;">No money was taken. You can try again anytime from your invoice.</p>
<p style="margin:24px 0;">
  <a href="<?= e($appUrl . '/invoices') ?>" style="display:inline-block;background:#086BFF;color:#fff;text-decoration:none;font-weight:600;padding:12px 22px;border-radius:8px;">Retry payment</a>
</p>
<?php
$innerHtml = ob_get_clean();
require RESOURCE_PATH . '/emails/layouts/base.php';

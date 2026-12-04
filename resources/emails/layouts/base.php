<?php
/**
 * Branded MCIT email wrapper. Include from a template with $title, $body
 * (already-safe HTML) and optional $cta (label/url).
 *
 * Never place passwords, card data or raw tokens in an email — only links
 * to the app with expiring tokens.
 *
 * @var string $subject
 * @var string $innerHtml
 */
$appUrl = $appUrl ?? APP_URL;
$year   = $year ?? date('Y');
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($subject ?? APP_NAME) ?></title>
</head>
<body style="margin:0;padding:0;background:#F5F9FF;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#102A43;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#F5F9FF;padding:24px 0;">
  <tr><td align="center">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;background:#ffffff;border-radius:14px;overflow:hidden;border:1px solid #E3EBF5;">
      <!-- Header -->
      <tr><td style="background:#031A3D;padding:22px 28px;">
        <table role="presentation" cellpadding="0" cellspacing="0"><tr>
          <td style="width:38px;height:38px;background:#086BFF;border-radius:10px;text-align:center;vertical-align:middle;color:#fff;font-weight:800;font-size:15px;">MC</td>
          <td style="padding-left:12px;">
            <div style="color:#fff;font-weight:800;letter-spacing:.05em;font-size:16px;">MCIT</div>
            <div style="color:#8FA6C7;font-size:11px;letter-spacing:.14em;text-transform:uppercase;">Client Area</div>
          </td>
        </tr></table>
      </td></tr>
      <!-- Body -->
      <tr><td style="padding:30px 28px 26px;font-size:15px;line-height:1.6;color:#102A43;">
        <?= $innerHtml ?? '' ?>
      </td></tr>
      <!-- Footer -->
      <tr><td style="padding:20px 28px;border-top:1px solid #E3EBF5;background:#F9FBFF;font-size:12px;color:#52677D;line-height:1.6;">
        <strong style="color:#102A43;"><?= e(COMPANY_LEGAL_NAME) ?></strong><br>
        <?= e(COMPANY_ADDRESS) ?><br>
        RC <?= e(COMPANY_RC) ?> · <?= e(COMPANY_EMAIL) ?> · <?= e(COMPANY_PHONE_1) ?><br>
        <a href="<?= e($appUrl) ?>" style="color:#086BFF;text-decoration:none;"><?= e($appUrl) ?></a>
        <div style="margin-top:10px;color:#8996a6;">© <?= e((string) $year) ?> MCIT. This is an automated message — please do not reply.</div>
      </td></tr>
    </table>
  </td></tr>
</table>
</body>
</html>

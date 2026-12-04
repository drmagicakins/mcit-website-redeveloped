<?php
/** Project update — expects $firstName, $projectName, $updateTitle, $link */
$subject = 'Update on your project: ' . ($projectName ?? '');
ob_start(); ?>
<h2 style="margin:0 0 12px;font-size:20px;color:#031A3D;">Your project has a new update</h2>
<p style="margin:0 0 16px;">Hi <?= e($firstName ?? 'there') ?>, there's news on <strong><?= e($projectName ?? 'your project') ?></strong>.</p>
<p style="margin:0 0 16px;padding:12px 16px;background:#F5F9FF;border-left:3px solid #086BFF;border-radius:6px;"><?= e($updateTitle ?? '') ?></p>
<p style="margin:24px 0;">
  <a href="<?= e($link ?? $appUrl . '/projects') ?>" style="display:inline-block;background:#086BFF;color:#fff;text-decoration:none;font-weight:600;padding:12px 22px;border-radius:8px;">View project</a>
</p>
<?php
$innerHtml = ob_get_clean();
require RESOURCE_PATH . '/emails/layouts/base.php';

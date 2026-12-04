<?php /** @var array $services @var int $presetService */ ?>
<div class="page-header">
  <div>
    <h1 class="page-header__title">New support ticket</h1>
    <p class="page-header__desc">Describe your issue and we'll take it from there. Please avoid sharing passwords.</p>
  </div>
</div>

<section class="card" style="max-width:760px">
  <div class="card__body">
    <form method="post" action="<?= e(url('/support')) ?>" enctype="multipart/form-data" novalidate data-loading>
      <?= csrf_field() ?>

      <div class="form-field">
        <label class="form-label" for="subject">Subject <span class="form-required">*</span></label>
        <input class="input" type="text" id="subject" name="subject" value="<?= e(old('subject')) ?>" maxlength="190" required
               <?= error_for('subject') ? 'aria-invalid="true"' : '' ?>>
        <?php if ($e = error_for('subject')): ?><span class="field-error"><?= e($e) ?></span><?php endif; ?>
      </div>

      <div class="form-grid">
        <div class="form-field">
          <label class="form-label" for="service_id">Related service</label>
          <select class="select" id="service_id" name="service_id">
            <option value="">Not specific to a service</option>
            <?php foreach ($services as $s): ?>
              <option value="<?= (int) $s['id'] ?>" <?= (string) old('service_id', (string) $presetService) === (string) $s['id'] ? 'selected' : '' ?>><?= e($s['name']) ?></option>
            <?php endforeach; ?>
          </select>
          <?php if ($e = error_for('service_id')): ?><span class="field-error"><?= e($e) ?></span><?php endif; ?>
        </div>
        <div class="form-field">
          <label class="form-label" for="priority">Priority <span class="form-required">*</span></label>
          <select class="select" id="priority" name="priority">
            <?php foreach (['low' => 'Low', 'normal' => 'Normal', 'high' => 'High', 'urgent' => 'Urgent'] as $k => $label): ?>
              <option value="<?= $k ?>" <?= old('priority', 'normal') === $k ? 'selected' : '' ?>><?= $label ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="form-field">
        <label class="form-label" for="message">Description <span class="form-required">*</span></label>
        <textarea class="textarea" id="message" name="message" required maxlength="8000"
                  <?= error_for('message') ? 'aria-invalid="true"' : '' ?>><?= e(old('message')) ?></textarea>
        <span class="form-hint">What happened, what you expected, and any steps to reproduce.</span>
        <?php if ($e = error_for('message')): ?><span class="field-error"><?= e($e) ?></span><?php endif; ?>
      </div>

      <div class="form-field">
        <span class="form-label">Attachments</span>
        <div class="file-drop" data-file-drop tabindex="0" role="button" aria-label="Upload attachments">
          <?= icon('upload') ?>
          <span class="file-drop__text">Click or drop files (max <?= e(human_bytes(MAX_UPLOAD_BYTES)) ?>)</span>
          <input type="file" name="attachment[]" multiple>
          <div data-file-list></div>
        </div>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn--primary btn--lg">Submit ticket</button>
        <a href="<?= e(url('/support')) ?>" class="btn btn--ghost">Cancel</a>
      </div>
    </form>
  </div>
</section>

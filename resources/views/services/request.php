<?php /** @var array $categories */ ?>
<div class="page-header">
  <div>
    <h1 class="page-header__title">Request a service</h1>
    <p class="page-header__desc">Tell us what you need and our team will review your request and get in touch.</p>
  </div>
</div>

<section class="card" style="max-width:760px">
  <div class="card__body">
    <form method="post" action="<?= e(url('/services/request')) ?>" enctype="multipart/form-data" novalidate data-loading>
      <?= csrf_field() ?>

      <div class="form-field">
        <label class="form-label" for="category_id">What do you need? <span class="form-required">*</span></label>
        <select class="select" id="category_id" name="category_id" required <?= error_for('category_id') ? 'aria-invalid="true"' : '' ?>>
          <option value="">Select a service category…</option>
          <?php foreach ($categories as $c): ?>
            <option value="<?= (int) $c['id'] ?>" <?= (string) old('category_id') === (string) $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
          <?php endforeach; ?>
        </select>
        <?php if ($e = error_for('category_id')): ?><span class="field-error"><?= e($e) ?></span><?php endif; ?>
      </div>

      <div class="form-field">
        <label class="form-label" for="title">Project title <span class="form-required">*</span></label>
        <input class="input" type="text" id="title" name="title" value="<?= e(old('title')) ?>" maxlength="190" required
               <?= error_for('title') ? 'aria-invalid="true"' : '' ?>>
        <?php if ($e = error_for('title')): ?><span class="field-error"><?= e($e) ?></span><?php endif; ?>
      </div>

      <div class="form-field">
        <label class="form-label" for="description">Description <span class="form-required">*</span></label>
        <textarea class="textarea" id="description" name="description" required
                  <?= error_for('description') ? 'aria-invalid="true"' : '' ?>><?= e(old('description')) ?></textarea>
        <span class="form-hint">The more detail you give, the more accurate our quote.</span>
        <?php if ($e = error_for('description')): ?><span class="field-error"><?= e($e) ?></span><?php endif; ?>
      </div>

      <div class="form-grid">
        <div class="form-field">
          <label class="form-label" for="estimated_budget">Estimated budget</label>
          <input class="input" type="text" inputmode="decimal" id="estimated_budget" name="estimated_budget"
                 value="<?= e(old('estimated_budget')) ?>" placeholder="e.g. 250000">
          <?php if ($e = error_for('estimated_budget')): ?><span class="field-error"><?= e($e) ?></span><?php endif; ?>
        </div>
        <div class="form-field">
          <label class="form-label" for="preferred_deadline">Preferred deadline</label>
          <input class="input" type="date" id="preferred_deadline" name="preferred_deadline" value="<?= e(old('preferred_deadline')) ?>">
          <?php if ($e = error_for('preferred_deadline')): ?><span class="field-error"><?= e($e) ?></span><?php endif; ?>
        </div>
      </div>

      <div class="form-field">
        <span class="form-label">Attachments</span>
        <div class="file-drop" data-file-drop tabindex="0" role="button" aria-label="Upload attachments">
          <?= icon('upload') ?>
          <span class="file-drop__text">Click or drop files here (max <?= e(human_bytes(MAX_UPLOAD_BYTES)) ?>)</span>
          <input type="file" name="attachment">
          <div data-file-list></div>
        </div>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn--primary btn--lg">Submit request</button>
        <a href="<?= e(url('/services')) ?>" class="btn btn--ghost">Cancel</a>
      </div>
    </form>
  </div>
</section>

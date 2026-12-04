<?php
/**
 * @var array $project, $stages, $tasks, $updates, $messages, $files, $invoices
 */
$tab = $_GET['tab'] ?? 'overview';
$allowed = ['overview', 'timeline', 'tasks', 'files', 'messages', 'invoices', 'activity'];
if (!in_array($tab, $allowed, true)) { $tab = 'overview'; }
$pid = (int) $project['id'];
$base = '/projects/' . $pid;
$tabHref = static fn (string $t): string => $t === 'overview' ? $base : $base . '?tab=' . $t;

$stageDone = 0; $stageTotal = count($stages);
foreach ($stages as $s) { if ($s['status'] === 'completed') { $stageDone++; } }
?>
<div class="page-header">
  <div>
    <span class="text-muted" style="font-size:var(--fs-sm);font-weight:600"><?= e($project['project_code']) ?></span>
    <h1 class="page-header__title"><?= e($project['name']) ?></h1>
    <p class="page-header__desc"><?= e($project['service_type']) ?> · Started <?= e(date_fmt($project['started_at'])) ?></p>
  </div>
  <div class="page-header__actions"><?= status_badge($project['status']) ?></div>
</div>

<div class="card" style="margin-bottom:var(--sp-5)">
  <div class="card__body">
    <div class="project-hero">
      <div style="flex:1;min-width:240px">
        <div class="row row--between" style="margin-bottom:6px">
          <span class="text-muted" style="font-size:var(--fs-sm)">Overall progress</span>
          <strong><?= (int) $project['progress'] ?>%</strong>
        </div>
        <div class="progress progress--lg"><div class="progress__bar" style="width:<?= (int) $project['progress'] ?>%"></div></div>
      </div>
      <div class="project-hero__stats">
        <div class="project-hero__stat">
          <div class="project-hero__stat-label">Deadline</div>
          <div class="project-hero__stat-value" style="font-size:var(--fs-md)"><?= e(date_fmt($project['deadline_at'])) ?></div>
        </div>
        <div class="project-hero__stat">
          <div class="project-hero__stat-label">Stages</div>
          <div class="project-hero__stat-value" style="font-size:var(--fs-md)"><?= $stageDone ?> / <?= $stageTotal ?></div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="tabs">
  <div class="tabs__list" aria-label="Project sections">
    <?php
      $labels = ['overview' => 'Overview', 'timeline' => 'Timeline', 'tasks' => 'Tasks', 'files' => 'Files', 'messages' => 'Messages', 'invoices' => 'Invoices', 'activity' => 'Activity'];
      foreach ($labels as $key => $label): ?>
      <a class="tab-link" href="<?= e(url($tabHref($key))) ?>" <?= $tab === $key ? 'aria-current="page"' : '' ?>><?= e($label) ?></a>
    <?php endforeach; ?>
  </div>
</div>

<?php if ($tab === 'overview'): ?>
  <div class="grid-2">
    <section class="card">
      <div class="card__header"><h2 class="card__title">About this project</h2></div>
      <div class="card__body">
        <div style="font-size:var(--fs-sm);color:#33475b;line-height:1.65"><?= nl2p($project['description']) ?></div>
        <dl class="dl" style="margin-top:var(--sp-4)">
          <dt>Project ID</dt><dd><?= e($project['project_code']) ?></dd>
          <dt>Service</dt><dd><?= e($project['service_type']) ?></dd>
          <dt>Status</dt><dd><?= status_badge($project['status']) ?></dd>
          <dt>Last update</dt><dd><?= e(time_ago($project['last_update_at'] ?? $project['updated_at'])) ?></dd>
        </dl>
      </div>
    </section>
    <section class="card">
      <div class="card__header"><h2 class="card__title">Latest updates</h2></div>
      <div class="card__body">
        <?php if ($updates === []): ?>
          <p class="text-muted" style="font-size:var(--fs-sm);margin:0">No updates have been posted yet.</p>
        <?php else: ?>
          <div class="activity-feed">
            <?php foreach (array_slice($updates, 0, 4) as $u): ?>
              <div class="activity-item">
                <span class="activity-item__dot"></span>
                <div>
                  <div style="font-weight:600;font-size:var(--fs-sm)"><?= e($u['title']) ?></div>
                  <div class="text-muted" style="font-size:var(--fs-sm)"><?= e(truncate($u['body'], 140)) ?></div>
                  <div class="text-muted" style="font-size:var(--fs-xs)"><?= e(time_ago($u['created_at'])) ?></div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </section>
  </div>

<?php elseif ($tab === 'timeline'): ?>
  <section class="card">
    <div class="card__header"><h2 class="card__title">Project timeline</h2></div>
    <div class="card__body">
      <?php if ($stages === []): ?>
        <p class="text-muted" style="font-size:var(--fs-sm);margin:0">No stages have been defined for this project yet.</p>
      <?php else: ?>
        <div class="timeline">
          <?php foreach ($stages as $s):
              $cls = $s['status'] === 'completed' ? 'timeline__step--done' : ($s['status'] === 'in_progress' ? 'timeline__step--current' : '');
              $marker = $s['status'] === 'completed' ? '✓' : ($s['status'] === 'in_progress' ? '●' : '');
          ?>
            <div class="timeline__step <?= $cls ?>">
              <div class="timeline__marker"><?= $marker ?></div>
              <div class="timeline__body">
                <div class="timeline__title"><?= e($s['name']) ?></div>
                <div class="timeline__meta">
                  <?= e(status_label($s['status'])) ?>
                  <?php if (!empty($s['completed_at'])): ?> · completed <?= e(date_fmt($s['completed_at'])) ?><?php endif; ?>
                  <?php if (!empty($s['started_at']) && empty($s['completed_at'])): ?> · started <?= e(date_fmt($s['started_at'])) ?><?php endif; ?>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </section>

<?php elseif ($tab === 'tasks'): ?>
  <section class="card">
    <div class="card__header"><h2 class="card__title">Tasks</h2></div>
    <?php if ($tasks === []): ?>
      <div class="empty-state"><div class="empty-state__icon"><?= icon('check') ?></div><div class="empty-state__title">No tasks to show.</div><div class="empty-state__text">Tasks will appear here as the project progresses.</div></div>
    <?php else: ?>
      <div class="table-wrap">
        <table class="table table--responsive">
          <thead><tr><th>Task</th><th>Priority</th><th>Due</th><th>Status</th></tr></thead>
          <tbody>
            <?php foreach ($tasks as $t): ?>
              <tr>
                <td data-label="Task" class="cell-strong"><?= e($t['title']) ?></td>
                <td data-label="Priority"><?= e(ucfirst($t['priority'])) ?></td>
                <td data-label="Due" class="nowrap"><?= e(date_fmt($t['due_at'])) ?></td>
                <td data-label="Status"><?= status_badge($t['status']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </section>

<?php elseif ($tab === 'files'): ?>
  <div class="grid-2">
    <section class="card">
      <div class="card__header"><h2 class="card__title">Project files</h2></div>
      <?php if ($files === []): ?>
        <div class="empty-state"><div class="empty-state__icon"><?= icon('document') ?></div><div class="empty-state__title">No files yet.</div><div class="empty-state__text">Upload logos, content or assets below.</div></div>
      <?php else: ?>
        <?php foreach ($files as $f): ?>
          <div class="list-row">
            <div class="list-row__main">
              <div class="list-row__title"><?= e($f['original_name']) ?></div>
              <div class="list-row__meta"><?= e(human_bytes((int) $f['file_size'])) ?> · <?= e(ucfirst($f['uploaded_by_role'])) ?> · <?= e(time_ago($f['created_at'])) ?></div>
            </div>
            <a class="btn btn--ghost btn--sm" href="<?= e(url($base . '/files/' . (int) $f['id'] . '/download')) ?>"><?= icon('download') ?> Download</a>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </section>
    <section class="card">
      <div class="card__header"><h2 class="card__title">Upload a file</h2></div>
      <div class="card__body">
        <form method="post" action="<?= e(url($base . '/files')) ?>" enctype="multipart/form-data" data-loading>
          <?= csrf_field() ?>
          <div class="file-drop" data-file-drop tabindex="0" role="button" aria-label="Upload a project file">
            <?= icon('upload') ?>
            <span class="file-drop__text">Click or drop a file (max <?= e(human_bytes(MAX_UPLOAD_BYTES)) ?>)</span>
            <input type="file" name="file" required>
            <div data-file-list></div>
          </div>
          <button type="submit" class="btn btn--primary btn--block" style="margin-top:var(--sp-4)">Upload</button>
        </form>
      </div>
    </section>
  </div>

<?php elseif ($tab === 'messages'): ?>
  <section class="card">
    <div class="card__header"><h2 class="card__title">Messages</h2></div>
    <div class="conversation">
      <?php if ($messages === []): ?>
        <p class="text-muted" style="font-size:var(--fs-sm);margin:0">No messages yet. Start the conversation below.</p>
      <?php else: ?>
        <?php foreach ($messages as $m):
            $isCustomer = ($m['author_role'] ?? 'customer') === 'customer';
        ?>
          <div class="message <?= $isCustomer ? 'message--customer' : 'message--admin' ?>">
            <span class="message__avatar"><?= $isCustomer ? 'You' : 'MC' ?></span>
            <div class="message__bubble">
              <div class="message__meta">
                <span class="message__author"><?= $isCustomer ? 'You' : 'MCIT Team' ?></span>
                <span class="message__time"><?= e(datetime_fmt($m['created_at'])) ?></span>
              </div>
              <div><?= nl2p($m['body']) ?></div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
    <div class="reply-box">
      <form method="post" action="<?= e(url($base . '/messages')) ?>" data-loading>
        <?= csrf_field() ?>
        <div class="form-field">
          <label class="form-label" for="body">Your message</label>
          <textarea class="textarea" id="body" name="body" required maxlength="5000" placeholder="Type your message…"></textarea>
        </div>
        <button type="submit" class="btn btn--primary"><?= icon('message') ?> Send message</button>
      </form>
    </div>
  </section>

<?php elseif ($tab === 'invoices'): ?>
  <?php
    $projectInvoices = array_values(array_filter($invoices, fn ($i) => (int) ($i['project_id'] ?? 0) === $pid));
  ?>
  <section class="card">
    <div class="card__header"><h2 class="card__title">Project invoices</h2></div>
    <?php if ($projectInvoices === []): ?>
      <div class="empty-state">
        <div class="empty-state__icon"><?= icon('invoice') ?></div>
        <div class="empty-state__title">No invoices linked to this project.</div>
        <a href="<?= e(url('/invoices')) ?>" class="btn btn--secondary">View all invoices</a>
      </div>
    <?php else: ?>
      <div class="table-wrap">
        <table class="table table--responsive">
          <thead><tr><th>Invoice</th><th>Date</th><th class="num">Amount</th><th>Status</th><th></th></tr></thead>
          <tbody>
            <?php foreach ($projectInvoices as $inv): ?>
              <tr>
                <td data-label="Invoice" class="cell-strong"><?= e($inv['invoice_number']) ?></td>
                <td data-label="Date" class="nowrap"><?= e(date_fmt($inv['issued_at'])) ?></td>
                <td data-label="Amount" class="num"><?= e(money($inv['total'])) ?></td>
                <td data-label="Status"><?= status_badge($inv['status']) ?></td>
                <td data-label=""><a class="btn btn--ghost btn--sm" href="<?= e(url('/invoices/' . (int) $inv['id'])) ?>">View</a></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </section>

<?php else: /* activity */ ?>
  <section class="card">
    <div class="card__header"><h2 class="card__title">Activity</h2></div>
    <div class="card__body">
      <?php if ($updates === []): ?>
        <p class="text-muted" style="font-size:var(--fs-sm);margin:0">No activity yet.</p>
      <?php else: ?>
        <div class="activity-feed">
          <?php foreach ($updates as $u): ?>
            <div class="activity-item">
              <span class="activity-item__dot"></span>
              <div>
                <div style="font-weight:600;font-size:var(--fs-sm)"><?= e($u['title']) ?></div>
                <div class="text-muted" style="font-size:var(--fs-sm)"><?= e($u['body']) ?></div>
                <div class="text-muted" style="font-size:var(--fs-xs)"><?= e(datetime_fmt($u['created_at'])) ?></div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </section>
<?php endif; ?>

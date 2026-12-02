<?php
/**
 * Reusable blog post template.
 * Expects $post array: slug, title, meta_description, excerpt,
 * date (Y-m-d), reading_time, body (array of ['h2'=>...] or ['p'=>...] or ['list'=>[...]]),
 * related (array of [label, href])
 */
if (!isset($post)) {
    throw new RuntimeException('Blog post template requires a $post array.');
}

$page_title       = $post['title'] . ' | Mart Code I.T Limited Blog';
$meta_description = $post['meta_description'];
$canonical_path   = '/blog/' . $post['slug'] . '.php';

require __DIR__ . '/header.php';
?>

<nav class="breadcrumbs" aria-label="Breadcrumb">
  <div class="container">
    <ol>
      <li><a href="/">Home</a></li>
      <li><a href="/blog.php">Blog</a></li>
      <li aria-current="page"><?= h($post['title']) ?></li>
    </ol>
  </div>
</nav>

<article class="section section--tight">
  <div class="container" style="max-width:760px;">
    <p style="color:var(--paper-ink-muted);font-size:var(--step--1);margin-bottom:0.5rem;">
      <?= h(date('d M Y', strtotime($post['date']))) ?> &middot; <?= h($post['reading_time']) ?> read
    </p>
    <h1><?= h($post['title']) ?></h1>
    <p class="lede"><?= h($post['excerpt']) ?></p>

    <div style="margin-top:2rem;">
      <?php foreach ($post['body'] as $block): ?>
        <?php if (isset($block['h2'])): ?>
          <h2><?= h($block['h2']) ?></h2>
        <?php elseif (isset($block['p'])): ?>
          <p><?= h($block['p']) ?></p>
        <?php elseif (isset($block['list'])): ?>
          <ul style="list-style:disc;padding-left:1.4rem;margin-bottom:1.2rem;">
            <?php foreach ($block['list'] as $item): ?>
              <li style="margin-bottom:0.5rem;color:var(--paper-ink-muted);"><?= h($item) ?></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>

    <div class="cta-band" style="margin-top:2.5rem;background:var(--ink-900);">
      <div>
        <h2 style="color:var(--dark-ink);">Need help with this?</h2>
        <p style="color:var(--dark-ink-muted);">Talk to MCIT about your specific project.</p>
      </div>
      <div class="cta-band__actions">
        <a href="/contact.php" class="btn btn--primary">Start a Project</a>
        <a href="#" data-whatsapp="general" class="btn btn--ghost-dark">Chat on WhatsApp</a>
      </div>
    </div>
  </div>
</article>

<?php if (!empty($post['related'])): ?>
<section class="section section--tight" style="background:var(--paper-raised);">
  <div class="container">
    <div class="section-head"><span class="pill"><span class="dot"></span> Related</span><h2>You may also find useful</h2></div>
    <div class="related-services">
      <?php foreach ($post['related'] as $r): ?>
        <a href="<?= h($r[1]) ?>"><?= h($r[0]) ?> →</a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": <?= json_encode($post['title']) ?>,
  "datePublished": "<?= h($post['date']) ?>",
  "author": {"@type": "Organization", "name": "<?= h(SITE_LEGAL_NAME) ?>"},
  "publisher": {"@type": "Organization", "name": "<?= h(SITE_LEGAL_NAME) ?>"}
}
</script>

<?php require __DIR__ . '/footer.php'; ?>

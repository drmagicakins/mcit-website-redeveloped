<?php
$page_title       = 'Blog — Insights for Nigerian Businesses | Mart Code I.T Limited';
$meta_description = 'Practical articles on websites, software and digital solutions for Nigerian businesses, schools and organisations, from Mart Code I.T Limited.';
$canonical_path   = '/blog.php';
require __DIR__ . '/includes/header.php';

$posts = [
    [
        'title' => 'How Much Does a Website Cost in Nigeria?',
        'excerpt' => 'Website prices in Nigeria vary widely because "a website" can mean very different things. Here\'s what actually drives the cost.',
        'date' => '2026-06-10',
        'href' => '/blog/how-much-does-a-website-cost-in-nigeria.php',
    ],
    [
        'title' => 'How to Choose a Website Development Company in Lagos',
        'excerpt' => 'With so many developers and agencies offering websites in Lagos, here\'s what actually matters when choosing one.',
        'date' => '2026-06-24',
        'href' => '/blog/how-to-choose-a-website-development-company-in-lagos.php',
    ],
    [
        'title' => 'Website vs Web Application: What Does Your Business Need?',
        'excerpt' => 'These terms get used interchangeably, but they solve different problems. Here\'s how to tell which one fits your situation.',
        'date' => '2026-07-02',
        'href' => '/blog/website-vs-web-application.php',
    ],
];
?>

<nav class="breadcrumbs" aria-label="Breadcrumb">
  <div class="container"><ol><li><a href="<?= h(url('/')) ?>">Home</a></li><li aria-current="page">Blog</li></ol></div>
</nav>

<section class="service-hero">
  <div class="container">
    <span class="pill"><span class="dot"></span> Blog</span>
    <h1>Practical insights for Nigerian businesses.</h1>
    <p class="lede">Articles on websites, software and digital solutions — written to help you make better decisions, not to sell you a specific package.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="portfolio-grid">
      <?php foreach ($posts as $p): ?>
      <article class="portfolio-card">
        <div class="portfolio-card__body">
          <p class="portfolio-card__industry"><?= h(date('d M Y', strtotime($p['date']))) ?></p>
          <h3><a href="<?= h($p['href']) ?>" style="color:inherit;"><?= h($p['title']) ?></a></h3>
          <p><?= h($p['excerpt']) ?></p>
          <p style="margin-top:1rem;"><a href="<?= h($p['href']) ?>" class="card__link" style="color:var(--cyan-deep);font-weight:600;">Read article →</a></p>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

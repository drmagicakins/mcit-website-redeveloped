<?php
$page_title = 'MCIT | Software That Moves Business Forward';
$meta_description = 'Mart Code International Technologies Limited builds SaaS platforms, custom software and digital experiences for businesses, churches, creators and organisations.';
$canonical_path = '/';

// Rotating hero statements, each split into a plain lead clause and a
// gradient-highlighted accent clause — the same two-tone treatment the hero
// headline already used, so the animation inherits the existing colour style
// instead of replacing it with flat white text.
// The lead keeps its trailing space; it is concatenated with the accent.
$hero_statements = [
    ['lead' => 'We build the software that ',       'accent' => 'moves your business forward.'],
    ['lead' => 'We turn complex business challenges into ', 'accent' => 'intelligent software.'],
    ['lead' => 'We create powerful SaaS products that ', 'accent' => 'simplify how you work.'],
    ['lead' => 'We help businesses ',                'accent' => 'innovate, automate and scale with technology.'],
    ['lead' => 'From bold ideas to powerful digital solutions — ', 'accent' => 'we make it happen.'],
];

// Screen-reader copy: every statement, once, as plain text. The animated
// element itself is aria-hidden so the repeated typing is never announced.
$hero_statements_text = implode(' ', array_map(
    static fn(array $s): string => $s['lead'] . $s['accent'],
    $hero_statements
));

require __DIR__ . '/includes/header.php';
?>
<section class="saas-hero">
  <div class="saas-orb saas-orb--one"></div><div class="saas-orb saas-orb--two"></div>
  <div class="container saas-hero__grid">
    <div class="saas-hero__copy" data-reveal>
      <div class="eyebrow"><span class="eyebrow__pulse"></span> SOFTWARE • SAAS • DIGITAL INNOVATION</div>
      <h1 class="hero-type" data-typewriter>
        <span class="hero-type__frame">
          <!--
            Ghost copy: one hidden span per statement, stacked in the same grid
            cell. It is invisible but participates in layout, so the headline
            reserves the height of the longest statement and the rest of the
            hero never jumps as text changes. JavaScript reads the statements
            from these spans, so the list lives in one place only.
          -->
          <span class="hero-type__ghost" aria-hidden="true"><?php foreach ($hero_statements as $statement): ?><span><?= h($statement['lead']) ?><span class="gradient-text"><?= h($statement['accent']) ?></span></span><?php endforeach; ?></span>
          <span class="hero-type__live" aria-hidden="true"><span class="hero-type__lead" data-tw-lead><?= h($hero_statements[0]['lead']) ?></span><span class="hero-type__accent gradient-text" data-tw-accent><?= h($hero_statements[0]['accent']) ?></span><span class="hero-type__cursor" data-tw-cursor></span></span>
        </span>
        <span class="visually-hidden"><?= h($hero_statements_text) ?></span>
      </h1>
      <p class="saas-hero__lead">At MCIT, we transform ideas into powerful digital solutions — from custom software and business automation to innovative SaaS platforms designed to help businesses work smarter, serve better and grow faster.</p>
      <div class="saas-hero__actions">
        <a class="saas-btn saas-btn--primary" href="<?= h(url('/solutions.php')) ?>">Explore Our Solutions <span>↗</span></a>
        <a class="saas-btn saas-btn--ghost" href="<?= h(url('/contact.php')) ?>">Let's Build Something <span>↗</span></a>
      </div>
      <div class="hero-proof"><div class="proof-avatars"><span>M</span><span>C</span><span>I</span></div><p><strong>Built with purpose.</strong><br>Designed for real-world impact.</p></div>
    </div>
    <div class="saas-hero__visual" data-reveal>
      <div class="visual-glow"></div>
      <div class="orbit orbit--outer"></div><div class="orbit orbit--inner"></div>
      <div class="hero-console">
        <div class="console-top"><div class="console-brand"><span class="console-mark">M</span><span>MCIT <small>PRODUCT ECOSYSTEM</small></span></div><span class="live-indicator">● INNOVATING</span></div>
        <div class="console-title">One vision.<br><strong>Many possibilities.</strong></div>
        <div class="console-grid">
          <div class="console-tile tile--church"><span class="tile-icon">✦</span><b>ChurchFlow</b><small>Church operations</small><span class="tile-status">LIVE</span></div>
          <div class="console-tile tile--stock"><span class="tile-icon">▦</span><b>StockPulse</b><small>Smart inventory</small><span class="tile-status soon">COMING SOON</span></div>
          <div class="console-tile tile--grow"><span class="tile-icon">↗</span><b>Growza</b><small>Digital growth</small><span class="tile-status soon">COMING SOON</span></div>
          <div class="console-tile tile--toon"><span class="tile-icon">✧</span><b>Marttoon</b><small>AI animation studio</small><span class="tile-status soon">COMING SOON</span></div>
        </div>
        <div class="console-foot"><span><i></i> Building what’s next</span><span>MCIT / 2026</span></div>
      </div>
      <div class="floating-chip chip--top"><span>✦</span> Ideas into impact</div>
      <div class="floating-chip chip--bottom"><span>↗</span> Built to scale</div>
    </div>
  </div>
  <div class="hero-bottom container"><span>SCROLL TO DISCOVER</span><span class="scroll-line"></span><span>01 / 04</span></div>
</section>

<section class="platform-section section-anchor" id="platforms">
  <div class="container">
    <div class="section-intro" data-reveal><div><span class="section-kicker">THE MCIT ECOSYSTEM</span><h2>Purpose-built platforms.<br><span class="muted-gradient">Real-world solutions.</span></h2></div><p>We are building a connected portfolio of focused software products—each designed to solve meaningful challenges and make everyday work simpler.</p></div>
    <div class="platform-grid">
      <article class="platform-card platform-card--church" data-reveal>
        <div class="platform-card__top"><span class="product-symbol">✦</span><span class="status status--live"><i></i> LIVE PLATFORM</span></div>
        <div class="platform-art art--church"><a href="https://www.churchflow.com.ng" target="_blank" rel="noopener" class="platform-shot platform-shot--scroll" aria-label="Preview of the ChurchFlow church management platform"><img src="<?= h(asset_url('images/products/churchflow-platform.png')) ?>" alt="ChurchFlow homepage showing member records, finance, attendance and subvention dashboards" width="873" height="1801" loading="lazy" decoding="async"></a></div>
        <div class="platform-card__body"><div class="product-label">CHURCH MANAGEMENT</div><h3>ChurchFlow</h3><p>A multi-tenant church management system that helps churches organise administration, activities, members and subventions in one connected workspace.</p><a href="https://www.churchflow.com.ng" target="_blank" rel="noopener" class="platform-link">Explore ChurchFlow <span>↗</span></a></div>
      </article>
      <article class="platform-card platform-card--stock" data-reveal>
        <div class="platform-card__top"><span class="product-symbol">▦</span><span class="status status--soon">COMING SOON</span></div>
        <div class="platform-art art--stock"><a href="<?= h(url('/contact.php?product=StockPulse')) ?>" class="platform-shot" aria-label="Preview of the StockPulse retail dashboard"><img src="<?= h(asset_url('images/products/stockpulse-dashboard.png')) ?>" alt="StockPulse dashboard with total sales, stock alerts, sales overview and recent transactions" width="1672" height="941" loading="lazy" decoding="async"></a></div>
        <div class="platform-card__body"><div class="product-label">INVENTORY &amp; RETAIL</div><h3>StockPulse</h3><p>A smart supermarket SaaS inventory and POS platform for tracking products, sales and stock across one or multiple branches.</p><a href="<?= h(url('/contact.php?product=StockPulse')) ?>" class="platform-link">Get product updates <span>↗</span></a></div>
      </article>
      <article class="platform-card platform-card--grow" data-reveal>
        <div class="platform-card__top"><span class="product-symbol">↗</span><span class="status status--soon">COMING SOON</span></div>
        <div class="platform-art art--grow"><a href="<?= h(url('/contact.php?product=Growza')) ?>" class="platform-shot" aria-label="Preview of the Growza social growth platform"><img src="<?= h(asset_url('images/products/growza-landing.png')) ?>" alt="Growza landing page showing social media campaign analytics, audience growth and platform performance" width="1672" height="941" loading="lazy" decoding="async"></a></div>
        <div class="platform-card__body"><div class="product-label">SOCIAL MEDIA GROWTH</div><h3>Growza</h3><p>A social media marketing platform helping creators, musicians, businesses and brands grow their digital presence with smart tools and targeted campaigns.</p><a href="<?= h(url('/contact.php?product=Growza')) ?>" class="platform-link">Join the early access list <span>↗</span></a></div>
      </article>
      <article class="platform-card platform-card--toon" data-reveal>
        <div class="platform-card__top"><span class="product-symbol">✧</span><span class="status status--soon">COMING SOON</span></div>
        <div class="platform-art art--toon"><a href="<?= h(url('/contact.php?product=Marttoon')) ?>" class="platform-shot platform-shot--crop" aria-label="Preview of the Marttoon AI animation studio"><img src="<?= h(asset_url('images/products/marttoon-brand-sheet.png')) ?>" alt="Marttoon brand overview showing its AI animation studio, social channels and platform features" width="1254" height="1254" loading="lazy" decoding="async"></a></div>
        <div class="platform-card__body"><div class="product-label">AI CREATIVE STUDIO</div><h3>Marttoon</h3><p>An easy-to-use AI animation and storytelling studio for businesses, educators, creators and marketers to bring ideas to life.</p><a href="<?= h(url('/contact.php?product=Marttoon')) ?>" class="platform-link">Be first to know <span>↗</span></a></div>
      </article>
    </div>
  </div>
</section>

<section class="statement-section">
 <div class="container statement-inner" data-reveal><span class="section-kicker">MORE THAN SOFTWARE</span><h2>Technology should remove friction—not create more of it.</h2><p>That belief shapes every product we build and every partnership we take on.</p><a href="<?= h(url('/about.php')) ?>" class="saas-btn saas-btn--light">Discover MCIT <span>↗</span></a><div class="statement-decoration">MCIT<span>.</span></div></div>
</section>

<section class="capabilities-section">
 <div class="container">
  <div class="section-intro" data-reveal><div><span class="section-kicker">WHAT WE DO</span><h2>From first idea to<br><span class="muted-gradient">future-ready product.</span></h2></div><p>Alongside our SaaS products, we partner with organisations to design, develop and support the digital systems they need to operate and grow.</p></div>
  <div class="capability-grid">
   <a href="<?= h(url('/services/software-development.php')) ?>" class="capability" data-reveal><span>01</span><div><h3>Custom Software</h3><p>Purpose-built business systems designed around your workflows.</p></div><b>↗</b></a>
   <a href="<?= h(url('/services/web-application-development.php')) ?>" class="capability" data-reveal><span>02</span><div><h3>Web Applications</h3><p>Secure, scalable web experiences for customers and teams.</p></div><b>↗</b></a>
   <a href="<?= h(url('/services/website-development.php')) ?>" class="capability" data-reveal><span>03</span><div><h3>Web Design &amp; Development</h3><p>High-performing websites that communicate your value.</p></div><b>↗</b></a>
   <a href="<?= h(url('/services/mobile-application-development.php')) ?>" class="capability" data-reveal><span>04</span><div><h3>Mobile Applications</h3><p>Useful mobile experiences that connect people to services.</p></div><b>↗</b></a>
   <a href="<?= h(url('/services/web-hosting.php')) ?>" class="capability" data-reveal><span>05</span><div><h3>Cloud, Hosting &amp; Domains</h3><p>Dependable digital infrastructure for your online presence.</p></div><b>↗</b></a>
   <a href="<?= h(url('/services/digital-marketing.php')) ?>" class="capability" data-reveal><span>06</span><div><h3>Digital Growth</h3><p>Creative and strategic digital campaigns for stronger reach.</p></div><b>↗</b></a>
  </div>
 </div>
</section>

<section class="process-section">
 <div class="container process-layout"><div data-reveal><span class="section-kicker">HOW WE BUILD</span><h2>Clear thinking.<br><span class="muted-gradient">Exceptional execution.</span></h2><p class="process-lede">Great technology starts with understanding the people and problems behind it. Our process keeps the outcome in focus at every stage.</p><a href="<?= h(url('/contact.php')) ?>" class="platform-link">Start a conversation <span>↗</span></a></div>
 <div class="process-steps"><div class="process-step" data-reveal><span>01</span><div><h3>Understand</h3><p>We listen, research and define the real problem to solve.</p></div></div><div class="process-step" data-reveal><span>02</span><div><h3>Shape</h3><p>We map the experience, scope and technical direction.</p></div></div><div class="process-step" data-reveal><span>03</span><div><h3>Build</h3><p>We design, engineer and test with quality at the centre.</p></div></div><div class="process-step" data-reveal><span>04</span><div><h3>Launch &amp; evolve</h3><p>We deploy, support and improve as your needs grow.</p></div></div></div></div>
</section>

<section class="closing-cta"><div class="container closing-cta__inner" data-reveal><div><span class="section-kicker">LET’S MAKE IT HAPPEN</span><h2>Your next big idea<br>deserves great technology.</h2><p>Tell us what you are working on. We would love to help you move it forward.</p></div><a href="<?= h(url('/contact.php')) ?>" class="saas-btn saas-btn--primary">Talk to our team <span>↗</span></a></div></section>
<script src="<?= h(versioned_asset('js/saas-refresh.js')) ?>" defer></script>
<script src="<?= h(versioned_asset('js/hero-typewriter.js')) ?>" defer></script>
<?php require __DIR__ . '/includes/footer.php'; ?>

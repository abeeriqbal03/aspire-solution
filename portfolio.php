<?php
/**
 * Aspire Solution — Portfolio Page
 */
$pageTitle = 'Portfolio | Aspire Solution — Our Best Work';
$metaDesc  = 'Browse Aspire Solution\'s portfolio of web development, ecommerce, software, and digital marketing projects. See how we deliver results for clients across industries.';
include 'includes/header.php';

$projects = [
  ['emoji'=>'🏥','title'=>'HealthCare Patient Portal',    'cat'=>'software',  'tag'=>'PHP / MySQL',     'desc'=>'End-to-end patient management system with electronic health records, lab reports, and billing.', 'tech'=>['PHP','MySQL','Bootstrap']],
  ['emoji'=>'👗','title'=>'Fashion Ecommerce Store',       'cat'=>'ecom',      'tag'=>'Shopify',          'desc'=>'Premium clothing brand with a custom Shopify theme, product filters, and integrated reviews.', 'tech'=>['Shopify','Liquid','CSS']],
  ['emoji'=>'🏢','title'=>'Corporate Website — Law Firm',  'cat'=>'web',       'tag'=>'Web Development',  'desc'=>'Multi-page professional website with a case management inquiry system.', 'tech'=>['PHP','HTML5','CSS3']],
  ['emoji'=>'📦','title'=>'Inventory ERP System',          'cat'=>'software',  'tag'=>'Custom PHP ERP',   'desc'=>'Real-time inventory system with multi-warehouse management, barcode scanning, and reporting dashboard.', 'tech'=>['PHP','MySQL','Ajax']],
  ['emoji'=>'🌿','title'=>'Organic Products Store',        'cat'=>'ecom',      'tag'=>'WooCommerce',      'desc'=>'Natural products ecommerce with WhatsApp ordering, categories, and a custom checkout flow.', 'tech'=>['WordPress','WooCommerce','PHP']],
  ['emoji'=>'📈','title'=>'SEO Campaign — 3x ROI',         'cat'=>'marketing', 'tag'=>'SEO / SEM',        'desc'=>'Grew organic traffic 300% and tripled qualified leads in 4 months for a retail client.', 'tech'=>['SEO','Analytics','GMB']],
  ['emoji'=>'🍕','title'=>'Restaurant POS System',         'cat'=>'software',  'tag'=>'POS Software',     'desc'=>'Full-featured POS with table management, kitchen display, and sales analytics for a restaurant chain.', 'tech'=>['PHP','MySQL','JS']],
  ['emoji'=>'📱','title'=>'Meta Ads Campaign — FMCG',      'cat'=>'marketing', 'tag'=>'Meta Ads',         'desc'=>'Facebook & Instagram ad campaigns that drove 5x ROAS for a consumer goods brand.', 'tech'=>['Meta Ads','Pixel','Analytics']],
  ['emoji'=>'🏗️','title'=>'Construction Company Website',  'cat'=>'web',       'tag'=>'Web Development',  'desc'=>'Premium corporate site with project gallery, testimonials, and team showcase.', 'tech'=>['PHP','HTML5','CSS3']],
];
?>

<!-- Page Banner -->
<section class="page-banner" aria-label="Portfolio page banner">
  <div class="container">
    <h1>Our Portfolio</h1>
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="/index.php">Home</a>
      <span>›</span>
      <span>Portfolio</span>
    </nav>
  </div>
</section>

<!-- Portfolio Grid -->
<section class="section-pad portfolio-page" style="background:var(--gray-100);" aria-label="Portfolio projects">
  <div class="container">
    <div class="text-center reveal">
      <span class="section-tag">OUR WORK</span>
      <h2 class="section-title">Projects We've Built & Launched</h2>
      <p class="section-subtitle">A showcase of real results we've delivered — across industries, technologies, and business goals.</p>
    </div>

    <!-- Filter -->
    <div class="portfolio-filter" role="group" aria-label="Filter projects">
      <button class="filter-btn active" data-filter="all"       id="filter-all">All</button>
      <button class="filter-btn"        data-filter="web"       id="filter-web">Web Dev</button>
      <button class="filter-btn"        data-filter="ecom"      id="filter-ecom">Ecommerce</button>
      <button class="filter-btn"        data-filter="software"  id="filter-software">Software</button>
      <button class="filter-btn"        data-filter="marketing" id="filter-marketing">Marketing</button>
    </div>

    <!-- Grid -->
    <div class="portfolio-grid">
      <?php foreach ($projects as $i => $p): ?>
        <div class="portfolio-card reveal" data-cat="<?= $p['cat'] ?>" style="transition-delay:<?= ($i%3)*.1 ?>s"
             tabindex="0" role="article" aria-label="<?= htmlspecialchars($p['title']) ?>">
          <div class="portfolio-bg" style="font-size:5rem;"><?= $p['emoji'] ?></div>
          <div class="portfolio-overlay">
            <h4><?= htmlspecialchars($p['title']) ?></h4>
            <p><?= htmlspecialchars($p['desc']) ?></p>
            <div style="display:flex;gap:6px;flex-wrap:wrap;justify-content:center;margin-bottom:12px;">
              <?php foreach ($p['tech'] as $t): ?>
                <span style="background:rgba(255,255,255,.1);color:rgba(255,255,255,.8);font-size:.72rem;padding:3px 10px;border-radius:50px;"><?= $t ?></span>
              <?php endforeach; ?>
            </div>
            <span class="portfolio-tag"><?= htmlspecialchars($p['tag']) ?></span>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="text-center" style="margin-top:56px;">
      <p style="color:var(--gray-500);margin-bottom:20px;">Ready to be our next success story?</p>
      <a href="/contact.php" class="btn btn-primary btn-lg" id="portfolio-cta">
        Start Your Project <i class="bi bi-arrow-right"></i>
      </a>
    </div>
  </div>
</section>

<!-- Testimonials -->
<section class="testimonials-section section-pad" aria-label="Testimonials">
  <div class="container">
    <div class="text-center reveal">
      <span class="section-tag">CLIENT STORIES</span>
      <h2 class="section-title">The Results Our Clients Love</h2>
    </div>
    <div class="testimonials-slider" style="margin-top:48px;">
      <div class="testimonials-track">
        <?php
        $testimonials = [
          ['text'=>'Aspire Solution delivered our ERP system on time and under budget. The team was professional, responsive, and deeply skilled. Highly recommended!', 'name'=>'Raza Hussain', 'role'=>'MD, FastTrack Logistics', 'init'=>'RH', 'stars'=>5],
          ['text'=>'Our Shopify store is generating 5x the revenue we expected. Amazing design work and seamless integration. Best agency we\'ve ever worked with.', 'name'=>'Maria Noor', 'role'=>'Owner, StyleVault', 'init'=>'MN', 'stars'=>5],
          ['text'=>'The Meta Ads campaign they ran for us drove incredible ROAS. Clear reporting, fast communication, and results that speak for themselves.', 'name'=>'Omar Sheikh', 'role'=>'Marketing Director, PrimeFMCG', 'init'=>'OS', 'stars'=>5],
        ];
        foreach ($testimonials as $t): ?>
          <div class="testimonial-slide">
            <div class="testimonial-card">
              <div class="stars"><?= str_repeat('★', $t['stars']) ?></div>
              <p class="testimonial-text">"<?= htmlspecialchars($t['text']) ?>"</p>
              <div class="testimonial-author">
                <div class="author-avatar"><?= $t['init'] ?></div>
                <div>
                  <div class="author-name"><?= htmlspecialchars($t['name']) ?></div>
                  <div class="author-role"><?= htmlspecialchars($t['role']) ?></div>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="slider-controls">
        <button class="slider-btn slider-btn-prev" aria-label="Previous"><i class="bi bi-arrow-left"></i></button>
        <div class="slider-dots">
          <?php for ($i = 0; $i < count($testimonials); $i++): ?>
            <button class="slider-dot <?= $i===0?'active':'' ?>" aria-label="Slide <?=$i+1?>"></button>
          <?php endfor; ?>
        </div>
        <button class="slider-btn slider-btn-next" aria-label="Next"><i class="bi bi-arrow-right"></i></button>
      </div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>

<?php
/**
 * Aspire Solution — Services Page
 */
$pageTitle = 'Our Services | Aspire Solution — Web, Software & Digital Marketing';
$metaDesc  = 'Explore all services offered by Aspire Solution: Website Development, Ecommerce, Shopify, PHP Software, SEO, Social Media Marketing, Meta Ads, Branding, POS & ERP Systems.';
include 'includes/header.php';

$services = [
  [
    'icon'=>'🌐','title'=>'Website Development',
    'tag'=>'Web','color'=>'#0a57e8',
    'desc'=>'We build beautiful, fast, and SEO-friendly websites tailored to your brand. From simple landing pages to complex multi-page corporate sites — our websites are designed to convert visitors into paying customers.',
    'features'=>['Custom HTML/CSS/JS & PHP Backend','Mobile-First Responsive Design','SEO & Speed Optimized','Contact Forms & CMS Integration','SSL & Security Ready','Ongoing Maintenance Available'],
  ],
  [
    'icon'=>'🛒','title'=>'Ecommerce Development',
    'tag'=>'Ecommerce','color'=>'#7c3aed',
    'desc'=>'Launch a high-performance online store that sells 24/7. We integrate secure payment gateways, smart inventory systems, and seamless checkout experiences.',
    'features'=>['WooCommerce & Custom PHP Stores','Secure Payment Gateways (Stripe, JazzCash, EasyPaisa)','Product Catalog & Search','Order Management System','Customer Accounts & Reviews','Performance Optimized'],
  ],
  [
    'icon'=>'🏪','title'=>'Shopify Store Development',
    'tag'=>'Shopify','color'=>'#059669',
    'desc'=>'Expert Shopify development and customization. We create stunning themes, custom apps, and migration services that turn your Shopify store into a sales machine.',
    'features'=>['Custom Shopify Theme Design','App Development & Integration','Shopify Migration','Product Listing & Optimization','Conversion Rate Optimization','Multi-Currency & International Setup'],
  ],
  [
    'icon'=>'⚙️','title'=>'Custom PHP Development',
    'tag'=>'PHP','color'=>'#0891b2',
    'desc'=>'Bespoke PHP web applications built with clean, scalable architecture. From small tools to large enterprise systems — we write code that lasts.',
    'features'=>['MVC Architecture & Clean Code','MySQL / MariaDB Database Design','REST API Development','User Authentication & Roles','AJAX / Real-Time Features','Full Testing & Documentation'],
  ],
  [
    'icon'=>'📈','title'=>'SEO Services',
    'tag'=>'SEO','color'=>'#d97706',
    'desc'=>'Data-driven SEO strategies that improve your rankings, drive organic traffic, and generate quality leads. We focus on long-term, sustainable results.',
    'features'=>['Technical SEO Audit & Fixes','On-Page & Off-Page Optimization','Keyword Research & Strategy','Local SEO & Google My Business','Monthly Reporting & Analytics','Content & Link Building'],
  ],
  [
    'icon'=>'📱','title'=>'Social Media Marketing',
    'tag'=>'SMM','color'=>'#dc2626',
    'desc'=>'Grow your brand on Facebook, Instagram, LinkedIn, and TikTok with compelling content and strategic campaigns that engage your target audience.',
    'features'=>['Profile Setup & Optimization','Content Strategy & Calendar','Graphic Design & Copywriting','Community Management','Engagement Analytics','Influencer Collaboration Support'],
  ],
  [
    'icon'=>'📣','title'=>'Meta Ads Campaigns',
    'tag'=>'Paid Ads','color'=>'#0a57e8',
    'desc'=>'Get maximum ROI from your Facebook & Instagram advertising budget with expertly crafted ad campaigns, precise audience targeting, and continuous optimization.',
    'features'=>['Campaign Strategy & Setup','Custom Audience & Retargeting','Creative Ad Design','A/B Testing','Pixel Setup & Conversion Tracking','Detailed ROI Reporting'],
  ],
  [
    'icon'=>'🎨','title'=>'Branding & Design',
    'tag'=>'Design','color'=>'#7c3aed',
    'desc'=>'Build a brand that people remember. We create visual identities — logos, color systems, typography, and brand guidelines — that communicate your unique value.',
    'features'=>['Logo Design & Brand Identity','Brand Style Guide','Business Cards & Stationery','Social Media Kit','Banner & Marketing Materials','Packaging Design'],
  ],
  [
    'icon'=>'🖥️','title'=>'POS Software',
    'tag'=>'POS','color'=>'#059669',
    'desc'=>'Custom Point-of-Sale systems for retail stores, restaurants, and service businesses — built with PHP/MySQL for reliability, speed, and ease of use.',
    'features'=>['Product & Inventory Management','Receipt Printing','Sales Reports & Analytics','Customer Management','Multi-Staff Login & Permissions','Offline Mode Support'],
  ],
  [
    'icon'=>'📦','title'=>'Inventory Management System',
    'tag'=>'Software','color'=>'#0891b2',
    'desc'=>'Real-time inventory tracking and management software that eliminates stock errors, automates reordering, and gives you complete visibility across your supply chain.',
    'features'=>['Multi-Warehouse Support','Barcode / QR Code Integration','Low Stock Alerts','Purchase & Sales Orders','Reporting Dashboard','Supplier & Customer Management'],
  ],
  [
    'icon'=>'🏢','title'=>'Custom ERP / CRM Systems',
    'tag'=>'Enterprise','color'=>'#d97706',
    'desc'=>'End-to-end enterprise resource planning and customer relationship management systems, custom-built to match your exact business workflows.',
    'features'=>['HR & Payroll Management','Sales & CRM Pipeline','Finance & Accounting','Project & Task Management','Custom Reporting & KPIs','Role-Based Access Control'],
  ],
];
?>

<!-- Page Banner -->
<section class="page-banner" aria-label="Services page banner">
  <div class="container">
    <h1>Our Services</h1>
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="/index.php">Home</a>
      <span>›</span>
      <span>Services</span>
    </nav>
  </div>
</section>

<!-- Services Grid -->
<section class="section-pad" style="background:var(--white);" aria-label="All services">
  <div class="container">
    <div class="text-center reveal">
      <span class="section-tag">WHAT WE OFFER</span>
      <h2 class="section-title">Complete Digital Solutions</h2>
      <p class="section-subtitle">11 specialized services designed to help your business grow, compete, and succeed in the digital world.</p>
    </div>

    <div style="display:flex;flex-direction:column;gap:32px;margin-top:56px;">
      <?php foreach ($services as $i => $s): ?>
        <div class="service-card reveal" style="display:flex;align-items:flex-start;gap:28px;padding:40px;flex-direction:<?= $i % 2 === 0 ? 'row' : 'row-reverse' ?>;">
          <div style="flex-shrink:0;">
            <div class="svc-icon" style="background:<?= $s['color'] ?>1a;color:<?= $s['color'] ?>;width:80px;height:80px;font-size:2.2rem;">
              <?= $s['icon'] ?>
            </div>
          </div>
          <div style="flex:1;">
            <span style="display:inline-block;background:<?= $s['color'] ?>1a;color:<?= $s['color'] ?>;font-size:.75rem;font-weight:700;letter-spacing:1px;text-transform:uppercase;padding:4px 12px;border-radius:50px;margin-bottom:10px;">
              <?= $s['tag'] ?>
            </span>
            <h3 style="font-size:1.4rem;margin-bottom:10px;"><?= htmlspecialchars($s['title']) ?></h3>
            <p style="color:var(--gray-500);line-height:1.8;margin-bottom:20px;"><?= htmlspecialchars($s['desc']) ?></p>
            <ul style="display:grid;grid-template-columns:repeat(2,1fr);gap:8px;">
              <?php foreach ($s['features'] as $f): ?>
                <li style="display:flex;align-items:center;gap:8px;font-size:.88rem;color:var(--gray-700);">
                  <span style="color:var(--primary);font-weight:700;">✓</span><?= htmlspecialchars($f) ?>
                </li>
              <?php endforeach; ?>
            </ul>
            <a href="/contact.php" class="btn btn-primary" style="margin-top:24px;" id="svc-cta-<?= $i ?>">
              Request This Service <i class="bi bi-arrow-right"></i>
            </a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Why Choose Us -->
<section class="why-section section-pad" aria-label="Why choose us">
  <div class="container">
    <div class="text-center reveal">
      <span class="section-tag" style="background:rgba(10,87,232,.2);color:#67b0ff;">OUR STRENGTHS</span>
      <h2 class="section-title text-white">Why Aspire Solution Stands Out</h2>
    </div>
    <div class="why-grid" style="margin-top:48px;">
      <?php
      $whys = [
        ['icon'=>'👨‍💻','title'=>'Expert Team','desc'=>'Senior developers, designers, and marketers with years of real-world experience.'],
        ['icon'=>'⚡','title'=>'Fast Delivery','desc'=>'Agile processes and dedicated project managers ensure on-time delivery.'],
        ['icon'=>'🔒','title'=>'Secure Code','desc'=>'Security best practices built into every line of code we write.'],
        ['icon'=>'💰','title'=>'Best Value','desc'=>'Premium quality at competitive prices — maximum ROI guaranteed.'],
        ['icon'=>'📊','title'=>'Data-Driven','desc'=>'Every decision backed by analytics, research, and measurable results.'],
        ['icon'=>'🤝','title'=>'Long-Term Partner','desc'=>'We build lasting relationships with ongoing support and growth consulting.'],
      ];
      foreach ($whys as $i => $w): ?>
        <div class="why-card reveal" style="transition-delay:<?= ($i%3)*.1 ?>s">
          <div class="why-icon"><?= $w['icon'] ?></div>
          <h3 class="why-title"><?= $w['title'] ?></h3>
          <p class="why-desc"><?= $w['desc'] ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-banner" aria-label="Services CTA">
  <div class="container">
    <h2>Not Sure Which Service You Need?</h2>
    <p>Book a free consultation and let our experts guide you to the right solution.</p>
    <div class="cta-banner-actions">
      <a href="/contact.php" class="btn btn-white btn-lg" id="services-cta">Book Free Consultation <i class="bi bi-arrow-right"></i></a>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>

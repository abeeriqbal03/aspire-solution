<?php
/**
 * Aspire Solution — Pricing Page
 */
$pageTitle = 'Pricing Plans | Aspire Solution — Affordable & Transparent';
$metaDesc  = 'Explore Aspire Solution\'s transparent pricing plans for web development, software, and digital marketing. Starter, Business, and Enterprise packages available.';
include 'includes/header.php';
?>

<!-- Page Banner -->
<section class="page-banner" aria-label="Pricing page banner">
  <div class="container">
    <h1>Pricing Plans</h1>
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="/index.php">Home</a>
      <span>›</span>
      <span>Pricing</span>
    </nav>
  </div>
</section>

<!-- Pricing Cards -->
<section class="pricing-section section-pad" aria-label="Pricing plans">
  <div class="container">
    <div class="text-center reveal">
      <span class="section-tag">INVEST IN GROWTH</span>
      <h2 class="section-title">Transparent, Affordable Pricing</h2>
      <p class="section-subtitle">No hidden fees or surprises. Get premium quality at prices that make sense for your business stage.</p>
    </div>

    <div class="pricing-grid" style="margin-top:56px;">
      <!-- Starter -->
      <div class="pricing-card reveal">
        <div class="pricing-name">🚀 Starter</div>
        <div class="pricing-price">Custom</div>
        <div class="pricing-period">Starting from <strong style="color:var(--primary)">PKR 25,000</strong></div>
        <div class="pricing-divider"></div>
        <p style="font-size:.88rem;color:var(--gray-500);margin-bottom:24px;line-height:1.7;">Perfect for startups and small businesses looking for a professional online presence.</p>
        <ul class="pricing-features">
          <li class="pf-item"><span class="pf-chk">✓</span> Up to 5 Pages</li>
          <li class="pf-item"><span class="pf-chk">✓</span> Mobile Responsive Design</li>
          <li class="pf-item"><span class="pf-chk">✓</span> Contact Form (PHP)</li>
          <li class="pf-item"><span class="pf-chk">✓</span> Basic SEO Setup</li>
          <li class="pf-item"><span class="pf-chk">✓</span> Google Analytics</li>
          <li class="pf-item"><span class="pf-chk">✓</span> 1 Month Free Support</li>
          <li class="pf-item"><span class="pf-x">✗</span> Custom Admin Panel</li>
          <li class="pf-item"><span class="pf-x">✗</span> Ecommerce Features</li>
          <li class="pf-item"><span class="pf-x">✗</span> Marketing Services</li>
        </ul>
        <a href="/contact.php" class="btn btn-outline" style="color:var(--primary);border-color:var(--primary);width:100%;justify-content:center;margin-top:8px;" id="get-starter">
          Get Started →
        </a>
      </div>

      <!-- Business (Featured) -->
      <div class="pricing-card featured reveal" style="transition-delay:.1s">
        <div class="pricing-badge-pop">⭐ Most Popular</div>
        <div class="pricing-name">💼 Business</div>
        <div class="pricing-price">Custom</div>
        <div class="pricing-period">Starting from <strong style="color:var(--accent)">PKR 60,000</strong></div>
        <div class="pricing-divider"></div>
        <p style="font-size:.88rem;color:rgba(255,255,255,.6);margin-bottom:24px;line-height:1.7;">For growing businesses that need advanced features, ecommerce, or a powerful digital marketing presence.</p>
        <ul class="pricing-features">
          <li class="pf-item"><span class="pf-chk">✓</span> Up to 15 Pages</li>
          <li class="pf-item"><span class="pf-chk">✓</span> Ecommerce / Store</li>
          <li class="pf-item"><span class="pf-chk">✓</span> Custom Admin Panel</li>
          <li class="pf-item"><span class="pf-chk">✓</span> Payment Gateway</li>
          <li class="pf-item"><span class="pf-chk">✓</span> Full SEO Optimization</li>
          <li class="pf-item"><span class="pf-chk">✓</span> Social Media Setup (2 platforms)</li>
          <li class="pf-item"><span class="pf-chk">✓</span> 3 Months Free Support</li>
          <li class="pf-item"><span class="pf-chk">✓</span> Speed & Security Hardening</li>
          <li class="pf-item"><span class="pf-chk">✓</span> Advanced Analytics</li>
        </ul>
        <a href="/contact.php" class="btn btn-primary" style="width:100%;justify-content:center;margin-top:8px;" id="get-business">
          Get Business →
        </a>
      </div>

      <!-- Enterprise -->
      <div class="pricing-card reveal" style="transition-delay:.2s">
        <div class="pricing-name">🏢 Enterprise</div>
        <div class="pricing-price">Custom</div>
        <div class="pricing-period">Starting from <strong style="color:var(--primary)">PKR 150,000</strong></div>
        <div class="pricing-divider"></div>
        <p style="font-size:.88rem;color:var(--gray-500);margin-bottom:24px;line-height:1.7;">For established businesses needing enterprise software, full digital marketing suites, and dedicated support.</p>
        <ul class="pricing-features">
          <li class="pf-item"><span class="pf-chk">✓</span> Unlimited Pages</li>
          <li class="pf-item"><span class="pf-chk">✓</span> Custom ERP / CRM / POS</li>
          <li class="pf-item"><span class="pf-chk">✓</span> Full Digital Marketing Suite</li>
          <li class="pf-item"><span class="pf-chk">✓</span> Meta Ads Management</li>
          <li class="pf-item"><span class="pf-chk">✓</span> Dedicated Project Manager</li>
          <li class="pf-item"><span class="pf-chk">✓</span> 24/7 Priority Support</li>
          <li class="pf-item"><span class="pf-chk">✓</span> 12 Months Maintenance</li>
          <li class="pf-item"><span class="pf-chk">✓</span> Custom API & Integrations</li>
          <li class="pf-item"><span class="pf-chk">✓</span> SLA Agreement</li>
        </ul>
        <a href="/contact.php" class="btn btn-outline" style="color:var(--primary);border-color:var(--primary);width:100%;justify-content:center;margin-top:8px;" id="get-enterprise">
          Get Enterprise →
        </a>
      </div>
    </div>

    <div class="reveal" style="margin-top:48px;background:var(--blue-soft);border-radius:var(--radius-md);padding:32px;text-align:center;border:1px solid var(--gray-200);">
      <h3 style="font-size:1.2rem;margin-bottom:8px;">💡 Need a Custom Quote?</h3>
      <p style="color:var(--gray-500);margin-bottom:20px;">Every project is unique. Contact us and we'll build a tailored package that fits your exact requirements and budget.</p>
      <a href="/contact.php" class="btn btn-primary" id="pricing-custom-quote">Request Custom Quote <i class="bi bi-arrow-right"></i></a>
    </div>
  </div>
</section>

<!-- FAQ Section -->
<section class="section-pad" style="background:var(--white);" aria-label="Frequently Asked Questions">
  <div class="container">
    <div class="text-center reveal">
      <span class="section-tag">FAQ</span>
      <h2 class="section-title">Frequently Asked Questions</h2>
      <p class="section-subtitle">Got questions? We've got clear, honest answers.</p>
    </div>
    <div class="faq-list" style="margin-top:48px;">
      <?php
      $faqs = [
        ['q'=>'How long does it take to build a website?',
         'a'=>'A basic website takes 1–2 weeks. Ecommerce stores and custom software typically range from 3–8 weeks depending on complexity. We always provide a clear timeline before starting.'],
        ['q'=>'Do you provide hosting and domain services?',
         'a'=>'Yes! We can assist with domain registration and hosting setup. We work with reliable hosting providers and can manage everything for you.'],
        ['q'=>'What happens after the website is launched?',
         'a'=>'All our packages include a free support period post-launch. We also offer monthly maintenance retainers for ongoing updates, security patches, and performance monitoring.'],
        ['q'=>'Can I update the website content myself?',
         'a'=>'Yes. We build easy-to-use admin panels or CMS integrations so you can update text, images, prices, and more without any technical knowledge.'],
        ['q'=>'Do you offer SEO services with web development?',
         'a'=>'Absolutely. All our websites are built with SEO fundamentals in place. We also offer dedicated SEO packages to improve your rankings and drive organic traffic.'],
        ['q'=>'How do I get started with Aspire Solution?',
         'a'=>'Simply contact us via the form, WhatsApp, or email. We\'ll schedule a free consultation to understand your requirements and provide a tailored proposal within 24 hours.'],
        ['q'=>'Do you work with international clients?',
         'a'=>'Yes! We serve clients globally. Our team communicates professionally in English and we\'re comfortable working across time zones.'],
      ];
      foreach ($faqs as $i => $faq): ?>
        <div class="faq-item reveal" style="transition-delay:<?= $i*.05 ?>s">
          <div class="faq-question" id="faq-q-<?= $i ?>" role="button" tabindex="0" aria-expanded="false">
            <?= htmlspecialchars($faq['q']) ?>
            <span class="faq-icon" aria-hidden="true">+</span>
          </div>
          <div class="faq-answer" id="faq-a-<?= $i ?>" role="region"><?= htmlspecialchars($faq['a']) ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-banner" aria-label="Pricing CTA">
  <div class="container">
    <h2>Still Have Questions?</h2>
    <p>Book a free consultation and let's find the perfect solution for your business.</p>
    <div class="cta-banner-actions">
      <a href="/contact.php" class="btn btn-white btn-lg" id="pricing-page-cta">
        Book Free Consultation <i class="bi bi-arrow-right"></i>
      </a>
      <a href="https://wa.me/923XXXXXXXXX" class="btn btn-outline btn-lg" target="_blank" rel="noopener" id="pricing-whatsapp">
        <i class="bi bi-whatsapp"></i> WhatsApp Us
      </a>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>

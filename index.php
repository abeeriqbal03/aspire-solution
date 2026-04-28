<?php
/**
 * Aspire Solution — Home Page
 */
$pageTitle = 'Aspire Solution | Smart Digital Growth Starts Here';
$metaDesc  = 'Aspire Solution is a premium digital agency in Pakistan offering Web Development, Ecommerce, SEO, Digital Marketing, and Custom Software Development. Get started today!';
include 'includes/header.php';
?>

<!-- ===================== HERO ===================== -->
<section class="hero" id="home" aria-label="Hero section">
  <!-- Background shapes -->
  <div class="hero-bg-shapes" aria-hidden="true">
    <div class="shape shape-1"></div>
    <div class="shape shape-2"></div>
    <div class="shape shape-3"></div>
    <div class="shape shape-4"></div>
  </div>

  <div class="container">
    <div class="hero-content">
      <!-- Text -->
      <div class="hero-text">
        <div class="hero-badge">
          <span class="badge-dot"></span>
          Pakistan's Fastest-Growing Digital Agency
        </div>
        <h1 class="hero-h1">
          Smart Digital<br>
          <span class="highlight">Growth Starts</span><br>
          Here.
        </h1>
        <p class="hero-subtitle">
          We design, develop, and market premium digital products that transform startups and businesses into powerful online brands.
        </p>
        <div class="hero-actions">
          <a href="/contact.php" class="btn btn-primary btn-lg" id="hero-get-started">
            Get Started <i class="bi bi-arrow-right"></i>
          </a>
          <a href="/contact.php#form" class="btn btn-outline btn-lg" id="hero-consultation">
            <i class="bi bi-calendar3"></i> Book Free Consultation
          </a>
        </div>
      </div>

      <!-- Visual Card -->
      <div class="hero-visual">
        <div class="hero-card-float">
          <div class="stat-grid">
            <div class="hero-stat">
              <span class="stat-n"><span data-count="200" data-suffix="+">200+</span></span>
              <span class="stat-l">Projects Delivered</span>
            </div>
            <div class="hero-stat">
              <span class="stat-n"><span data-count="50" data-suffix="+">50+</span></span>
              <span class="stat-l">Happy Clients</span>
            </div>
            <div class="hero-stat">
              <span class="stat-n"><span data-count="5" data-suffix="+">5+</span></span>
              <span class="stat-l">Years Experience</span>
            </div>
            <div class="hero-stat">
              <span class="stat-n"><span data-count="98" data-suffix="%">98%</span></span>
              <span class="stat-l">Client Satisfaction</span>
            </div>
          </div>
          <div class="hero-trusted">
            <div class="hero-trusted-avatars">
              <span>AK</span>
              <span>SM</span>
              <span>RH</span>
              <span>MN</span>
            </div>
            <p><strong>50+ businesses</strong> trust Aspire Solution</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===================== STATS BAR ===================== -->
<section class="stats-bar" aria-label="Company statistics">
  <div class="container">
    <div class="stats-grid">
      <div class="stat-item reveal">
        <div class="stat-value"><span data-count="200" data-suffix="+">200+</span></div>
        <div class="stat-desc">Projects Completed</div>
      </div>
      <div class="stat-item reveal" style="transition-delay:.1s">
        <div class="stat-value"><span data-count="50" data-suffix="+">50+</span></div>
        <div class="stat-desc">Satisfied Clients</div>
      </div>
      <div class="stat-item reveal" style="transition-delay:.2s">
        <div class="stat-value"><span data-count="5" data-suffix="+">5+</span></div>
        <div class="stat-desc">Years in Business</div>
      </div>
      <div class="stat-item reveal" style="transition-delay:.3s">
        <div class="stat-value"><span data-count="98" data-suffix="%">98%</span></div>
        <div class="stat-desc">Satisfaction Rate</div>
      </div>
    </div>
  </div>
</section>

<!-- ===================== ABOUT SNIPPET ===================== -->
<section class="about-section section-pad" id="about" aria-label="About Aspire Solution">
  <div class="container">
    <div class="about-grid">
      <!-- Image Side -->
      <div class="about-image-wrap reveal-left">
        <div class="about-image-box">
          <div class="about-icon-big" aria-hidden="true">💡</div>
          <div class="about-year-badge">
            <div class="yr">5+</div>
            <div>
              <strong>Years of Excellence</strong>
              <p style="color:rgba(255,255,255,.55);font-size:.82rem;margin-top:2px;">Delivering Digital Success</p>
            </div>
          </div>
        </div>
        <div class="about-float-card" aria-hidden="true">
          <div class="fc-icon">🏆</div>
          <div>
            <p>Trusted By</p>
            <strong>50+ Businesses</strong>
          </div>
        </div>
      </div>

      <!-- Text Side -->
      <div class="about-text reveal-right">
        <span class="section-tag">WHO WE ARE</span>
        <h2 class="section-title">Your Trusted Digital Growth Partner</h2>
        <p class="section-subtitle">
          Aspire Solution is a full-service digital agency based in Pakistan. We help startups, SMEs, and enterprises build powerful digital presences — from stunning websites to custom enterprise software.
        </p>
        <div class="about-checks">
          <div class="about-check">
            <span class="chk-icon">✓</span>
            Premium Web & Ecommerce Development
          </div>
          <div class="about-check">
            <span class="chk-icon">✓</span>
            Results-Driven Digital Marketing & SEO
          </div>
          <div class="about-check">
            <span class="chk-icon">✓</span>
            Custom PHP Software — POS, ERP & CRM
          </div>
          <div class="about-check">
            <span class="chk-icon">✓</span>
            Branding, Shopify & Social Media Management
          </div>
          <div class="about-check">
            <span class="chk-icon">✓</span>
            Long-Term Support & Partnership
          </div>
        </div>
        <a href="/about.php" class="btn btn-primary" id="about-learn-more">
          Learn More About Us <i class="bi bi-arrow-right"></i>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- ===================== SERVICES ===================== -->
<section class="services-section section-pad" id="services" aria-label="Our Services">
  <div class="container">
    <div class="text-center reveal">
      <span class="section-tag">WHAT WE DO</span>
      <h2 class="section-title">Comprehensive Digital Services</h2>
      <p class="section-subtitle">From pixel-perfect websites to enterprise-grade software systems — we deliver end-to-end digital solutions tailored for your business.</p>
    </div>
    <div class="services-grid">
      <?php
      $services = [
        ['icon'=>'🌐','title'=>'Website Development',          'desc'=>'Professional, fast, and SEO-friendly websites that convert visitors into customers.'],
        ['icon'=>'🛒','title'=>'Ecommerce Development',        'desc'=>'Full-featured online stores with secure payment gateways and inventory management.'],
        ['icon'=>'🏪','title'=>'Shopify Store Development',    'desc'=>'Custom Shopify themes, apps, and migrations for scalable ecommerce businesses.'],
        ['icon'=>'⚙️','title'=>'Custom PHP Development',       'desc'=>'Bespoke PHP applications built to your exact specifications with clean, scalable code.'],
        ['icon'=>'📈','title'=>'SEO Services',                 'desc'=>'Data-driven SEO strategies that rank your business on Page 1 of Google, organically.'],
        ['icon'=>'📱','title'=>'Social Media Marketing',       'desc'=>'Engaging content, community management, and growth strategies across all platforms.'],
        ['icon'=>'📣','title'=>'Meta Ads Campaigns',           'desc'=>'High-ROI Facebook & Instagram ad campaigns with precise audience targeting.'],
        ['icon'=>'🎨','title'=>'Branding & Design',            'desc'=>'Memorable logos, brand identities, and visual systems that make you stand out.'],
        ['icon'=>'🖥️','title'=>'POS Software',                 'desc'=>'Custom Point-of-Sale systems for retail, restaurants, and service businesses.'],
        ['icon'=>'📦','title'=>'Inventory Management',         'desc'=>'Powerful inventory tracking systems with real-time reporting and alerts.'],
        ['icon'=>'🏢','title'=>'Custom ERP / CRM Systems',     'desc'=>'End-to-end enterprise software solutions tailored to your business workflows.'],
      ];
      foreach ($services as $i => $s): ?>
        <div class="service-card reveal" style="transition-delay:<?= ($i % 3) * 0.1 ?>s">
          <div class="svc-icon" aria-hidden="true"><?= $s['icon'] ?></div>
          <h3 class="svc-title"><?= htmlspecialchars($s['title']) ?></h3>
          <p class="svc-desc"><?= htmlspecialchars($s['desc']) ?></p>
          <div class="svc-arrow">Learn More <i class="bi bi-arrow-right"></i></div>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="text-center" style="margin-top:48px;">
      <a href="/services.php" class="btn btn-primary btn-lg" id="view-all-services">
        View All Services <i class="bi bi-arrow-right"></i>
      </a>
    </div>
  </div>
</section>

<!-- ===================== WHY CHOOSE US ===================== -->
<section class="why-section section-pad" id="why-us" aria-label="Why Choose Aspire Solution">
  <div class="container">
    <div class="text-center reveal">
      <span class="section-tag" style="background:rgba(10,87,232,.2);color:#67b0ff;">WHY CHOOSE US</span>
      <h2 class="section-title text-white">Why Businesses Choose Aspire Solution</h2>
      <p class="section-subtitle" style="color:rgba(255,255,255,.55);">We combine technical excellence with business acumen to deliver measurable digital results.</p>
    </div>
    <div class="why-grid">
      <?php
      $whys = [
        ['icon'=>'👨‍💻','title'=>'Expert Team',         'desc'=>'Seasoned developers, designers, and marketers with proven track records across industries.'],
        ['icon'=>'💎','title'=>'Affordable Packages', 'desc'=>'Premium quality at competitive prices — ideal for startups and growing businesses.'],
        ['icon'=>'⚡','title'=>'Fast Delivery',        'desc'=>'Agile workflows and dedicated project managers ensure on-time, on-budget deliveries.'],
        ['icon'=>'🔒','title'=>'Secure Systems',       'desc'=>'Security-first approach with encrypted data, SSL, and vulnerability protection built-in.'],
        ['icon'=>'🚀','title'=>'Modern Technology',    'desc'=>'Latest frameworks, cloud infrastructure, and best practices for future-proof solutions.'],
        ['icon'=>'🤝','title'=>'Long-Term Support',    'desc'=>'Post-launch care, ongoing updates, and 24/7 support to keep your business running smoothly.'],
      ];
      foreach ($whys as $i => $w): ?>
        <div class="why-card reveal" style="transition-delay:<?= ($i % 3) * 0.1 ?>s">
          <div class="why-icon" aria-hidden="true"><?= $w['icon'] ?></div>
          <h3 class="why-title"><?= htmlspecialchars($w['title']) ?></h3>
          <p class="why-desc"><?= htmlspecialchars($w['desc']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===================== PORTFOLIO ===================== -->
<section class="portfolio-section section-pad" id="portfolio" aria-label="Our Portfolio">
  <div class="container">
    <div class="text-center reveal">
      <span class="section-tag">OUR WORK</span>
      <h2 class="section-title">Projects We're Proud Of</h2>
      <p class="section-subtitle">A selection of recent client projects showcasing our design quality, technical depth, and business impact.</p>
    </div>
    <div class="portfolio-filter" role="group" aria-label="Portfolio filter">
      <button class="filter-btn active" data-filter="all"        id="filter-all">All</button>
      <button class="filter-btn"        data-filter="web"        id="filter-web">Web Dev</button>
      <button class="filter-btn"        data-filter="ecom"       id="filter-ecom">Ecommerce</button>
      <button class="filter-btn"        data-filter="software"   id="filter-software">Software</button>
      <button class="filter-btn"        data-filter="marketing"  id="filter-marketing">Marketing</button>
    </div>
    <div class="portfolio-grid">
      <?php
      $projects = [
        ['emoji'=>'🏥','title'=>'HealthCare Portal',     'cat'=>'software',  'tag'=>'PHP / MySQL',    'desc'=>'End-to-end patient management system with lab reports.'],
        ['emoji'=>'👗','title'=>'Fashion Ecommerce Store','cat'=>'ecom',     'tag'=>'Shopify',         'desc'=>'Premium clothing store with custom Shopify theme.'],
        ['emoji'=>'🏢','title'=>'Corporate Website',     'cat'=>'web',       'tag'=>'Web Development', 'desc'=>'Premium multi-page corporate website with CMS.'],
        ['emoji'=>'📦','title'=>'Inventory ERP System',  'cat'=>'software',  'tag'=>'Custom PHP ERP',  'desc'=>'Real-time inventory with multi-warehouse support.'],
        ['emoji'=>'🌿','title'=>'Organic Products Store','cat'=>'ecom',      'tag'=>'WooCommerce',     'desc'=>'Natural products ecommerce with WhatsApp ordering.'],
        ['emoji'=>'📈','title'=>'SEO Campaign — 3x ROI', 'cat'=>'marketing', 'tag'=>'SEO / SEM',       'desc'=>'Tripled organic traffic in 4 months for a retail client.'],
      ];
      foreach ($projects as $i => $p): ?>
        <div class="portfolio-card reveal" data-cat="<?= $p['cat'] ?>" style="transition-delay:<?= ($i % 3) * 0.1 ?>s" 
             tabindex="0" role="article" aria-label="<?= htmlspecialchars($p['title']) ?>">
          <div class="portfolio-bg" style="font-size:5rem;"><?= $p['emoji'] ?></div>
          <div class="portfolio-overlay">
            <h4><?= htmlspecialchars($p['title']) ?></h4>
            <p><?= htmlspecialchars($p['desc']) ?></p>
            <span class="portfolio-tag"><?= htmlspecialchars($p['tag']) ?></span>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="text-center" style="margin-top:48px;">
      <a href="/portfolio.php" class="btn btn-primary btn-lg" id="view-all-portfolio">
        View Full Portfolio <i class="bi bi-arrow-right"></i>
      </a>
    </div>
  </div>
</section>

<!-- ===================== TESTIMONIALS ===================== -->
<section class="testimonials-section section-pad" id="testimonials" aria-label="Client Testimonials">
  <div class="container">
    <div class="text-center reveal">
      <span class="section-tag">CLIENT LOVE</span>
      <h2 class="section-title">What Our Clients Say</h2>
      <p class="section-subtitle">Don't take our word for it — hear directly from the businesses we've helped grow.</p>
    </div>
    <div class="testimonials-slider" role="region" aria-label="Testimonials carousel">
      <div class="testimonials-track">
        <?php
        $testimonials = [
          ['text'=>'Aspire Solution completely transformed our online presence. Our website is stunning, fast, and converting like crazy. Best investment we made!', 'name'=>'Ahmed Khan', 'role'=>'CEO, RetailPlus Pakistan', 'init'=>'AK', 'stars'=>5],
          ['text'=>'Their SEO team got us to Page 1 of Google within 3 months. The results speak for themselves — traffic up 300%, leads doubled.', 'name'=>'Sara Malik', 'role'=>'Founder, GreenLeaf Organics', 'init'=>'SM', 'stars'=>5],
          ['text'=>'The custom ERP system they built has saved us 20+ hours per week. Incredible attention to detail and fantastic post-launch support.', 'name'=>'Raza Hussain', 'role'=>'MD, FastTrack Logistics', 'init'=>'RH', 'stars'=>5],
          ['text'=>'Professional team, on-time delivery, and truly premium quality. Our Shopify store is generating 5x the revenue we expected.', 'name'=>'Maria Noor', 'role'=>'Owner, StyleVault', 'init'=>'MN', 'stars'=>5],
        ];
        foreach ($testimonials as $t): ?>
          <div class="testimonial-slide">
            <div class="testimonial-card">
              <div class="stars" aria-label="5 stars"><?= str_repeat('★', $t['stars']) ?></div>
              <p class="testimonial-text">"<?= htmlspecialchars($t['text']) ?>"</p>
              <div class="testimonial-author">
                <div class="author-avatar" aria-hidden="true"><?= $t['init'] ?></div>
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
        <button class="slider-btn slider-btn-prev" aria-label="Previous testimonial"><i class="bi bi-arrow-left"></i></button>
        <div class="slider-dots">
          <?php for ($i = 0; $i < count($testimonials); $i++): ?>
            <button class="slider-dot <?= $i === 0 ? 'active' : '' ?>" aria-label="Slide <?= $i+1 ?>"></button>
          <?php endfor; ?>
        </div>
        <button class="slider-btn slider-btn-next" aria-label="Next testimonial"><i class="bi bi-arrow-right"></i></button>
      </div>
    </div>
  </div>
</section>

<!-- ===================== PRICING ===================== -->
<section class="pricing-section section-pad" id="pricing" aria-label="Pricing Plans">
  <div class="container">
    <div class="text-center reveal">
      <span class="section-tag">PRICING</span>
      <h2 class="section-title">Transparent, Affordable Pricing</h2>
      <p class="section-subtitle">Choose the plan that fits your business. Custom packages available for enterprise needs.</p>
    </div>
    <div class="pricing-grid">
      <!-- Starter -->
      <div class="pricing-card reveal">
        <div class="pricing-name">Starter</div>
        <div class="pricing-price">Custom</div>
        <div class="pricing-period">Starting from PKR 25,000</div>
        <div class="pricing-divider"></div>
        <ul class="pricing-features">
          <li class="pf-item"><span class="pf-chk">✓</span> 5-Page Professional Website</li>
          <li class="pf-item"><span class="pf-chk">✓</span> Mobile Responsive Design</li>
          <li class="pf-item"><span class="pf-chk">✓</span> Contact Form with PHP Backend</li>
          <li class="pf-item"><span class="pf-chk">✓</span> Basic SEO Setup</li>
          <li class="pf-item"><span class="pf-chk">✓</span> 1 Month Free Support</li>
          <li class="pf-item"><span class="pf-x">✗</span> Ecommerce Functionality</li>
          <li class="pf-item"><span class="pf-x">✗</span> Custom Admin Panel</li>
        </ul>
        <a href="/contact.php" class="btn btn-outline" style="color:var(--primary);border-color:var(--primary);width:100%;justify-content:center;" id="pricing-starter">Get Starter</a>
      </div>

      <!-- Business (Featured) -->
      <div class="pricing-card featured reveal" style="transition-delay:.1s">
        <div class="pricing-badge-pop">⭐ Most Popular</div>
        <div class="pricing-name">Business</div>
        <div class="pricing-price">Custom</div>
        <div class="pricing-period">Starting from PKR 60,000</div>
        <div class="pricing-divider"></div>
        <ul class="pricing-features">
          <li class="pf-item"><span class="pf-chk">✓</span> Up to 15 Pages Website</li>
          <li class="pf-item"><span class="pf-chk">✓</span> Ecommerce / Store Features</li>
          <li class="pf-item"><span class="pf-chk">✓</span> Custom Admin Panel</li>
          <li class="pf-item"><span class="pf-chk">✓</span> SEO + Social Media Setup</li>
          <li class="pf-item"><span class="pf-chk">✓</span> Payment Gateway Integration</li>
          <li class="pf-item"><span class="pf-chk">✓</span> 3 Months Free Support</li>
          <li class="pf-item"><span class="pf-chk">✓</span> Speed & Security Optimization</li>
        </ul>
        <a href="/contact.php" class="btn btn-primary" style="width:100%;justify-content:center;" id="pricing-business">Get Business</a>
      </div>

      <!-- Enterprise -->
      <div class="pricing-card reveal" style="transition-delay:.2s">
        <div class="pricing-name">Enterprise</div>
        <div class="pricing-price">Custom</div>
        <div class="pricing-period">Starting from PKR 150,000</div>
        <div class="pricing-divider"></div>
        <ul class="pricing-features">
          <li class="pf-item"><span class="pf-chk">✓</span> Unlimited Pages</li>
          <li class="pf-item"><span class="pf-chk">✓</span> Custom ERP / CRM / POS</li>
          <li class="pf-item"><span class="pf-chk">✓</span> Full Digital Marketing Suite</li>
          <li class="pf-item"><span class="pf-chk">✓</span> Dedicated Project Manager</li>
          <li class="pf-item"><span class="pf-chk">✓</span> Priority 24/7 Support</li>
          <li class="pf-item"><span class="pf-chk">✓</span> 12 Months Maintenance</li>
          <li class="pf-item"><span class="pf-chk">✓</span> Custom Integrations & APIs</li>
        </ul>
        <a href="/contact.php" class="btn btn-outline" style="color:var(--primary);border-color:var(--primary);width:100%;justify-content:center;" id="pricing-enterprise">Get Enterprise</a>
      </div>
    </div>
    <p class="text-center" style="margin-top:32px;color:var(--gray-500);font-size:.9rem;">
      Need a custom quote? <a href="/contact.php" style="color:var(--primary);font-weight:600;">Talk to us →</a>
    </p>
  </div>
</section>

<!-- ===================== CTA BANNER ===================== -->
<section class="cta-banner" aria-label="Call to action">
  <div class="container">
    <h2>Ready to Build Something <br>Extraordinary?</h2>
    <p>Let's discuss your project and craft a digital solution that drives real business results.</p>
    <div class="cta-banner-actions">
      <a href="/contact.php" class="btn btn-white btn-lg" id="cta-start-project">
        Start Your Project <i class="bi bi-arrow-right"></i>
      </a>
      <a href="https://wa.me/923XXXXXXXXX" class="btn btn-outline btn-lg" target="_blank" rel="noopener" id="cta-whatsapp">
        <i class="bi bi-whatsapp"></i> WhatsApp Us
      </a>
    </div>
  </div>
</section>

<!-- ===================== CONTACT SECTION ===================== -->
<section class="contact-section section-pad" id="contact" aria-label="Contact Us">
  <div class="container">
    <div class="text-center reveal">
      <span class="section-tag">GET IN TOUCH</span>
      <h2 class="section-title">Let's Start a Conversation</h2>
      <p class="section-subtitle">Have a project in mind? Fill out the form and our team will get back to you within 24 hours.</p>
    </div>
    <div class="contact-grid">
      <!-- Info -->
      <div class="reveal-left">
        <div class="contact-info-items">
          <div class="contact-info-item">
            <div class="ci-icon"><i class="bi bi-geo-alt-fill"></i></div>
            <div>
              <div class="ci-title">Our Office</div>
              <div class="ci-text">Lahore, Punjab, Pakistan</div>
            </div>
          </div>
          <div class="contact-info-item">
            <div class="ci-icon"><i class="bi bi-telephone-fill"></i></div>
            <div>
              <div class="ci-title">Call / WhatsApp</div>
              <div class="ci-text">
                <a href="tel:+92XXXXXXXXXX">+92 XXX XXX XXXX</a>
              </div>
            </div>
          </div>
          <div class="contact-info-item">
            <div class="ci-icon"><i class="bi bi-envelope-fill"></i></div>
            <div>
              <div class="ci-title">Email Us</div>
              <div class="ci-text">
                <a href="mailto:info@aspiresolution.pk">info@aspiresolution.pk</a>
              </div>
            </div>
          </div>
          <div class="contact-info-item">
            <div class="ci-icon"><i class="bi bi-clock-fill"></i></div>
            <div>
              <div class="ci-title">Business Hours</div>
              <div class="ci-text">Mon – Sat: 9:00 AM – 7:00 PM PKT</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Form -->
      <div class="reveal-right" id="form">
        <div class="contact-form-wrap">
          <h3 class="form-title">Send Us a Message</h3>
          <p class="form-subtitle">We'll respond within 24 business hours.</p>
          <div class="form-msg" id="formMsg" role="alert"></div>
          <form id="contactForm" novalidate>
            <div class="form-row">
              <div class="form-group">
                <label for="name">Full Name *</label>
                <input type="text" id="name" name="name" placeholder="Your full name" required autocomplete="name" />
              </div>
              <div class="form-group">
                <label for="email">Email Address *</label>
                <input type="email" id="email" name="email" placeholder="you@example.com" required autocomplete="email" />
              </div>
            </div>
            <div class="form-row">
              <div class="form-group">
                <label for="phone">Phone / WhatsApp *</label>
                <input type="tel" id="phone" name="phone" placeholder="+92 XXX XXXXXXX" required autocomplete="tel" />
              </div>
              <div class="form-group">
                <label for="service">Service Required *</label>
                <select id="service" name="service" required>
                  <option value="">— Select a Service —</option>
                  <option>Website Development</option>
                  <option>Ecommerce Development</option>
                  <option>Shopify Store Development</option>
                  <option>Custom PHP Development</option>
                  <option>SEO Services</option>
                  <option>Social Media Marketing</option>
                  <option>Meta Ads Campaigns</option>
                  <option>Branding & Design</option>
                  <option>POS Software</option>
                  <option>Inventory Management</option>
                  <option>Custom ERP / CRM</option>
                  <option>Other</option>
                </select>
              </div>
            </div>
            <div class="form-group">
              <label for="message">Project Details *</label>
              <textarea id="message" name="message" placeholder="Tell us about your project, goals, and timeline…" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary btn-lg" id="submitContactForm" style="width:100%;justify-content:center;">
              Send Message <i class="bi bi-send"></i>
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>

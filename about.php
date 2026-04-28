<?php
/**
 * Aspire Solution — About Page
 */
$pageTitle = 'About Us | Aspire Solution — Your Digital Growth Partner';
$metaDesc  = 'Learn about Aspire Solution — our story, mission, team, and why 50+ businesses trust us for web development, digital marketing, and software solutions in Pakistan.';
include 'includes/header.php';
?>

<!-- Page Banner -->
<section class="page-banner" aria-label="About Us page banner">
  <div class="container">
    <h1>About Aspire Solution</h1>
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="/index.php">Home</a>
      <span>›</span>
      <span>About Us</span>
    </nav>
  </div>
</section>

<!-- Story Section -->
<section class="section-pad" style="background:var(--white);" aria-label="Our Story">
  <div class="container">
    <div class="about-grid">
      <div class="about-image-wrap reveal-left">
        <div class="about-image-box">
          <div class="about-icon-big" aria-hidden="true">🚀</div>
          <div class="about-year-badge">
            <div class="yr">2019</div>
            <div>
              <strong>Founded</strong>
              <p style="color:rgba(255,255,255,.55);font-size:.82rem;margin-top:2px;">Building Digital Futures</p>
            </div>
          </div>
        </div>
        <div class="about-float-card">
          <div class="fc-icon">⭐</div>
          <div>
            <p>Client Rating</p>
            <strong>4.9 / 5.0</strong>
          </div>
        </div>
      </div>
      <div class="about-text reveal-right">
        <span class="section-tag">OUR STORY</span>
        <h2 class="section-title">From Vision to Digital Reality</h2>
        <p style="color:var(--gray-500);line-height:1.8;margin-bottom:20px;">
          Founded in 2019, Aspire Solution was born from a simple belief: every business deserves a powerful digital presence, regardless of size. What began as a small web development service in Lahore has grown into a full-service digital agency serving clients across Pakistan and internationally.
        </p>
        <p style="color:var(--gray-500);line-height:1.8;margin-bottom:32px;">
          Today, we are a team of passionate developers, designers, and marketers with one goal: <strong>to transform your ideas into measurable digital success.</strong> We've delivered 200+ projects across web development, ecommerce, digital marketing, and enterprise software.
        </p>
        <a href="/contact.php" class="btn btn-primary" id="about-cta">Work With Us <i class="bi bi-arrow-right"></i></a>
      </div>
    </div>
  </div>
</section>

<!-- Mission / Vision / Values -->
<section class="section-pad" style="background:var(--gray-100);" aria-label="Mission and Vision">
  <div class="container">
    <div class="text-center reveal">
      <span class="section-tag">OUR PILLARS</span>
      <h2 class="section-title">Mission, Vision & Values</h2>
    </div>
    <div class="mission-grid" style="margin-top:48px;">
      <div class="mission-card reveal">
        <div class="mc-icon">🎯</div>
        <h3>Our Mission</h3>
        <p>To empower businesses with cutting-edge digital solutions that drive real growth, measurable ROI, and long-term competitive advantage.</p>
      </div>
      <div class="mission-card reveal" style="transition-delay:.1s">
        <div class="mc-icon">🌍</div>
        <h3>Our Vision</h3>
        <p>To be Pakistan's most trusted digital agency, recognized for innovation, quality, and the transformational results we deliver for every client.</p>
      </div>
      <div class="mission-card reveal" style="transition-delay:.2s">
        <div class="mc-icon">💎</div>
        <h3>Our Values</h3>
        <p>Integrity, Excellence, Innovation, and Partnership. We treat every project as if it were our own business — with full commitment and accountability.</p>
      </div>
    </div>
  </div>
</section>

<!-- Stats -->
<section class="stats-bar section-pad-sm" aria-label="Company stats">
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
        <div class="stat-value"><span data-count="15" data-suffix="+">15+</span></div>
        <div class="stat-desc">Team Members</div>
      </div>
    </div>
  </div>
</section>

<!-- Team Section -->
<section class="section-pad" style="background:var(--white);" aria-label="Our Team">
  <div class="container">
    <div class="text-center reveal">
      <span class="section-tag">THE PEOPLE</span>
      <h2 class="section-title">Meet Our Expert Team</h2>
      <p class="section-subtitle">Talented professionals committed to delivering your digital success.</p>
    </div>
    <div class="team-grid" style="margin-top:48px;">
      <?php
      $team = [
        ['init'=>'AK','name'=>'Abeer Iqbal',   'role'=>'CEO & Founder',          'color'=>'linear-gradient(135deg,#0a57e8,#06b6d4)'],
        ['init'=>'MR','name'=>'Muhammad Raza',  'role'=>'Lead Developer',          'color'=>'linear-gradient(135deg,#7c3aed,#0a57e8)'],
        ['init'=>'SK','name'=>'Sara Khan',       'role'=>'UI/UX Designer',          'color'=>'linear-gradient(135deg,#0891b2,#0a57e8)'],
        ['init'=>'AH','name'=>'Ali Hassan',      'role'=>'Digital Marketing Head',  'color'=>'linear-gradient(135deg,#059669,#0a57e8)'],
      ];
      foreach ($team as $i => $m): ?>
        <div class="team-card reveal" style="transition-delay:<?= $i * 0.1 ?>s">
          <div class="team-avatar" style="background:<?= $m['color'] ?>;"><?= $m['init'] ?></div>
          <div class="team-info">
            <h4><?= htmlspecialchars($m['name']) ?></h4>
            <p><?= htmlspecialchars($m['role']) ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-banner" aria-label="About page call to action">
  <div class="container">
    <h2>Ready to Work with the Aspire Team?</h2>
    <p>Let's discuss your project and create something extraordinary together.</p>
    <div class="cta-banner-actions">
      <a href="/contact.php" class="btn btn-white btn-lg" id="about-page-cta">
        Start Your Project <i class="bi bi-arrow-right"></i>
      </a>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>

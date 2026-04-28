<?php
/**
 * Aspire Solution — Contact Page
 */
$pageTitle = 'Contact Us | Aspire Solution — Get a Free Quote Today';
$metaDesc  = 'Contact Aspire Solution for web development, digital marketing, and software services. Fill out our form, call us, or WhatsApp for a free consultation.';
include 'includes/header.php';
?>

<!-- Page Banner -->
<section class="page-banner" aria-label="Contact page banner">
  <div class="container">
    <h1>Contact Us</h1>
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="/index.php">Home</a>
      <span>›</span>
      <span>Contact</span>
    </nav>
  </div>
</section>

<!-- Contact Content -->
<section class="contact-section section-pad" aria-label="Contact form and information">
  <div class="container">
    <div class="text-center reveal">
      <span class="section-tag">GET IN TOUCH</span>
      <h2 class="section-title">Let's Build Something Great Together</h2>
      <p class="section-subtitle">We're here to help. Fill out the form and our team will respond within 24 business hours.</p>
    </div>

    <div class="contact-grid" style="margin-top:56px;">
      <!-- Info Column -->
      <div class="reveal-left">
        <h3 style="font-size:1.3rem;margin-bottom:24px;">Get in Touch</h3>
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
              <div class="ci-text"><a href="tel:+92XXXXXXXXXX">+92 XXX XXX XXXX</a></div>
            </div>
          </div>
          <div class="contact-info-item">
            <div class="ci-icon"><i class="bi bi-envelope-fill"></i></div>
            <div>
              <div class="ci-title">Email Us</div>
              <div class="ci-text"><a href="mailto:info@aspiresolution.pk">info@aspiresolution.pk</a></div>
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

        <!-- Social Links -->
        <div style="margin-top:40px;">
          <h4 style="font-size:1rem;margin-bottom:16px;">Follow Us</h4>
          <div class="footer-socials">
            <a href="https://facebook.com" class="social-link" style="background:var(--gray-200);border-color:var(--gray-200);color:var(--navy);" aria-label="Facebook" target="_blank" rel="noopener"><i class="bi bi-facebook"></i></a>
            <a href="https://instagram.com" class="social-link" style="background:var(--gray-200);border-color:var(--gray-200);color:var(--navy);" aria-label="Instagram" target="_blank" rel="noopener"><i class="bi bi-instagram"></i></a>
            <a href="https://linkedin.com" class="social-link" style="background:var(--gray-200);border-color:var(--gray-200);color:var(--navy);" aria-label="LinkedIn" target="_blank" rel="noopener"><i class="bi bi-linkedin"></i></a>
            <a href="https://wa.me/923XXXXXXXXX" class="social-link" style="background:#d1fae5;border-color:#6ee7b7;color:#059669;" aria-label="WhatsApp" target="_blank" rel="noopener"><i class="bi bi-whatsapp"></i></a>
          </div>
        </div>

        <!-- Quick Action Card -->
        <div style="margin-top:40px;background:var(--gradient-cta);border-radius:var(--radius-md);padding:28px;color:#fff;">
          <h4 style="color:#fff;margin-bottom:8px;font-size:1.1rem;">💬 Prefer WhatsApp?</h4>
          <p style="color:rgba(255,255,255,.8);font-size:.88rem;margin-bottom:16px;line-height:1.6;">Chat with us directly on WhatsApp for instant support and quick project discussions!</p>
          <a href="https://wa.me/923XXXXXXXXX?text=Hi%20Aspire%20Solution%2C%20I%27d%20like%20to%20discuss%20a%20project!"
             class="btn btn-white btn-sm" target="_blank" rel="noopener" id="contact-wa">
            <i class="bi bi-whatsapp" style="color:#25d366;"></i> Open WhatsApp
          </a>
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
                  <option>Branding &amp; Design</option>
                  <option>POS Software</option>
                  <option>Inventory Management</option>
                  <option>Custom ERP / CRM</option>
                  <option>Other</option>
                </select>
              </div>
            </div>
            <div class="form-group">
              <label for="budget">Estimated Budget</label>
              <select id="budget" name="budget">
                <option value="">— Select Budget Range —</option>
                <option>Under PKR 25,000</option>
                <option>PKR 25,000 – 60,000</option>
                <option>PKR 60,000 – 150,000</option>
                <option>PKR 150,000+</option>
                <option>Flexible / Not Sure</option>
              </select>
            </div>
            <div class="form-group">
              <label for="message">Project Details *</label>
              <textarea id="message" name="message" placeholder="Tell us about your project, goals, timeline, and any specific requirements…" required></textarea>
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

<!-- Map / CTA -->
<section class="cta-banner" aria-label="Contact CTA">
  <div class="container">
    <h2>We Typically Reply Within 2 Hours</h2>
    <p>Our team is ready to turn your ideas into digital reality. Let's get started.</p>
    <div class="cta-banner-actions">
      <a href="mailto:info@aspiresolution.pk" class="btn btn-white btn-lg" id="contact-email-cta">
        <i class="bi bi-envelope"></i> Email Us Now
      </a>
      <a href="https://wa.me/923XXXXXXXXX" class="btn btn-outline btn-lg" target="_blank" rel="noopener" id="contact-wa-cta">
        <i class="bi bi-whatsapp"></i> WhatsApp
      </a>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>

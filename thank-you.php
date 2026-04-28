<?php
/**
 * Aspire Solution — Thank You Page (after form submission)
 */
$pageTitle = 'Message Sent! | Aspire Solution';
$metaDesc  = 'Thank you for contacting Aspire Solution. We will get back to you within 24 hours.';
include 'includes/header.php';
?>

<section style="min-height:100vh;background:var(--gray-100);display:flex;align-items:center;padding:120px 0 80px;" aria-label="Thank you">
  <div class="container">
    <div style="max-width:580px;margin:0 auto;text-align:center;background:var(--white);border-radius:var(--radius-xl);padding:64px 48px;box-shadow:var(--shadow-lg);">
      <div style="width:96px;height:96px;border-radius:50%;background:linear-gradient(135deg,#0a57e8,#06b6d4);display:flex;align-items:center;justify-content:center;margin:0 auto 28px;font-size:2.6rem;">
        ✅
      </div>
      <h1 style="font-size:2rem;margin-bottom:12px;">Message Received!</h1>
      <p style="color:var(--gray-500);line-height:1.8;margin-bottom:36px;font-size:1.05rem;">
        Thank you for reaching out to <strong>Aspire Solution</strong>. Our team will review your inquiry and get back to you within <strong>24 business hours</strong>.
      </p>
      <div style="display:flex;gap:14px;flex-wrap:wrap;justify-content:center;margin-bottom:40px;">
        <a href="/index.php" class="btn btn-primary" id="thankyou-home">
          <i class="bi bi-house"></i> Back to Home
        </a>
        <a href="https://wa.me/923XXXXXXXXX" class="btn" style="background:#25d366;color:#fff;" target="_blank" rel="noopener" id="thankyou-wa">
          <i class="bi bi-whatsapp"></i> Chat on WhatsApp
        </a>
      </div>
      <div style="border-top:1px solid var(--gray-200);padding-top:28px;">
        <p style="font-size:.88rem;color:var(--gray-500);">Need urgent help? Call us:</p>
        <a href="tel:+92XXXXXXXXXX" style="font-size:1.2rem;font-weight:700;color:var(--primary);">+92 XXX XXX XXXX</a>
      </div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>

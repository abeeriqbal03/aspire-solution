<?php
/**
 * Aspire Solution — Shared Header
 * Usage: include at top of every public page
 *
 * Expects these vars to be set before including:
 *  $pageTitle       (string)
 *  $metaDesc        (string)
 *  $bodyClass       (string, optional)
 */
$pageTitle  = $pageTitle  ?? 'Aspire Solution — Smart Digital Growth Starts Here';
$metaDesc   = $metaDesc   ?? 'Aspire Solution is a premium digital agency offering Web Development, Digital Marketing, and Software Development services.';
$bodyClass  = $bodyClass  ?? '';
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="<?= htmlspecialchars($metaDesc) ?>" />
  <meta name="keywords"    content="web development Pakistan, digital marketing, SEO, software development, Aspire Solution, PHP development, ecommerce" />
  <meta name="author"      content="Aspire Solution" />
  <meta property="og:title"       content="<?= htmlspecialchars($pageTitle) ?>" />
  <meta property="og:description" content="<?= htmlspecialchars($metaDesc) ?>" />
  <meta property="og:type"        content="website" />
  <meta property="og:url"         content="https://aspiresolution.pk/" />
  <title><?= htmlspecialchars($pageTitle) ?></title>
  <!-- Google Fonts preconnect -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" />
  <!-- Main CSS -->
  <link rel="stylesheet" href="/css/style.css" />
  <!-- Favicon (inline SVG data URI) -->
  <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='20' fill='%230a57e8'/><text y='.9em' font-size='70' x='12' fill='white' font-weight='900' font-family='Arial'>A</text></svg>" />
</head>
<body class="<?= htmlspecialchars($bodyClass) ?>">

<!-- ===================== NAVBAR ===================== -->
<nav class="navbar" id="navbar" aria-label="Main navigation">
  <div class="container">
    <div class="nav-inner">
      <!-- Logo -->
      <a href="/index.php" class="nav-logo" aria-label="Aspire Solution Home">
        <div class="logo-icon" aria-hidden="true">A<span style="color:#06b6d4">S</span></div>
        <span class="logo-text">Aspire <span>Solution</span></span>
      </a>

      <!-- Desktop Links -->
      <div class="nav-links" id="navLinks" role="menubar">
        <a href="/index.php"     class="<?= $currentPage === 'index.php' ? 'active' : '' ?>"    role="menuitem">Home</a>
        <a href="/about.php"     class="<?= $currentPage === 'about.php' ? 'active' : '' ?>"    role="menuitem">About</a>
        <a href="/services.php"  class="<?= $currentPage === 'services.php' ? 'active' : '' ?>" role="menuitem">Services</a>
        <a href="/portfolio.php" class="<?= $currentPage === 'portfolio.php' ? 'active' : '' ?>" role="menuitem">Portfolio</a>
        <a href="/pricing.php"   class="<?= $currentPage === 'pricing.php' ? 'active' : '' ?>"  role="menuitem">Pricing</a>
        <a href="/contact.php"   class="<?= $currentPage === 'contact.php' ? 'active' : '' ?>"  role="menuitem">Contact</a>
        <a href="/contact.php" class="btn btn-primary btn-sm nav-cta" role="menuitem">Get Started</a>
      </div>

      <!-- Mobile toggle -->
      <button class="nav-toggle" id="navToggle" aria-label="Toggle mobile menu" aria-expanded="false" aria-controls="navLinks">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
          <line x1="3" y1="12" x2="21" y2="12"/>
          <line x1="3" y1="6"  x2="21" y2="6"/>
          <line x1="3" y1="18" x2="21" y2="18"/>
        </svg>
      </button>
    </div>
  </div>
</nav>
<!-- END NAVBAR -->

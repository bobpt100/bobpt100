<?php
declare(strict_types=1);

require_once __DIR__ . '/functions.php';

$page_title = $page_title ?? SITE_NAME;
$page_description = $page_description ?? DEFAULT_DESCRIPTION;
$page_canonical = $page_canonical ?? current_url();
$page_image = $page_image ?? asset_url('images/paradise-technologies-logo.png');
$body_class = $body_class ?? '';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title><?= e($page_title); ?></title>
  <meta name="description" content="<?= e($page_description); ?>">
  <meta name="author" content="<?= e(SITE_NAME); ?>">
  <meta name="robots" content="index,follow,max-image-preview:large">
  <meta name="theme-color" content="#0a3151">

  <link rel="canonical" href="<?= e($page_canonical); ?>">

  <link rel="icon" href="<?= e(site_url('favicon.ico')); ?>" sizes="any">
  <link rel="icon" type="image/png" sizes="16x16" href="<?= e(site_url('images/favicon-16x16.png')); ?>">
  <link rel="icon" type="image/png" sizes="32x32" href="<?= e(site_url('images/favicon-32x32.png')); ?>">
  <link rel="apple-touch-icon" sizes="180x180" href="<?= e(site_url('images/apple-touch-icon.png')); ?>">
  <link rel="manifest" href="<?= e(site_url('site.webmanifest')); ?>">

  <meta property="og:type" content="website">
  <meta property="og:site_name" content="<?= e(SITE_NAME); ?>">
  <meta property="og:title" content="<?= e($page_title); ?>">
  <meta property="og:description" content="<?= e($page_description); ?>">
  <meta property="og:url" content="<?= e($page_canonical); ?>">
  <meta property="og:image" content="<?= e($page_image); ?>">

  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= e($page_title); ?>">
  <meta name="twitter:description" content="<?= e($page_description); ?>">
  <meta name="twitter:image" content="<?= e($page_image); ?>">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(asset_url('css/styles.css')); ?>">

  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "ProfessionalService",
    "name": <?= json_encode(SITE_NAME); ?>,
    "url": <?= json_encode(SITE_URL); ?>,
    "logo": <?= json_encode(asset_url('images/paradise-technologies-logo.png')); ?>,
    "telephone": <?= json_encode(SITE_PHONE_LINK); ?>,
    "email": <?= json_encode(CONTACT_EMAIL); ?>,
    "description": <?= json_encode(DEFAULT_DESCRIPTION); ?>,
    "address": {
      "@type": "PostalAddress",
      "addressLocality": "Key West",
      "addressRegion": "FL",
      "addressCountry": "US"
    },
    "areaServed": ["Florida Keys", "Key West", "United States"]
  }
  </script>
</head>
<body class="<?= e($body_class); ?>">
<a class="skip-link" href="#main-content">Skip to content</a>

<div class="topbar">
  <div class="container topbar-inner">
    <span>Responsive technology and website support for businesses</span>
    <span>
      <a href="tel:<?= e(SITE_PHONE_LINK); ?>"><?= e(SITE_PHONE_DISPLAY); ?></a>
      <span aria-hidden="true"> • </span>
      <?= e(BUSINESS_HOURS); ?>
    </span>
  </div>
</div>

<header class="site-header">
  <div class="container navbar">
    <a class="brand" href="<?= e(site_url()); ?>" aria-label="<?= e(SITE_NAME); ?> home">
      <img src="<?= e(asset_url('images/paradise-technologies-logo.png')); ?>" alt="<?= e(SITE_NAME); ?>" class="site-logo">
    </a>

    <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation">
      <span class="sr-only">Open menu</span>
      <span></span><span></span><span></span>
    </button>

    <nav id="primary-navigation" class="primary-nav" aria-label="Primary navigation">
      <a href="<?= e(site_url()); ?>"<?= is_active('index.php'); ?>>Home</a>
      <a href="<?= e(site_url('index.php')); ?>"<?= is_active('index.php'); ?>>Website Care</a>
      <a href="<?= e(site_url('services.php')); ?>"<?= is_active('services.php'); ?>>Services</a>
      <a href="<?= e(site_url('about.php')); ?>"<?= is_active('about.php'); ?>>About</a>
      <a href="<?= e(site_url('contact.php')); ?>"<?= is_active('contact.php'); ?>>Contact</a>
    </nav>

    <a class="nav-btn" href="<?= e(site_url('contact.php')); ?>">Request Support</a>
  </div>
</header>

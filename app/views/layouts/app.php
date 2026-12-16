<?php
/**
 * @var string $content
 * @var string|null $title
 * @var string|null $description
 * @var string|null $ogImage
 */
$title       = $title ?? config('app.name');
$description = $description ?? 'Hatrux Creative Studio — professional photography and videography in Kampala, Uganda. Capturing Vision. Building Brands. Creating Impact.';
$ogImage     = $ogImage ?? asset('img/og-image.svg');
$canonical   = $canonical ?? url(ltrim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/', '/'));
?>
<!doctype html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title><?= e($title) ?> · <?= e(config('app.name')) ?></title>
  <meta name="description" content="<?= e($description) ?>">
  <meta name="theme-color" content="#0a1628">
  <link rel="canonical" href="<?= e($canonical) ?>">

  <meta property="og:type" content="website">
  <meta property="og:site_name" content="<?= e(config('app.name')) ?>">
  <meta property="og:title" content="<?= e($title) ?>">
  <meta property="og:description" content="<?= e($description) ?>">
  <meta property="og:image" content="<?= e($ogImage) ?>">
  <meta property="og:url" content="<?= e($canonical) ?>">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= e($title) ?>">
  <meta name="twitter:description" content="<?= e($description) ?>">
  <meta name="twitter:image" content="<?= e($ogImage) ?>">

  <link rel="icon" href="<?= e(asset('img/favicon.svg')) ?>" type="image/svg+xml">
  <link rel="apple-touch-icon" href="<?= e(asset('img/favicon.svg')) ?>">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="preload" as="image" href="<?= e(asset('img/hero-poster.svg')) ?>">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
  <script type="application/ld+json">
  <?= json_encode([
      '@context' => 'https://schema.org',
      '@type'    => 'LocalBusiness',
      'name'     => config('app.name'),
      'description' => $description,
      'url'      => config('app.url'),
      'telephone'=> config('app.contact.phone'),
      'email'    => config('app.contact.email'),
      'image'    => $ogImage,
      'address'  => [
          '@type'           => 'PostalAddress',
          'addressLocality' => config('app.contact.address'),
      ],
  ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>
  </script>
</head>
<body class="bg-ivory font-sans text-ink antialiased">

  <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] focus:rounded-full focus:bg-plum-900 focus:px-5 focus:py-3 focus:text-sm focus:font-semibold focus:text-white">Skip to content</a>

  <?php require dirname(__DIR__) . '/partials/navbar.php'; ?>

  <main id="main">
    <?php require dirname(__DIR__) . '/partials/marquee.php'; ?>
    <?= $content ?>
  </main>

  <?php require dirname(__DIR__) . '/partials/footer.php'; ?>

  <script src="<?= e(asset('js/app.js')) ?>" defer></script>
</body>
</html>

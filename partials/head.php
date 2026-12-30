<?php
if (!function_exists('e')) {
    require_once __DIR__ . '/../includes/bootstrap.php';
}

$pageTitle       = $pageTitle ?? 'PCCOE | Information Technology';
$pageDescription = $pageDescription ?? 'Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune.';
$pageKeywords    = $pageKeywords ?? '';
$canonical       = $pageCanonical ?? (SITE_BASE_URL . '/' . current_page());
$ogImage         = $pageOgImage ?? DEFAULT_OG_IMAGE;
$favicon         = $pageFavicon ?? DEFAULT_FAVICON;
$faviconRel      = $pageFaviconRel ?? 'icon';
$faviconType     = $pageFaviconType ?? 'image/png';
$bodyClass       = $bodyClass ?? '';
$extraHeadScripts = $extraHeadScripts ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <?php if (http_response_code() === 404): ?>
  <base href="/">
  <?php endif; ?>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="view-transition" content="same-origin">
  <title><?= e($pageTitle) ?></title>
  <?php if (empty($pageNoCanonical)): ?>
  <link href="<?= e($canonical) ?>" rel="canonical">
  <?php endif; ?>
  <?php if (!empty($pageRobots)): ?>
  <meta name="robots" content="<?= e($pageRobots) ?>">
  <?php endif; ?>
  <?php if (empty($pageNoOg)): ?>
  <meta property="og:title" content="<?= e($pageTitle) ?>">
  <meta property="og:description" content="<?= e($pageDescription) ?>">
  <meta property="og:type" content="website">
  <meta property="og:url" content="<?= e($canonical) ?>">
  <meta property="og:image" content="<?= e($ogImage) ?>">
  <?php endif; ?>
  <meta name="description" content="<?= e($pageDescription) ?>">
  <?php if ($pageKeywords !== ''): ?>
  <meta name="keywords" content="<?= e($pageKeywords) ?>">
  <?php endif; ?>
  <meta name="theme-color" content="#035a91">
  <link rel="<?= e($faviconRel) ?>" type="<?= e($faviconType) ?>" href="<?= e($favicon) ?>">

  <!-- Fonts and Icons -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">

  <!-- 1. Bootstrap 5.3.3 (Local Own-Assets Copy) -->
  <link rel="stylesheet" href="assets/vendor/bootstrap/css/bootstrap.min.css?v=<?= e(ASSET_VERSION) ?>">

  <!-- 2. Shared PCCOE Shell Stylesheet (byte-identical with elements/css/main.css) -->
  <link rel="stylesheet" href="assets/css/main.css?v=<?= e(ASSET_VERSION) ?>">

  <!-- 3. Shared PCCOE Elements Stylesheet (byte-identical with elements/css/elements.css) -->
  <link rel="stylesheet" href="assets/css/elements.css?v=<?= e(ASSET_VERSION) ?>">

  <!-- 4. IT Department Scoped Overrides & Helpers -->
  <link rel="stylesheet" href="assets/css/it-style.css?v=<?= e(ASSET_VERSION) ?>">

  <noscript><style>.accordion-collapse{display:block!important;height:auto!important;}</style></noscript>
  <?= $extraHeadScripts ?>
</head>
<body<?= $bodyClass !== '' ? ' class="' . e($bodyClass) . '"' : '' ?>>

<?php
require_once __DIR__ . '/../includes/config.php';

$pageTitle = $pageTitle ?? 'PCCOE | Information Technology';
$pageDescription = $pageDescription ?? 'Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune.';
$bodyClass = $bodyClass ?? '';
$extraHeadScripts = $extraHeadScripts ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="view-transition" content="same-origin">
  <title><?= pccoe_e($pageTitle) ?></title>
  <meta name="description" content="<?= pccoe_e($pageDescription) ?>">
  <meta name="theme-color" content="#035a91">
  <link rel="icon" type="image/png" href="assets/images/common/logo/favicon-32x32.png">

  <!-- Fonts and Icons -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">

  <!-- 1. Bootstrap 5.3.3 (Local Own-Assets Copy) -->
  <link rel="stylesheet" href="assets/vendor/bootstrap/css/bootstrap.min.css?v=<?= pccoe_e(ASSET_VERSION) ?>">

  <!-- 2. Shared PCCOE Shell Stylesheet (byte-identical with elements/css/main.css) -->
  <link rel="stylesheet" href="assets/css/main.css?v=<?= pccoe_e(ASSET_VERSION) ?>">

  <!-- 3. Shared PCCOE Elements Stylesheet (byte-identical with elements/css/elements.css) -->
  <link rel="stylesheet" href="assets/css/elements.css?v=<?= pccoe_e(ASSET_VERSION) ?>">

  <!-- 4. IT Department Scoped Overrides & Helpers -->
  <link rel="stylesheet" href="assets/css/it-style.css?v=<?= pccoe_e(ASSET_VERSION) ?>">

  <noscript><style>.accordion-collapse{display:block!important;height:auto!important;}</style></noscript>
  <?= $extraHeadScripts ?>
</head>
<body<?= $bodyClass !== '' ? ' class="' . pccoe_e($bodyClass) . '"' : '' ?>>

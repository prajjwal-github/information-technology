<?php
$bannerTitle = $bannerTitle ?? ($pageTitle ?? 'Information Technology');
$bannerSubtitle = $bannerSubtitle ?? 'Department of Information Technology, Pimpri Chinchwad College of Engineering (PCCOE), Pune.';
$breadcrumbs = $breadcrumbs ?? [$bannerTitle];
?>
<!-- #06. INTERNAL PAGE HEADER & BREADCRUMBS -->
<section class="page-header-banner" aria-label="Page Title and Hierarchy">
  <div class="container">
    <nav class="breadcrumbs-nav" aria-label="Breadcrumb">
      <a href="index.php"><i class="fa-solid fa-house" aria-hidden="true"></i> Home</a>
      <?php
      $lastIdx = count($breadcrumbs) - 1;
      foreach ($breadcrumbs as $idx => $crumb):
          $label = is_array($crumb) ? ($crumb['label'] ?? '') : $crumb;
          $href = is_array($crumb) ? ($crumb['href'] ?? '') : '';
      ?>
        <span class="breadcrumb-sep" aria-hidden="true">/</span>
        <?php if ($idx === $lastIdx): ?>
          <span class="breadcrumb-current"><?= pccoe_e($label) ?></span>
        <?php elseif ($href !== ''): ?>
          <a href="<?= pccoe_e($href) ?>"><?= pccoe_e($label) ?></a>
        <?php else: ?>
          <span><?= pccoe_e($label) ?></span>
        <?php endif; ?>
      <?php endforeach; ?>
    </nav>
    <h1 class="page-title"><?= pccoe_e($bannerTitle) ?></h1>
    <p class="page-subtitle"><?= pccoe_e($bannerSubtitle) ?></p>
  </div>
</section>

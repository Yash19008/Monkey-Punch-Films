<?php
$pageTitle = $pageTitle ?? "Monkey Punch Films";
$bodyClass = $bodyClass ?? "";
?>
<!DOCTYPE html>
<html lang="en" class="<?php echo $bodyClass; ?>">

<head>
  <meta charset="UTF-8"><?php
                        $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') . '/';
                        if ($basePath === '//') $basePath = '/';
                        ?>
  <base href="<?php echo $basePath; ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $pageTitle; ?></title>

  <?php if (isset($metaDescription)): ?>
    <meta name="description" content="<?php echo htmlspecialchars($metaDescription); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($metaDescription); ?>">
  <?php endif; ?>

  <?php if (isset($metaKeywords)): ?>
    <meta name="keywords" content="<?php echo htmlspecialchars($metaKeywords); ?>">
  <?php endif; ?>

  <meta property="og:title" content="<?php echo htmlspecialchars($pageTitle); ?>">
  <meta property="og:type" content="website">
  <meta property="og:url" content="<?php echo 'http' . (isset($_SERVER['HTTPS']) ? 's' : '') . '://' . "{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}"; ?>">
  <meta property="og:site_name" content="Monkey Punch Films">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/styles.css?v=1.0.0">
  <script>
    <?php if (isset($totalProjects)): ?>
      window.PROJECT_COUNT = <?php echo $totalProjects; ?>;
    <?php endif; ?>
  </script>
</head>

<body class="<?php echo $bodyClass; ?>">
  <nav id="main-nav">
    <a class="nav-logo <?php echo ($bodyClass === 'portfolio-page' ? '' : 'light'); ?>" href="./">
      <img src="<?php echo ($bodyClass === 'portfolio-page' ? 'assets/logo_white.png' : 'assets/logo.png'); ?>?v=1.0.0" alt="Monkey Punch Films" class="logo-img">
    </a>
    <button class="nav-toggle" id="nav-toggle" aria-label="Toggle menu" aria-expanded="false" aria-controls="mobile-menu">
      <svg class="nav-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
        <path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
      </svg>
    </button>
    <div class="nav-links <?php echo ($bodyClass === 'portfolio-page' ? '' : 'light'); ?>" id="nav-links">
      <a href="./">Home</a>
      <a href="about">About Us</a>
      <a href="portfolio">Portfolio</a>
    </div>
  </nav>

  <div class="mobile-menu" id="mobile-menu" aria-hidden="true">
    <div class="mobile-menu-header">
      <a class="mobile-logo" href="./">
        <img src="assets/logo_white.png?v=1.0.0" alt="Monkey Punch Films" class="logo-img">
      </a>
      <button class="mobile-close" type="button" aria-label="Close menu">
        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
          <path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
        </svg>
      </button>
    </div>
    <div class="mobile-links">
      <a href="./">Home</a>
      <a href="about">About Us</a>
      <a href="portfolio">Portfolio</a>
    </div>
  </div>
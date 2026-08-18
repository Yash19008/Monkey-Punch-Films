<?php
$pageTitle = "Portfolio - Monkey Punch Films";
$metaDescription = "Explore the portfolio of Monkey Punch Films. View our latest commercial video projects and campaigns for top global brands.";
$metaKeywords = "Monkey Punch Films portfolio, commercial videos, ad campaigns, featured works, video gallery";
$bodyClass = "portfolio-page";
require_once 'data/projects.php';
require_once 'includes/header.php';
?>
<main class="portfolio-main">
  <div class="portfolio-header">
    <h1>Selected Works</h1>
  </div>

  <div class="showcase-grid">
    <?php foreach ($projects as $index => $project):
      $pattern = $index % 10;
      $spanClass = '';
      if ($pattern === 0) $spanClass = 'grid-item-full';
      elseif ($pattern === 1 || $pattern === 2) $spanClass = 'grid-item-half';
      elseif ($pattern === 3 || $pattern === 4 || $pattern === 5) $spanClass = 'grid-item-one-third';
      elseif ($pattern === 6) $spanClass = 'grid-item-two-thirds';
      elseif ($pattern === 7) $spanClass = 'grid-item-one-third';
      elseif ($pattern === 8) $spanClass = 'grid-item-one-third';
      elseif ($pattern === 9) $spanClass = 'grid-item-two-thirds';
    ?>
      <a href="work/<?php echo $project['id']; ?>" class="showcase-item <?php echo $spanClass; ?>">
        <div class="showcase-media">
          <?php $zoomScale = isset($project['zoom']) ? $project['zoom'] : (!empty($project['cinemascope']) ? 1.35 : 1); ?>
          <?php $zoomStyle = ($zoomScale != 1) ? 'transform: scale(' . $zoomScale . ');' : ''; ?>
          <?php if (!empty($project['thumb'])): ?>
            <img style="<?php echo $zoomStyle; ?>" class="<?php echo !empty($project['cinemascope']) ? 'cinemascope' : ''; ?>" src="<?php echo $project['thumb']; ?>" alt="<?php echo $project['title']; ?>">
          <?php elseif (!empty($project['image'])): ?>
            <img style="<?php echo $zoomStyle; ?>" class="<?php echo !empty($project['cinemascope']) ? 'cinemascope' : ''; ?>" src="<?php echo $project['image']; ?>" alt="<?php echo $project['title']; ?>">
          <?php else: ?>
            <video style="<?php echo $zoomStyle; ?>" class="<?php echo !empty($project['cinemascope']) ? 'cinemascope' : ''; ?>" autoplay muted loop playsinline preload="metadata" src="<?php echo $project['video']; ?>"></video>
          <?php endif; ?>
        </div>
        <div class="showcase-info">
          <h2 class="showcase-title"><?php echo $project['title']; ?></h2>
          <p class="showcase-credit"><?php echo $project['credit']; ?></p>
        </div>
      </a>
    <?php endforeach; ?>
  </div>

  <footer class="about-footer">
    <div class="about-footer-copyright">
      <p>&copy; <?= date("Y") ?> Monkey Punch Films. All rights reserved. | Developed by <a href="https://crescitasoftware.com/" target="_blank" style="color: inherit; font-weight: bold; text-decoration: none;">Crescita Software</a></p>
    </div>
  </footer>
</main>
<?php require_once 'includes/footer.php'; ?>
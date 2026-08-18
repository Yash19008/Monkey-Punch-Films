<?php
require_once 'data/projects.php';
$totalProjects = count($projects);
$initialActive = floor($totalProjects / 2);
$pageTitle = "Monkey Punch Films - Commercial Video Production";
$metaDescription = "Monkey Punch Films is a premier video production company specializing in high-end commercial works and campaigns. A division of Art+Commerce.";
$metaKeywords = "Monkey Punch Films, video production, commercial works, ad campaigns, Art+Commerce, film production";
require_once 'includes/header.php';
?>
<!-- SCENE -->
<div id="scene">
  <?php foreach ($projects as $index => $project): ?>
    <?php
      $titleColor = '#ffffff';
      if (isset($project['titleColor'])) {
          $titleColor = (strtolower($project['titleColor']) === 'black') ? '#000000' : '#ffffff';
      }
    ?>
    <div class="bg-slide <?php echo ($index === $initialActive ? 'active' : ''); ?>" id="slide-<?php echo $index; ?>" data-light="false" data-color="<?php echo $titleColor; ?>">
      <?php $zoomScale = isset($project['zoom']) ? $project['zoom'] : (!empty($project['cinemascope']) ? 1.35 : 1); ?>
      <?php $zoomStyle = ($zoomScale != 1) ? 'transform: scale(' . $zoomScale . ');' : ''; ?>
      <?php if (!empty($project['image'])): ?>
        <img style="<?php echo $zoomStyle; ?>" class="<?php echo !empty($project['cinemascope']) ? 'cinemascope' : ''; ?>" data-src="<?php echo $project['image']; ?>" alt="<?php echo $project['title']; ?>">
      <?php else: ?>
        <video style="<?php echo $zoomStyle; ?>" class="<?php echo !empty($project['cinemascope']) ? 'cinemascope' : ''; ?>" autoplay muted loop playsinline preload="none" data-src="<?php echo $project['video']; ?>">
          <source data-src="<?php echo $project['video']; ?>" type="video/mp4">
        </video>
      <?php endif; ?>
      <div class="brand-text d-none"><?php echo strtoupper($project['title']); ?></div>
    </div>
  <?php endforeach; ?>
</div><!-- /scene -->

<!-- VIDEO OVERLAY -->
<div class="video-overlay"></div>

<!-- SLIDE COUNT -->
<div class="slide-count" id="slide-count">
  <span class="curr" id="curr-num"><?php echo str_pad($initialActive + 1, 2, '0', STR_PAD_LEFT); ?></span> / <?php echo str_pad($totalProjects, 2, '0', STR_PAD_LEFT); ?>
</div>

<!-- LIST WRAPPER -->
<div id="list-wrapper">
  <div id="project-list">
    <?php foreach ($projects as $index => $project): ?>
      <div class="project-item <?php echo ($index === $initialActive ? 'active' : ''); ?>" data-index="<?php echo $index; ?>">
        <a href="work/<?php echo $project['id']; ?>" class="proj-name"><?php echo $project['title']; ?></a>
        <!-- <span class="proj-credit"><?php echo $project['credit']; ?></span> -->
      </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- FOOTER -->
<footer id="footer">PRODUCTION VALUE. GLOBAL STANDARD.</footer>

<!-- SCROLL HINT -->
<div class="scroll-hint">Scroll</div>

<?php require_once 'includes/footer.php'; ?>
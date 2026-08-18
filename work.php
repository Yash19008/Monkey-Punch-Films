<?php
require_once 'data/projects.php';

$id = $_GET['id'] ?? 'samsung';
$currentProjectIndex = 0;
foreach ($projects as $index => $project) {
  if ($project['id'] === $id) {
    $currentProjectIndex = $index;
    break;
  }
}

$currentProject = $projects[$currentProjectIndex];
$nextProjectIndex = ($currentProjectIndex + 1) % count($projects);
$nextProject = $projects[$nextProjectIndex];

$pageTitle = $currentProject['title'] . " - Monkey Punch Films";
$metaDescription = "Watch the commercial video for " . $currentProject['title'] . " directed by " . ($currentProject['credit'] ?: "Monkey Punch Films") . ".";
$metaKeywords = $currentProject['title'] . ", commercial, ad, " . ($currentProject['credit'] ?: "") . ", Monkey Punch Films";
$bodyClass = "work-page";
require_once 'includes/header.php';
?>
<div class="work-screen">
  <section class="work-hero">
    <?php if (!empty($currentProject['image'])): ?>
      <img style="position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: center;" src="<?php echo $currentProject['image']; ?>" alt="<?php echo $currentProject['title']; ?>">
    <?php else: ?>
      <video id="work-video" autoplay loop playsinline src="<?php echo $currentProject['video']; ?>"></video>
      <button id="play-toggle" class="play-toggle" aria-label="Toggle Play/Pause">
        <svg class="icon-pause" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <rect x="6" y="4" width="4" height="16"></rect>
          <rect x="14" y="4" width="4" height="16"></rect>
        </svg>
        <svg class="icon-play" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: none;">
          <polygon points="5 3 19 12 5 21 5 3"></polygon>
        </svg>
      </button>
      <button id="sound-toggle" class="sound-toggle" aria-label="Toggle Sound">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon>
          <path d="M19.07 4.93a10 10 0 0 1 0 14.14M15.54 8.46a5 5 0 0 1 0 7.07"></path>
        </svg>
      </button>
      <div class="zoom-control-wrapper">
        <label for="video-zoom">ZOOM</label>
        <input type="range" id="video-zoom" min="1" max="2" step="0.01" value="1">
      </div>
    <?php endif; ?>
  </section>

  <section class="work-meta">
    <div class="work-meta-left">
      <h1 class="work-title"><?php echo $currentProject['title']; ?></h1>
      <p class="work-credit"><?php echo $currentProject['credit']; ?></p>
    </div>
    <div class="work-meta-right">
      <a href="work/<?php echo $nextProject['id']; ?>" class="next-project-btn">
        Next Project
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
          stroke-linecap="round" stroke-linejoin="round">
          <line x1="5" y1="12" x2="19" y2="12"></line>
          <polyline points="12 5 19 12 12 19"></polyline>
        </svg>
      </a>
    </div>
  </section>
</div>

<?php if (!empty($currentProject['gallery'])): ?>
  <section class="work-gallery" style="padding: 0 20px; background: #fff;">
    <div class="showcase-grid" style="margin-bottom: 0;">
      <?php foreach ($currentProject['gallery'] as $mediaItem):
        $media = is_array($mediaItem) ? $mediaItem['src'] : $mediaItem;
        $spanClass = is_array($mediaItem) && isset($mediaItem['class']) ? $mediaItem['class'] : 'grid-item-one-third';
        $position = is_array($mediaItem) && isset($mediaItem['position']) ? $mediaItem['position'] : 'center';
        $itemZoom = is_array($mediaItem) && isset($mediaItem['zoom']) ? $mediaItem['zoom'] : 1;
        $itemZoomStyle = ($itemZoom != 1) ? 'transform: scale(' . $itemZoom . ');' : '';
      ?>
        <div class="showcase-item <?php echo $spanClass; ?>" style="margin-bottom: 32px;">
          <div class="showcase-media" style="margin-bottom: 0;">
            <?php if (preg_match('/\.(mp4|webm|mov)$/i', $media)): ?>
              <video style="object-position: <?php echo $position; ?>; <?php echo $itemZoomStyle; ?>" autoplay muted loop playsinline preload="metadata" src="<?php echo $media; ?>"></video>
            <?php else: ?>
              <img style="object-position: <?php echo $position; ?>; <?php echo $itemZoomStyle; ?>" src="<?php echo $media; ?>" alt="">
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
<?php endif; ?>

<footer class="work-footer">
  <div class="work-footer-right">
    &copy; <?= date("Y") ?> Monkey Punch Films. All rights reserved. | Developed by <a href="https://crescitasoftware.com/" target="_blank" style="color: inherit; font-weight: bold; text-decoration: none;">Crescita Software</a>
  </div>
</footer>

<script>
  const video = document.getElementById('work-video');
  const btn = document.getElementById('sound-toggle');

  if (video && btn) {
    if (video.muted || video.volume === 0) {
      btn.classList.add('muted');
    }

    btn.addEventListener('click', () => {
      video.muted = !video.muted;
      if (video.muted) {
        btn.classList.add('muted');
      } else {
        btn.classList.remove('muted');
      }
    });

    // Automatically update UI if browser forces mute due to autoplay policy
    video.addEventListener('play', () => {
      if (video.muted) btn.classList.add('muted');
    });
  }

  const playBtn = document.getElementById('play-toggle');
  if (playBtn && video) {
    const iconPause = playBtn.querySelector('.icon-pause');
    const iconPlay = playBtn.querySelector('.icon-play');

    playBtn.addEventListener('click', () => {
      if (video.paused) {
        video.play();
      } else {
        video.pause();
      }
    });

    video.addEventListener('play', () => {
      iconPlay.style.display = 'none';
      iconPause.style.display = 'block';
    });

    video.addEventListener('pause', () => {
      iconPause.style.display = 'none';
      iconPlay.style.display = 'block';
    });
  }

  const zoomSlider = document.getElementById('video-zoom');
  if (zoomSlider && video) {
    // Default zoom is 1 (no zoom) on the work page
    let baseScale = 1;
    zoomSlider.value = baseScale;
    zoomSlider.min = 1;
    zoomSlider.max = 2.5;

    zoomSlider.addEventListener('input', (e) => {
      video.style.transform = `scale(${e.target.value})`;
    });
  }
</script>
<?php require_once 'includes/footer.php'; ?>
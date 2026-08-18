(function () {
  const MAX_VISIBLE_DISTANCE = 5;
  const POSITION_OPACITY = {
    0: 1,
    1: 0.5,
    2: 0.4,
    3: 0.3,
    4: 0.2,
    5: 0.1
  };
  let current = 0;
  let animating = false;

  const slides = document.querySelectorAll('.bg-slide');
  const items = document.querySelectorAll('.project-item');
  const TOTAL = slides.length;
  const currNum = document.getElementById('curr-num');
  const projectList = document.getElementById('project-list');
  const root = document.documentElement;
  const navToggle = document.getElementById('nav-toggle');
  const mobileMenu = document.getElementById('mobile-menu');
  let listAnimation = null;
  let backgroundLoadQueue = [];
  let backgroundLoading = false;

  /* -- LAZY LOAD MEDIA -- */
  function ensureVideoPlaying(slide) {
    const video = slide.querySelector('video');
    if (!video) return;
    video.preload = 'auto';
    const playVideo = () => {
      try {
        video.currentTime = 0;
      } catch (err) {
        // Some browsers may not allow resetting currentTime before ready.
      }
      video.play().catch(() => { });
    };

    if (video.readyState >= 2) {
      playVideo();
      return;
    }

    video.addEventListener('canplay', playVideo, { once: true });
  }

  function loadMedia(slide, preloadType = 'metadata') {
    const video = slide.querySelector('video');
    if (video) {
      if (video.dataset.loaded === 'true' || video.getAttribute('src')) return;
      const source = video.querySelector('source[data-src]');
      if (!source) return;
      const src = source.getAttribute('data-src');
      source.setAttribute('src', src);
      video.setAttribute('src', src);
      video.preload = preloadType;
      video.dataset.loaded = 'true';
      video.load();
      return;
    }

    const img = slide.querySelector('img');
    if (!img) return;
    if (img.dataset.loaded === 'true' || img.getAttribute('src')) return;
    const src = img.getAttribute('data-src');
    if (!src) return;
    img.setAttribute('src', src);
    img.dataset.loaded = 'true';
  }

  function loadNeighbors(idx) {
    const prevIdx = (idx - 1 + TOTAL) % TOTAL;
    const nextIdx = (idx + 1) % TOTAL;
    loadMedia(slides[idx], 'auto');
    loadMedia(slides[prevIdx], 'metadata');
    loadMedia(slides[nextIdx], 'metadata');
  }

  function buildBackgroundQueue(startIdx) {
    const queue = [];
    for (let offset = 2; offset < TOTAL; offset += 1) {
      const idx = (startIdx + offset) % TOTAL;
      queue.push(idx);
    }
    return queue;
  }

  function pumpBackgroundQueue() {
    if (backgroundLoading) return;
    backgroundLoading = true;

    const work = () => {
      const idx = backgroundLoadQueue.shift();
      if (idx === undefined) {
        backgroundLoading = false;
        return;
      }
      loadMedia(slides[idx]);
      if (typeof requestIdleCallback === 'function') {
        requestIdleCallback(work, { timeout: 1200 });
      } else {
        setTimeout(work, 60);
      }
    };

    if (typeof requestIdleCallback === 'function') {
      requestIdleCallback(work, { timeout: 1200 });
    } else {
      setTimeout(work, 60);
    }
  }

  /* -- APPLY LIGHT/DARK THEME -- */
  function applyTheme(idx) {
    const rawColor = (slides[idx].dataset.color || '').trim();
    const isValidHex = /^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/.test(rawColor);
    const menuColor = isValidHex ? rawColor : '#ffffff';
    root.style.setProperty('--menu-color', menuColor);
  }

  /* -- GO TO -- */
  function goTo(idx) {
    idx = ((idx % TOTAL) + TOTAL) % TOTAL;
    if (idx === current || animating) return;
    animating = true;

    // hide old brand text
    const oldBrand = slides[current].querySelector('.brand-text');
    if (oldBrand) {
      oldBrand.classList.remove('visible');
      oldBrand.classList.add('exit');
    }

    // swap slides
    slides[current].classList.remove('active');
    slides[idx].classList.add('active');

    // load active and close neighbors lazily
    loadNeighbors(idx);
    backgroundLoadQueue = buildBackgroundQueue(idx);
    pumpBackgroundQueue();
    ensureVideoPlaying(slides[idx]);

    current = idx;
    updateList();
    applyTheme(idx);

    // show new brand text
    setTimeout(() => {
      const newBrand = slides[current].querySelector('.brand-text');
      if (newBrand) {
        newBrand.classList.remove('exit');
        newBrand.classList.add('visible');
      }
    }, 100);

    setTimeout(() => { animating = false; }, 380);
  }

  /* -- UPDATE LIST with scroll animation -- */
  function updateList() {
    const wrapperH = window.innerHeight;

    items.forEach((item, i) => {
      item.classList.remove('active', 'inactive');
      const dist = i - current;
      const absDist = Math.abs(dist);

      if (absDist > MAX_VISIBLE_DISTANCE) {
        item.style.opacity = '0';
        item.style.visibility = 'hidden';
        item.style.pointerEvents = 'none';
        item.removeAttribute('data-position');
        return;
      }

      item.style.visibility = 'visible';
      item.style.pointerEvents = '';
      item.setAttribute('data-position', String(dist));
      item.style.opacity = String(POSITION_OPACITY[absDist] ?? 0.1);

      if (dist === 0) item.classList.add('active');
      else item.classList.add('inactive');

      const creditEl = item.querySelector('.proj-credit');
      if (creditEl) {
        creditEl.style.opacity = '';
        creditEl.style.maxWidth = '';
      }
    });

    // scroll list so active item is vertically centered
    requestAnimationFrame(() => {
      const activeEl = items[current];
      const itemTop = activeEl.getBoundingClientRect().top;
      const itemMid = itemTop + activeEl.getBoundingClientRect().height / 2;
      const viewMid = wrapperH / 2;
      const currentOffset = parseFloat(projectList.style.transform?.match(/translateY\(([-\d.]+)px\)/)?.[1] || 0);
      const needed = viewMid - itemMid;
      const newOffset = currentOffset + needed;

      if (listAnimation) listAnimation.cancel();
      listAnimation = projectList.animate(
        [
          { transform: `translateY(${currentOffset}px)` },
          { transform: `translateY(${newOffset}px)` }
        ],
        {
          duration: 420,
          easing: 'cubic-bezier(0.16,1,0.3,1)',
          fill: 'forwards'
        }
      );
      listAnimation.onfinish = () => {
        projectList.style.transform = `translateY(${newOffset}px)`;
        listAnimation = null;
      };
    });

    currNum.textContent = String(current + 1).padStart(2, '0');
  }

  /* -- WHEEL -- */
  let wheelAccum = 0;
  let wheelLocked = false;
  let wheelResetTimer;

  window.addEventListener('wheel', e => {
    if (slides.length === 0) return;
    e.preventDefault();

    // Reset accumulator if gesture paused
    clearTimeout(wheelResetTimer);
    wheelResetTimer = setTimeout(() => { wheelAccum = 0; }, 40);

    // Ignore tiny trackpad noise
    if (Math.abs(e.deltaY) < 2) return;

    wheelAccum += e.deltaY;

    // Fire once accumulator crosses threshold, then lock until transition done
    if (!wheelLocked && Math.abs(wheelAccum) > 4) {
      wheelLocked = true;
      wheelAccum = 0;
      goTo(current + (e.deltaY > 0 ? 1 : -1));
      setTimeout(() => { wheelLocked = false; }, 80);
    }
  }, { passive: false });

  /* -- CLICK LIST -- */
  items.forEach((item, i) => {
    item.addEventListener('click', () => goTo(i));
  });

  /* -- KEYBOARD -- */
  window.addEventListener('keydown', e => {
    if (e.key === 'ArrowDown' || e.key === 'j') goTo(current + 1);
    if (e.key === 'ArrowUp' || e.key === 'k') goTo(current - 1);
  });

  /* -- TOUCH -- */
  let ty0 = 0;
  window.addEventListener('touchstart', e => { ty0 = e.touches[0].clientY; }, { passive: true });
  window.addEventListener('touchend', e => {
    const dy = ty0 - e.changedTouches[0].clientY;
    if (Math.abs(dy) > 44) goTo(current + (dy > 0 ? 1 : -1));
  }, { passive: true });

  /* -- INIT -- */
  if (navToggle && mobileMenu) {
    const closeMenu = () => {
      document.body.classList.remove('menu-open');
      navToggle.setAttribute('aria-expanded', 'false');
      mobileMenu.setAttribute('aria-hidden', 'true');
    };

    navToggle.addEventListener('click', () => {
      const isOpen = document.body.classList.toggle('menu-open');
      navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      mobileMenu.setAttribute('aria-hidden', isOpen ? 'false' : 'true');
    });

    mobileMenu.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', closeMenu);
    });

    const menuClose = mobileMenu.querySelector('.mobile-close');
    if (menuClose) {
      menuClose.addEventListener('click', closeMenu);
    }

    window.addEventListener('keydown', e => {
      if (e.key === 'Escape') closeMenu();
    });
  }

  document.addEventListener('visibilitychange', () => {
    if (document.visibilityState === 'visible') {
      ensureVideoPlaying(slides[current]);
    } else {
      slides.forEach(slide => {
        const video = slide.querySelector('video');
        if (video) {
          video.pause();
        }
      });
    }
  });

  current = Math.floor(items.length / 2);

  slides.forEach(slide => slide.classList.remove('active'));
  items.forEach(item => item.classList.remove('active'));
  if (slides[current]) slides[current].classList.add('active');
  if (items[current]) items[current].classList.add('active');

  // Load active first, then neighbors, then the rest in background.
  loadNeighbors(current);
  backgroundLoadQueue = buildBackgroundQueue(current);
  pumpBackgroundQueue();

  ensureVideoPlaying(slides[current]);
  updateList();
  applyTheme(current);

  const initialBrand = slides[current]?.querySelector('.brand-text');
  if (initialBrand) {
    initialBrand.classList.add('visible');
  }

  // Center list on current item initially
  setTimeout(() => {
    updateList();
    projectList.style.transition = 'none';
    const wrapperH = window.innerHeight;
    const activeEl = items[current];
    const itemTop = activeEl.getBoundingClientRect().top;
    const itemMid = itemTop + activeEl.getBoundingClientRect().height / 2;
    const needed = wrapperH / 2 - itemMid;
    projectList.style.transform = `translateY(${needed}px)`;
  }, 50);
})();

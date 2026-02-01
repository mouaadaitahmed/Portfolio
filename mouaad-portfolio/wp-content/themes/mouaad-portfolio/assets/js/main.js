/**
 * Mouaad Portfolio - Main JS
 * Boot loader, smooth scroll, burger menu, focus management, hero boot animation
 */
(function () {
  'use strict';

  initBootLoader();
  initHeroBootAnimation();
  initCustomCursorAndTooltip();

  /**
   * Retro game boot loader - runs on every page load/refresh.
   * Step-based progress bar, fades out to reveal portfolio.
   */
  function initBootLoader() {
    var TOTAL_MS = 4000;
    var BLOCKS = 20;
    var PAUSE_AT_100_MS = 300;
    var FADE_MS = 550;
    var STEP_MS = Math.floor(TOTAL_MS / BLOCKS);

    function prefersReducedMotion() {
      return window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    }

    function finishLoader(loader, bar, percentEl) {
      loader.classList.add('mp-boot-loader--fading');
      requestAnimationFrame(function () {
        requestAnimationFrame(function () {
          loader.classList.add('mp-boot-loader--done');
        });
      });
      setTimeout(function () {
        document.body.classList.add('site-ready');
        loader.setAttribute('aria-hidden', 'true');
        document.body.setAttribute('tabindex', '-1');
        document.body.focus();
        loader.style.pointerEvents = 'none';
        loader.style.visibility = 'hidden';
      }, FADE_MS);
    }

    if (prefersReducedMotion()) {
      document.body.classList.add('site-ready');
      var loader = document.getElementById('mp-boot-loader');
      if (loader) loader.style.display = 'none';
      return;
    }

    var loader = document.getElementById('mp-boot-loader');
    var barWrap = document.getElementById('mp-boot-loader-bar-wrap');
    var percentEl = document.getElementById('mp-boot-loader-percent');
    if (!loader || !barWrap || !percentEl) {
      document.body.classList.add('site-ready');
      return;
    }

    for (var i = 0; i < BLOCKS; i++) {
      var block = document.createElement('div');
      block.className = 'mp-boot-loader__block';
      block.setAttribute('data-block', String(i));
      barWrap.appendChild(block);
    }

    var blocks = barWrap.querySelectorAll('.mp-boot-loader__block');
    loader.setAttribute('aria-hidden', 'false');
    var filledCount = 0;

    function tick() {
      if (filledCount >= BLOCKS) {
        barWrap.setAttribute('aria-valuenow', '100');
        percentEl.textContent = '100%';
        setTimeout(function () {
          finishLoader(loader, barWrap, percentEl);
        }, PAUSE_AT_100_MS);
        return;
      }
      blocks[filledCount].classList.add('mp-boot-loader__block--filled');
      filledCount++;
      var pct = Math.round((filledCount / BLOCKS) * 100);
      barWrap.setAttribute('aria-valuenow', String(pct));
      percentEl.textContent = pct + '%';
      setTimeout(tick, STEP_MS);
    }

    setTimeout(tick, 80);
  }

  /**
   * Hero boot sequence: staged reveal + terminal typing effect.
   * Runs when body has site-ready (after loader finishes).
   * Respects prefers-reduced-motion.
   */
  function initHeroBootAnimation() {
    var hero = document.querySelector('.mp-hero');
    var titleEl = document.querySelector('.mp-hero__title');
    if (!hero || !titleEl) return;

    function prefersReducedMotion() {
      return window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    }

    function runBootSequence() {
      if (prefersReducedMotion()) {
        document.body.classList.add('is-booted');
        titleEl.classList.add('mp-hero__title--typed');
        return;
      }

      var fullText = (titleEl.textContent || '').trim();
      if (!fullText) {
        document.body.classList.add('is-booted');
        return;
      }

      document.body.classList.add('is-booting');
      titleEl.textContent = '';

      var span = document.createElement('span');
      span.setAttribute('aria-hidden', 'true');
      titleEl.appendChild(span);

      var i = 0;
      var baseMs = 35;
      var jitter = 15;

      function typeNext() {
        if (i >= fullText.length) {
          titleEl.classList.add('mp-hero__title--typed');
          document.body.classList.add('is-booted');
          return;
        }
        span.textContent += fullText.charAt(i);
        i++;
        var delay = baseMs + (Math.random() * 2 - 1) * jitter;
        if (delay < 20) delay = 20;
        setTimeout(typeNext, delay);
      }

      requestAnimationFrame(function () {
        requestAnimationFrame(function () {
          setTimeout(typeNext, 80);
        });
      });
    }

    var ran = false;
    function maybeRun() {
      if (ran || !document.body.classList.contains('site-ready')) return;
      ran = true;
      obs.disconnect();
      runBootSequence();
    }

    var obs = new MutationObserver(function (mutations) {
      mutations.forEach(function (m) {
        if (m.attributeName === 'class' && document.body.classList.contains('site-ready')) {
          maybeRun();
        }
      });
    });

    if (document.body.classList.contains('site-ready')) {
      runBootSequence();
    } else {
      obs.observe(document.body, { attributes: true, attributeFilter: ['class'] });
    }
  }

  // Smooth scroll for anchor links
  document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
    anchor.addEventListener('click', function (e) {
      const href = this.getAttribute('href');
      if (href === '#') return;
      const target = document.querySelector(href);
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });

  // Burger menu
  const burger = document.getElementById('mp-burger');
  const mobileMenu = document.getElementById('mp-mobile-menu');
  if (burger && mobileMenu) {
    burger.addEventListener('click', function () {
      const expanded = this.getAttribute('aria-expanded') === 'true';
      this.setAttribute('aria-expanded', !expanded);
      this.setAttribute('aria-label', expanded ? 'Open menu' : 'Close menu');
      mobileMenu.hidden = expanded;
    });

    // Close on link click (mobile)
    document.querySelectorAll('.mp-mobile-close').forEach(function (link) {
      link.addEventListener('click', function () {
        burger.setAttribute('aria-expanded', 'false');
        burger.setAttribute('aria-label', 'Open menu');
        mobileMenu.hidden = true;
      });
    });

    // Close on escape
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && mobileMenu && !mobileMenu.hidden) {
        burger.setAttribute('aria-expanded', 'false');
        mobileMenu.hidden = true;
        burger.focus();
      }
    });
  }

  /**
   * Custom cursor dot + themed tooltip.
   * Hidden on touch/coarse pointer. Respects prefers-reduced-motion.
   */
  function initCustomCursorAndTooltip() {
    if (window.matchMedia && window.matchMedia('(pointer: coarse)').matches) return;

    var dot = document.getElementById('mp-cursor-dot');
    var tooltip = document.getElementById('mp-tooltip');
    if (!dot || !tooltip) return;

    var targetX = -100;
    var targetY = -100;
    var currentX = -100;
    var currentY = -100;
    var mouseInWindow = false;
    var lerpFactor = 0.15;
    var tooltipOffsetX = 14;
    var tooltipOffsetY = 18;
    var hoverElements = ['INPUT', 'TEXTAREA', 'SELECT', 'BUTTON', 'A'];

    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      lerpFactor = 1;
    }

    function getTooltipText(el) {
      if (!el) return null;
      var t = el.getAttribute('data-tooltip') || (el.tagName === 'IMG' ? el.getAttribute('alt') : null) || el.getAttribute('aria-label') || el.getAttribute('title');
      return t && String(t).trim() ? t : null;
    }

    function isHoverElement(el) {
      if (!el) return false;
      return hoverElements.indexOf(el.tagName) !== -1;
    }

    function showTooltip(text, x, y) {
      if (!text) return;
      tooltip.textContent = text;
      tooltip.classList.add('mp-tooltip-visible');
      tooltip.setAttribute('aria-hidden', 'false');
      positionTooltip(x, y);
    }

    function positionTooltip(x, y) {
      var rect = tooltip.getBoundingClientRect();
      var tx = x + tooltipOffsetX;
      var ty = y + tooltipOffsetY;
      var vw = window.innerWidth;
      var vh = window.innerHeight;
      if (tx + rect.width > vw) tx = vw - rect.width - 8;
      if (ty + rect.height > vh) ty = vh - rect.height - 8;
      if (tx < 8) tx = 8;
      if (ty < 8) ty = 8;
      tooltip.style.transform = 'translate3d(' + tx + 'px,' + ty + 'px,0)';
    }

    function hideTooltip() {
      tooltip.classList.remove('mp-tooltip-visible');
      tooltip.setAttribute('aria-hidden', 'true');
      tooltip.style.transform = 'translate3d(-9999px,-9999px,0)';
    }

    function restoreTitle(el) {
      if (el && el.getAttribute('data-original-title') !== null) {
        el.setAttribute('title', el.getAttribute('data-original-title'));
        el.removeAttribute('data-original-title');
      }
    }

    var lastTooltipEl = null;

    function onMouseMove(e) {
      targetX = e.clientX;
      targetY = e.clientY;
      if (!mouseInWindow) {
        mouseInWindow = true;
        currentX = targetX;
        currentY = targetY;
        dot.classList.add('mp-cursor-visible');
        if (lerpFactor === 1) dot.classList.remove('mp-cursor-hovering');
      }

      var el = document.elementFromPoint(e.clientX, e.clientY);
      var text = getTooltipText(el);

      if (isHoverElement(el)) {
        dot.classList.add('mp-cursor-hovering');
      } else {
        dot.classList.remove('mp-cursor-hovering');
      }

      if (text) {
        if (lastTooltipEl && lastTooltipEl !== el) restoreTitle(lastTooltipEl);
        if (el.getAttribute('title')) {
          el.setAttribute('data-original-title', el.getAttribute('title'));
          el.removeAttribute('title');
        }
        showTooltip(text, e.clientX, e.clientY);
        lastTooltipEl = el;
      } else {
        if (lastTooltipEl) {
          restoreTitle(lastTooltipEl);
          lastTooltipEl = null;
        }
        hideTooltip();
      }
    }

    function hideAll() {
      mouseInWindow = false;
      dot.classList.remove('mp-cursor-visible');
      dot.classList.remove('mp-cursor-hovering');
      hideTooltip();
      if (lastTooltipEl) {
        restoreTitle(lastTooltipEl);
        lastTooltipEl = null;
      }
    }

    function onMouseOut(e) {
      if (!e.relatedTarget || !document.body.contains(e.relatedTarget)) {
        hideAll();
      }
    }

    function onWindowBlur() {
      hideAll();
    }

    function animate() {
      if (mouseInWindow) {
        currentX += (targetX - currentX) * lerpFactor;
        currentY += (targetY - currentY) * lerpFactor;
        dot.style.transform = 'translate3d(' + currentX + 'px,' + currentY + 'px,0)';
      }
      requestAnimationFrame(animate);
    }

    document.addEventListener('mousemove', onMouseMove);
    document.addEventListener('mouseout', onMouseOut);
    document.documentElement.addEventListener('mouseleave', hideAll);
    window.addEventListener('blur', onWindowBlur);
    animate();
  }

  // Project filter (client-side by tech)
  const filterChips = document.querySelectorAll('.mp-filter-chip');
  const projectCards = document.querySelectorAll('.mp-project-card-wrapper');
  if (filterChips.length && projectCards.length) {
    filterChips.forEach(function (chip) {
      chip.addEventListener('click', function () {
        const filter = this.getAttribute('data-filter');
        filterChips.forEach(function (c) { c.classList.remove('mp-filter-chip--active'); });
        this.classList.add('mp-filter-chip--active');

        projectCards.forEach(function (card) {
          const tech = (card.getAttribute('data-tech') || '').split(/\s+/);
          const match = filter === 'all' || tech.indexOf(filter) !== -1;
          card.classList.toggle('mp-hidden', !match);
        });
      });
    });
  }
})();

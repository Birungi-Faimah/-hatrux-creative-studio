/* ============================================================
   Hatimuh — front-end interactions
   Vanilla JS, no dependencies.
   ============================================================ */
(function () {
  'use strict';

  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const $  = (sel, ctx = document) => ctx.querySelector(sel);
  const $$ = (sel, ctx = document) => Array.from(ctx.querySelectorAll(sel));

  /* ---------------------------------------------------------
     1. Header: transparent over hero, solid after scroll
     --------------------------------------------------------- */
  const header = $('[data-nav]');
  const navBg  = $('[data-nav-bg]');

  if (header && navBg) {
    const hero = $('[data-hero]');
    const threshold = () => (hero ? hero.offsetHeight - 90 : 40);

    const onScroll = () => {
      const scrolled = window.scrollY > threshold();
      navBg.classList.toggle('opacity-0', !scrolled);
      navBg.classList.toggle('opacity-100', scrolled);
      header.classList.toggle('shadow-lg', scrolled);
    };

    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  /* ---------------------------------------------------------
     2. Mobile menu drawer
     --------------------------------------------------------- */
  const menuToggle = $('[data-menu-toggle]');
  const menuPanel  = $('[data-menu-panel]');
  const menuOverlay = $('[data-menu-overlay]');
  const menu = $('#mobile-menu');

  if (menuToggle && menu && menuPanel) {
    const setOpen = (open) => {
      menuToggle.setAttribute('aria-expanded', String(open));
      menu.setAttribute('aria-hidden', String(!open));
      menu.classList.toggle('pointer-events-none', !open);
      menuPanel.classList.toggle('-translate-y-full', !open);
      if (menuOverlay) {
        menuOverlay.classList.toggle('opacity-0', !open);
        menuOverlay.classList.toggle('opacity-100', open);
      }
      const iconOpen = $('[data-icon="open"]', menuToggle);
      const iconClose = $('[data-icon="close"]', menuToggle);
      if (iconOpen) iconOpen.classList.toggle('hidden', open);
      if (iconClose) iconClose.classList.toggle('hidden', !open);
      document.body.style.overflow = open ? 'hidden' : '';
    };

    menuToggle.addEventListener('click', () => {
      setOpen(menuToggle.getAttribute('aria-expanded') !== 'true');
    });

    if (menuOverlay) menuOverlay.addEventListener('click', () => setOpen(false));

    $$('a', menuPanel).forEach((link) => link.addEventListener('click', () => setOpen(false)));

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') setOpen(false);
    });
  }

  /* ---------------------------------------------------------
     3. Scroll reveal
     --------------------------------------------------------- */
  const revealEls = $$('.reveal');
  if (revealEls.length) {
    if (reduceMotion || !('IntersectionObserver' in window)) {
      revealEls.forEach((el) => el.classList.add('is-visible'));
    } else {
      const io = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            io.unobserve(entry.target);
          }
        });
      }, { threshold: 0.12, rootMargin: '0px 0px -60px 0px' });

      revealEls.forEach((el) => io.observe(el));
    }
  }

  /* ---------------------------------------------------------
     4. Hero background video
     --------------------------------------------------------- */
  const video = $('[data-video]');
  if (video && !reduceMotion) {
    const show = () => {
      video.classList.add('opacity-100');
      video.classList.remove('opacity-0');
    };
    video.addEventListener('canplay', show, { once: true });
    video.addEventListener('error', () => video.remove(), { once: true });

    const play = video.play();
    if (play && typeof play.catch === 'function') play.catch(() => { /* autoplay blocked — poster stays */ });

    // Pause when off-screen to save battery/data.
    if ('IntersectionObserver' in window) {
      const vo = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) video.play().catch(() => {});
          else video.pause();
        });
      }, { threshold: 0.1 });
      vo.observe(video);
    }
  }

  /* ---------------------------------------------------------
     5. Gallery filter
     --------------------------------------------------------- */
  const filters = $('[data-gallery-filters]');
  const grid = $('[data-gallery-grid]');
  if (filters && grid) {
    const buttons = $$('button', filters);
    const items = $$('[data-category]', grid);

    buttons.forEach((btn) => {
      btn.addEventListener('click', () => {
        const value = btn.dataset.filter;
        buttons.forEach((b) => {
          const active = b === btn;
          b.classList.toggle('bg-plum-950', active);
          b.classList.toggle('text-white', active);
          b.classList.toggle('border-plum-900/15', !active);
          b.classList.toggle('text-plum-900/70', !active);
        });

        items.forEach((item) => {
          const show = value === 'all' || item.dataset.category === value;
          item.classList.toggle('hidden', !show);
          if (show) {
            item.classList.remove('is-visible');
            requestAnimationFrame(() => item.classList.add('is-visible'));
          }
        });
      });
    });
  }

  /* ---------------------------------------------------------
     6. Testimonials slider (scroll-snap + dots)
     --------------------------------------------------------- */
  const track = $('[data-testimonial-track]');
  const dotsWrap = $('[data-testimonial-dots]');
  if (track && dotsWrap) {
    const slides = $$('.snap-item', track);

    const buildDots = () => {
      dotsWrap.innerHTML = '';
      slides.forEach((_, i) => {
        const dot = document.createElement('button');
        dot.type = 'button';
        dot.setAttribute('aria-label', 'Go to testimonial ' + (i + 1));
        dot.className = 'h-2 rounded-full transition-all duration-300 bg-white/25 w-6';
        dot.addEventListener('click', () => {
          slides[i].scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'nearest', inline: 'start' });
        });
        dotsWrap.appendChild(dot);
      });
    };
    buildDots();

    const updateDots = () => {
      const active = Math.round(track.scrollLeft / (track.clientWidth || 1));
      $$('button', dotsWrap).forEach((dot, i) => {
        const on = i === active;
        dot.classList.toggle('bg-gold-400', on);
        dot.classList.toggle('w-6', on);
        dot.classList.toggle('bg-white/25', !on);
        dot.classList.toggle('w-2', !on);
      });
    };
    track.addEventListener('scroll', updateDots, { passive: true });
    updateDots();
  }

  /* ---------------------------------------------------------
     7. Newsletter (AJAX, graceful fallback)
     --------------------------------------------------------- */
  const newsletter = $('[data-newsletter]');
  if (newsletter) {
    const msg = $('[data-newsletter-msg]', newsletter);
    newsletter.addEventListener('submit', (e) => {
      if (!window.fetch) return; // let the normal POST happen
      e.preventDefault();
      const data = new FormData(newsletter);
      fetch(newsletter.action, { method: 'POST', body: data, headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then((r) => r.json())
        .then((res) => {
          if (msg) {
            msg.textContent = res.message || '';
            msg.className = 'mt-2 text-xs ' + (res.ok ? 'text-gold-300' : 'text-red-300');
          }
          if (res.ok) newsletter.reset();
        })
        .catch(() => { newsletter.submit(); });
    });
  }

  /* ---------------------------------------------------------
     8. Booking form UX
     --------------------------------------------------------- */
  const bookingForm = $('#book form');
  if (bookingForm) {
    bookingForm.addEventListener('submit', () => {
      const btn = $('button[type="submit"]', bookingForm);
      if (btn) {
        btn.disabled = true;
        btn.innerHTML = 'Sending…';
      }
    });

    // Set the minimum selectable date to tomorrow.
    const dateInput = $('#event_date', bookingForm);
    if (dateInput) {
      const tomorrow = new Date();
      tomorrow.setDate(tomorrow.getDate() + 1);
      dateInput.min = tomorrow.toISOString().split('T')[0];
    }
  }

  /* ---------------------------------------------------------
     9. Count-up statistics
     --------------------------------------------------------- */
  const counters = $$('[data-count]');
  if (counters.length && !reduceMotion && 'IntersectionObserver' in window) {
    const co = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        const el = entry.target;
        const raw = el.dataset.count;
        const suffix = el.dataset.suffix || '';
        const num = parseFloat(raw);
        if (Number.isNaN(num)) return;
        const decimals = (raw.split('.')[1] || '').length;
        const duration = 1400;
        const start = performance.now();
        const tick = (now) => {
          const p = Math.min((now - start) / duration, 1);
          const eased = 1 - Math.pow(1 - p, 3);
          el.textContent = (num * eased).toFixed(decimals).replace(/\B(?=(\d{3})+(?!\d))/g, ',') + suffix;
          if (p < 1) requestAnimationFrame(tick);
          else el.textContent = raw.replace(/^(\d+(?:\.\d+)?)/, (m) => Number(m).toLocaleString()) + suffix;
        };
        requestAnimationFrame(tick);
        co.unobserve(el);
      });
    }, { threshold: 0.4 });
    counters.forEach((c) => co.observe(c));
  }
})();

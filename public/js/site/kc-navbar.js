document.addEventListener('DOMContentLoaded', function () {

  const isMobile = () => window.innerWidth <= 900;

  // ── Mobile menu ──
  const navLinks     = document.getElementById('kcNavLinks');
  const mobileToggle = document.getElementById('kcMobileToggle');
  const navbar       = document.querySelector('.kc-main-nav');

  mobileToggle?.addEventListener('click', function () {
    const isOpen = navLinks.classList.toggle('kc-mobile-open');
    mobileToggle.setAttribute('aria-expanded', String(isOpen));
    if (isOpen && navbar) {
      navLinks.style.top = navbar.getBoundingClientRect().bottom + 'px';
    }
  });

  // Count statistics up when they enter the viewport.
  const counters = document.querySelectorAll('[data-count-up]');
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function animateCounter(counter) {
    const originalValue = counter.textContent.trim();
    const match = originalValue.match(/^([\d,]+(?:\.\d+)?)\s*(.*)$/);

    if (!match) {
      return;
    }

    const target = Number(match[1].replaceAll(',', ''));
    const suffix = match[2];
    const decimals = (match[1].split('.')[1] || '').length;
    const hasGrouping = match[1].includes(',');

    if (!Number.isFinite(target) || prefersReducedMotion) {
      return;
    }

    const numberFormat = new Intl.NumberFormat(document.documentElement.lang || 'en', {
      minimumFractionDigits: decimals,
      maximumFractionDigits: decimals,
    });
    const duration = 1500;
    let startTime = null;

    counter.classList.add('is-counting');
    counter.textContent = `0${suffix}`;

    function frame(timestamp) {
      startTime ??= timestamp;
      const progress = Math.min((timestamp - startTime) / duration, 1);
      const easedProgress = 1 - ((1 - progress) ** 3);
      const value = target * easedProgress;
      const displayValue = hasGrouping ? numberFormat.format(value) : value.toFixed(decimals);

      counter.textContent = `${displayValue}${suffix}`;

      if (progress < 1) {
        window.requestAnimationFrame(frame);
      } else {
        counter.textContent = originalValue;
        counter.classList.remove('is-counting');
      }
    }

    window.requestAnimationFrame(frame);
  }

  if (counters.length) {
    if ('IntersectionObserver' in window) {
      const counterObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            animateCounter(entry.target);
            counterObserver.unobserve(entry.target);
          }
        });
      }, { threshold: 0.45 });

      counters.forEach((counter) => counterObserver.observe(counter));
    } else {
      counters.forEach(animateCounter);
    }
  }

  // ── All dropdowns — querySelectorAll so all work ──
  const allDropdowns = document.querySelectorAll('.kc-explore-li');

  allDropdowns.forEach(function (li) {
    const btn = li.querySelector('.kc-nav-btn, .kc-login-trigger');

    // Desktop: hover open/close
    li.addEventListener('mouseenter', () => {
      if (!isMobile()) {
        allDropdowns.forEach(other => { if (other !== li) other.classList.remove('open'); });
        li.classList.add('open');
      }
    });
    li.addEventListener('mouseleave', () => {
      if (!isMobile()) li.classList.remove('open');
    });

    // Mobile: click toggle
    btn?.addEventListener('click', (e) => {
      if (isMobile()) {
        e.stopPropagation();
        const wasOpen = li.classList.contains('open');
        // Close all first
        allDropdowns.forEach(other => other.classList.remove('open'));
        // Toggle current
        if (!wasOpen) li.classList.add('open');
        btn.setAttribute('aria-expanded', String(!wasOpen));
      }
    });
  });

  // Outside click — close all dropdowns
  document.addEventListener('click', (e) => {
    allDropdowns.forEach(li => {
      if (!li.contains(e.target)) li.classList.remove('open');
    });
  });

  // ── Banner close ──
  document.querySelector('.kc-banner-close')?.addEventListener('click', () => {
    document.getElementById('kcAnnouncementBar')?.remove();
  });

  // ── Copy coupon (code comes from site settings) ──
  const couponBadge = document.querySelector('.kc-coupon-badge');
  couponBadge?.addEventListener('click', function () {
    navigator.clipboard?.writeText(couponBadge.dataset.copy || couponBadge.textContent).catch(() => {});
    const orig = couponBadge.textContent;
    couponBadge.textContent = '✓ ' + (couponBadge.dataset.copied || 'Copied!');
    setTimeout(() => (couponBadge.textContent = orig), 1600);
  });

  // ── Light / dark theme (initial value is set inline in <head> before paint) ──
  document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      const root = document.documentElement;
      const next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
      root.setAttribute('data-theme', next);
      try { localStorage.setItem('kcti-theme', next); } catch (e) {}
    });
  });

  // ── Scroll reveal: cards and section headings fade up as they enter the screen ──
  const revealables = document.querySelectorAll(
    '.ms-section-head, .kc-ccard, .kc-block, .kc-side-card, .ms-card, .ms-course-card, .ms-teacher-card, .ms-alumni-card, .ms-stat, .ms-gallery-item, .ms-video-banner, .ms-form-card, .ms-news-list'
  );

  if (document.documentElement.classList.contains('js-reveal')) {
    if (!('IntersectionObserver' in window)) {
      revealables.forEach(el => el.classList.add('kc-reveal', 'is-visible'));
    } else {
      const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
            // Drop the stagger delay once shown, so hover effects respond instantly.
            setTimeout(() => { entry.target.style.transitionDelay = ''; }, 1100);
          }
        });
      }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

      revealables.forEach((el) => {
        // Stagger siblings in the same grid row.
        const index = Array.prototype.indexOf.call(el.parentElement ? el.parentElement.children : [], el);
        el.style.transitionDelay = ((index % 4) * 90) + 'ms';
        el.classList.add('kc-reveal');
        observer.observe(el);
      });
    }
  }

});

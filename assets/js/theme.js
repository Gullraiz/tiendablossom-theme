(function () {
  /* 1. Mobile Navigation Drawer */
  const toggleBtn = document.querySelector('.mobile-menu-toggle');
  const mobileDrawer = document.querySelector('.mobile-nav-drawer');

  if (toggleBtn && mobileDrawer) {
    const setMenuOpen = (isOpen) => {
      toggleBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      mobileDrawer.classList.toggle('is-open', isOpen);
      document.body.classList.toggle('mobile-menu-open', isOpen);
    };

    toggleBtn.addEventListener('click', () => {
      setMenuOpen(toggleBtn.getAttribute('aria-expanded') !== 'true');
    });

    mobileDrawer.querySelectorAll('a').forEach((link) => {
      link.addEventListener('click', () => setMenuOpen(false));
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') setMenuOpen(false);
    });
  }

  /* 2. Smooth Scroll-Reveal Animations (respects prefers-reduced-motion) */
  const revealEls = document.querySelectorAll('[data-reveal]');
  if (revealEls.length && 'IntersectionObserver' in window) {
    const observer = new IntersectionObserver(
      (entries, obs) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-revealed');
            obs.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.12, rootMargin: '0px 0px -30px 0px' }
    );
    revealEls.forEach((el) => observer.observe(el));
  } else {
    revealEls.forEach((el) => el.classList.add('is-revealed'));
  }

  /* 3. Single Product Page Interactive Gallery & Lightbox */
  const mainImg = document.getElementById('pdp-main-image');
  const thumbs = document.querySelectorAll('.pdp-thumb');
  const lightbox = document.getElementById('pdp-lightbox');
  const lightboxImg = document.getElementById('pdp-lightbox-img');

  if (mainImg && thumbs.length) {
    thumbs.forEach((btn) => {
      btn.addEventListener('click', () => {
        const nextSrc = btn.getAttribute('data-gallery-src');
        if (!nextSrc || mainImg.src === nextSrc) return;

        thumbs.forEach((t) => t.classList.remove('is-active'));
        btn.classList.add('is-active');

        mainImg.classList.add('is-switching');
        setTimeout(() => {
          mainImg.src = nextSrc;
          if (lightboxImg) lightboxImg.src = nextSrc;
          mainImg.classList.remove('is-switching');
        }, 140);
      });
    });
  }

  if (lightbox && mainImg) {
    const openLightbox = () => {
      if (lightboxImg) lightboxImg.src = mainImg.src;
      lightbox.hidden = false;
      document.body.style.overflow = 'hidden';
    };
    const closeLightbox = () => {
      lightbox.hidden = true;
      document.body.style.overflow = '';
    };

    document.querySelectorAll('[data-lightbox-trigger]').forEach((el) => {
      el.addEventListener('click', openLightbox);
    });

    const closeBtn = lightbox.querySelector('.pdp-lightbox-close');
    if (closeBtn) closeBtn.addEventListener('click', closeLightbox);
    lightbox.addEventListener('click', (e) => {
      if (e.target === lightbox) closeLightbox();
    });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && !lightbox.hidden) closeLightbox();
    });
  }

  /* 4. Quantity Stepper Buttons (- / +) on Product Page */
  document.querySelectorAll('.pdp-buy-form .quantity').forEach((qtyWrap) => {
    const input = qtyWrap.querySelector('input.qty');
    if (!input || qtyWrap.querySelector('.qty-step')) return;

    const minus = document.createElement('button');
    minus.type = 'button';
    minus.className = 'qty-step qty-minus';
    minus.textContent = '−';
    minus.setAttribute('aria-label', 'Decrease quantity');

    const plus = document.createElement('button');
    plus.type = 'button';
    plus.className = 'qty-step qty-plus';
    plus.textContent = '+';
    plus.setAttribute('aria-label', 'Increase quantity');

    qtyWrap.prepend(minus);
    qtyWrap.append(plus);

    const stepVal = (delta) => {
      const min = parseFloat(input.min) || 1;
      const max = parseFloat(input.max) || 999;
      const cur = parseFloat(input.value) || min;
      const next = Math.min(max, Math.max(min, cur + delta));
      input.value = next;
      input.dispatchEvent(new Event('change', { bubbles: true }));
    };

    minus.addEventListener('click', () => stepVal(-1));
    plus.addEventListener('click', () => stepVal(1));
  });

  /* 5. Sticky Mobile Add-to-Cart Bar */
  const buyForm = document.getElementById('pdp-buy-form');
  const stickyBar = document.getElementById('pdp-sticky-bar');
  if (buyForm && stickyBar && 'IntersectionObserver' in window) {
    const buyObserver = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          const show = !entry.isIntersecting && entry.boundingClientRect.top < 0;
          stickyBar.classList.toggle('is-visible', show);
          stickyBar.setAttribute('aria-hidden', show ? 'false' : 'true');
        });
      },
      { threshold: 0 }
    );
    buyObserver.observe(buyForm);

    const scrollBtn = stickyBar.querySelector('[data-scroll-to-buy]');
    if (scrollBtn) {
      scrollBtn.addEventListener('click', () => {
        buyForm.scrollIntoView({ behavior: 'smooth', block: 'center' });
      });
    }
  }
})();

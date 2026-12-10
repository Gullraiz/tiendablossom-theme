(function () {
  /* 1. Animated Luxury Hero Slider */
  const slider = document.querySelector('[data-hero-slider]');
  if (slider) {
    const slides = Array.from(slider.querySelectorAll('.hero-slide'));
    const dots = Array.from(slider.querySelectorAll('[data-hero-dot]'));
    const prevBtn = slider.querySelector('[data-hero-prev]');
    const nextBtn = slider.querySelector('[data-hero-next]');
    let current = 0;
    let timer = null;

    const goTo = (index) => {
      current = (index + slides.length) % slides.length;
      slides.forEach((s, i) => s.classList.toggle('is-active', i === current));
      dots.forEach((d, i) => d.classList.toggle('is-active', i === current));
    };

    const stopAuto = () => { if (timer) clearInterval(timer); };
    const startAuto = () => {
      stopAuto();
      timer = setInterval(() => goTo(current + 1), 6000);
    };

    if (prevBtn) prevBtn.addEventListener('click', () => { goTo(current - 1); startAuto(); });
    if (nextBtn) nextBtn.addEventListener('click', () => { goTo(current + 1); startAuto(); });
    dots.forEach((dot, i) => dot.addEventListener('click', () => { goTo(i); startAuto(); }));

    slider.addEventListener('mouseenter', stopAuto);
    slider.addEventListener('mouseleave', startAuto);

    let touchStartX = 0;
    slider.addEventListener('touchstart', (e) => { touchStartX = e.changedTouches[0].screenX; }, { passive: true });
    slider.addEventListener('touchend', (e) => {
      const diff = e.changedTouches[0].screenX - touchStartX;
      if (Math.abs(diff) > 45) {
        goTo(diff > 0 ? current - 1 : current + 1);
        startAuto();
      }
    }, { passive: true });

    startAuto();
  }

  /* 2. Mobile Navigation Drawer + Submenu Accordions */
  const toggleBtn = document.querySelector('.mobile-menu-toggle');
  const mobileDrawer = document.querySelector('.mobile-nav-drawer');

  if (toggleBtn && mobileDrawer) {
    const setMenuOpen = (isOpen) => {
      toggleBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      toggleBtn.classList.toggle('is-open', isOpen);
      mobileDrawer.classList.toggle('is-open', isOpen);
      document.body.classList.toggle('mobile-menu-open', isOpen);
    };

    toggleBtn.addEventListener('click', () => {
      setMenuOpen(toggleBtn.getAttribute('aria-expanded') !== 'true');
    });

    // Add +/- toggle buttons for any submenu items on mobile
    mobileDrawer.querySelectorAll('.menu-item-has-children').forEach((item) => {
      const sub = item.querySelector(':scope > .sub-menu');
      if (!sub) return;
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'mobile-sub-toggle';
      btn.setAttribute('aria-expanded', 'false');
      btn.textContent = '+';
      item.insertBefore(btn, sub);

      btn.addEventListener('click', (e) => {
        e.preventDefault();
        const expanded = btn.getAttribute('aria-expanded') === 'true';
        btn.setAttribute('aria-expanded', expanded ? 'false' : 'true');
        btn.textContent = expanded ? '+' : '−';
        item.classList.toggle('sub-open', !expanded);
      });
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') setMenuOpen(false);
    });
  }

  /* 3. Slide-Out Quick Bag Drawer */
  const cartDrawer = document.getElementById('tb-cart-drawer');
  const cartBackdrop = document.getElementById('tb-cart-backdrop');

  const openCartDrawer = () => {
    if (!cartDrawer || !cartBackdrop) return;
    cartBackdrop.hidden = false;
    cartDrawer.classList.add('is-open');
    cartDrawer.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
  };

  const closeCartDrawer = () => {
    if (!cartDrawer || !cartBackdrop) return;
    cartBackdrop.hidden = true;
    cartDrawer.classList.remove('is-open');
    cartDrawer.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
  };

  if (cartDrawer && cartBackdrop) {
    document.querySelectorAll('[data-open-cart]').forEach((el) => {
      el.addEventListener('click', (e) => {
        e.preventDefault();
        openCartDrawer();
      });
    });

    document.querySelectorAll('[data-close-cart]').forEach((el) => {
      el.addEventListener('click', closeCartDrawer);
    });
    cartBackdrop.addEventListener('click', closeCartDrawer);

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && cartDrawer.classList.contains('is-open')) {
        closeCartDrawer();
      }
    });

    // Automatically slide open the Bag Drawer whenever WooCommerce adds a product via AJAX
    if (window.jQuery) {
      window.jQuery(document.body).on('added_to_cart', function () {
        openCartDrawer();
      });
    }
  }

  /* 4. Staggered Scroll-Reveal Animations for Sections & Product Cards */
  document.querySelectorAll('.woocommerce ul.products li.product').forEach((card, idx) => {
    card.setAttribute('data-reveal', '');
    card.style.transitionDelay = (idx % 4) * 75 + 'ms';
  });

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
      { threshold: 0.08, rootMargin: '0px 0px -20px 0px' }
    );
    revealEls.forEach((el) => observer.observe(el));
  } else {
    revealEls.forEach((el) => el.classList.add('is-revealed'));
  }

  /* 5. Single Product Page Interactive Gallery & Lightbox */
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

  /* 6. Quantity Stepper Buttons (- / +) on Product Page */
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

  /* 7. Sticky Mobile Add-to-Cart Bar */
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

(function () {
  'use strict';

  const THEME_KEY = 'ohyess_theme';
  const html = document.documentElement;

  function getPreferredTheme() {
    const saved = localStorage.getItem(THEME_KEY);
    if (saved) return saved;
    return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
  }

  function setTheme(theme) {
    html.setAttribute('data-mdb-theme', theme);
    localStorage.setItem(THEME_KEY, theme);
    document.querySelectorAll('.theme-icon-light, .theme-icon-dark').forEach(el => {
      const hide = theme === 'light' ? el.classList.contains('theme-icon-light') : el.classList.contains('theme-icon-dark');
      el.classList.toggle('d-none', hide);
    });
  }

  setTheme(getPreferredTheme());

  document.querySelectorAll('[data-theme-toggle]').forEach(btn => {
    btn.addEventListener('click', () => {
      const current = html.getAttribute('data-mdb-theme') || 'light';
      setTheme(current === 'dark' ? 'light' : 'dark');
    });
  });

  if (typeof mdb !== 'undefined') {
    mdb.initMDB({ Modal: mdb.Modal, Dropdown: mdb.Dropdown, Ripple: mdb.Ripple, Sidenav: mdb.Sidenav, Collapse: mdb.Collapse });
  }

  // Navbar scroll effect
  const nav = document.getElementById('mainNav');
  if (nav) {
    const onScroll = () => nav.classList.toggle('scrolled', window.scrollY > 20);
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  // Scroll reveal
  const revealEls = document.querySelectorAll('.reveal');
  if (revealEls.length && 'IntersectionObserver' in window) {
    const io = new IntersectionObserver((entries) => {
      entries.forEach(e => {
        if (e.isIntersecting) {
          e.target.classList.add('visible');
          io.unobserve(e.target);
        }
      });
    }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });
    revealEls.forEach(el => io.observe(el));
  } else {
    revealEls.forEach(el => el.classList.add('visible'));
  }

  function showToast(msg) {
    const toast = document.getElementById('cartToast');
    if (!toast) return;
    if (msg) toast.innerHTML = '<i class="fas fa-check-circle me-2"></i>' + msg;
    toast.classList.add('show');
    setTimeout(() => toast.classList.remove('show'), 2200);
  }

  // Add to cart
  document.querySelectorAll('[data-add-cart]').forEach(btn => {
    btn.addEventListener('click', async function (e) {
      e.preventDefault();
      const id = this.dataset.productId;
      const orig = this.innerHTML;
      const formData = new FormData();
      formData.append('product_id', id);
      formData.append('action', 'add');
      try {
        const res = await fetch(window.APP_URL + '/api/cart.php', { method: 'POST', body: formData });
        const data = await res.json();
        if (data.success) {
          document.querySelectorAll('.cart-count-badge').forEach(b => {
            b.textContent = data.count;
            b.classList.toggle('d-none', data.count < 1);
          });
          showToast('Added to cart');
          this.innerHTML = '<i class="fas fa-check"></i>';
          setTimeout(() => { this.innerHTML = orig; }, 1200);
        }
      } catch (err) {
        console.error(err);
      }
    });
  });

  document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', function (e) {
      const href = this.getAttribute('href');
      if (href.length < 2) return;
      const target = document.querySelector(href);
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });
})();

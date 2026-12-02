(function () {
  'use strict';

  var prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---- Sticky header state ---- */
  var header = document.querySelector('.site-header');
  function onScroll() {
    if (!header) return;
    header.classList.toggle('is-scrolled', window.scrollY > 12);

    var backToTop = document.querySelector('.back-to-top');
    if (backToTop) backToTop.classList.toggle('is-visible', window.scrollY > 600);
  }
  document.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  /* ---- Mobile navigation ---- */
  var navToggle = document.querySelector('.nav-toggle');
  var navMobile = document.querySelector('.nav-mobile');
  var navClose = document.querySelector('.nav-mobile__close');

  function closeMobileNav() {
    if (!navToggle || !navMobile) return;
    navToggle.setAttribute('aria-expanded', 'false');
    navMobile.classList.remove('is-open');
    document.body.classList.remove('nav-open');
  }

  if (navToggle && navMobile) {
    navToggle.addEventListener('click', function () {
      var isOpen = navToggle.getAttribute('aria-expanded') === 'true';
      navToggle.setAttribute('aria-expanded', String(!isOpen));
      navMobile.classList.toggle('is-open', !isOpen);
      document.body.classList.toggle('nav-open', !isOpen);
    });

    if (navClose) navClose.addEventListener('click', closeMobileNav);

    navMobile.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', closeMobileNav);
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && navMobile.classList.contains('is-open')) {
        closeMobileNav();
        navToggle.focus();
      }
    });
  }

  /* ---- WhatsApp links: built client-side from data-context so the
     number/message logic lives in one place (mirrors functions.php) --- */
  var WHATSAPP_NUMBER = document.documentElement.getAttribute('data-whatsapp-number') || '';
  var WHATSAPP_MESSAGES = {
    general:  'Hello Mart Code I.T Limited, I would like to discuss a project.',
    website:  'Hello Mart Code I.T Limited, I am interested in your website development service. I would like to discuss my project.',
    software: 'Hello Mart Code I.T Limited, I am interested in custom software development. I would like to discuss my requirements.',
    webapp:   'Hello Mart Code I.T Limited, I am interested in web application development. I would like to discuss my project.',
    mobile:   'Hello Mart Code I.T Limited, I am interested in mobile application development. I would like to discuss my project.',
    hosting:  'Hello Mart Code I.T Limited, I would like to know more about your hosting plans.',
    domain:   'Hello Mart Code I.T Limited, I would like to register a domain name.',
    pricing:  'Hello Mart Code I.T Limited, I would like a custom quote for my project.'
  };

  document.querySelectorAll('[data-whatsapp]').forEach(function (el) {
    var context = el.getAttribute('data-whatsapp') || 'general';
    var message = WHATSAPP_MESSAGES[context] || WHATSAPP_MESSAGES.general;
    var url = 'https://wa.me/' + WHATSAPP_NUMBER + '?text=' + encodeURIComponent(message);
    el.setAttribute('href', url);
    el.setAttribute('target', '_blank');
    el.setAttribute('rel', 'noopener noreferrer');
  });

  /* ---- FAQ accordion ---- */
  document.querySelectorAll('.faq-item__question').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var item = btn.closest('.faq-item');
      var expanded = btn.getAttribute('aria-expanded') === 'true';
      btn.setAttribute('aria-expanded', String(!expanded));
      item.classList.toggle('is-open', !expanded);
    });
  });

  /* ---- Back to top ---- */
  var backToTop = document.querySelector('.back-to-top');
  if (backToTop) {
    backToTop.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: prefersReducedMotion ? 'auto' : 'smooth' });
    });
  }

  /* ---- Portfolio filtering (used on /portfolio/) ---- */
  var filterButtons = document.querySelectorAll('[data-filter]');
  var portfolioItems = document.querySelectorAll('[data-industry]');
  filterButtons.forEach(function (btn) {
    btn.addEventListener('click', function () {
      filterButtons.forEach(function (b) { b.setAttribute('aria-pressed', 'false'); });
      btn.setAttribute('aria-pressed', 'true');
      var filter = btn.getAttribute('data-filter');
      portfolioItems.forEach(function (item) {
        var show = filter === 'all' || item.getAttribute('data-industry') === filter;
        item.style.display = show ? '' : 'none';
      });
    });
  });

  /* ---- One deliberate reveal on load for hero content only ---- */
  if (!prefersReducedMotion) {
    var heroContent = document.querySelector('.hero__content');
    if (heroContent) {
      heroContent.style.opacity = '0';
      heroContent.style.transform = 'translateY(14px)';
      requestAnimationFrame(function () {
        heroContent.style.transition = 'opacity 600ms cubic-bezier(0.22,1,0.36,1), transform 600ms cubic-bezier(0.22,1,0.36,1)';
        heroContent.style.opacity = '1';
        heroContent.style.transform = 'translateY(0)';
      });
    }
  }
})();

/* ---- Navbar scroll behavior ---- */
const navbar = document.getElementById('navbar');
const backTop = document.getElementById('backTop');
const navLinks = document.querySelectorAll('.nav-links a');

let lastScrollY = window.scrollY;
let scrollThreshold = 30;

window.addEventListener('scroll', () => {
  const scrollY = window.scrollY;
  const scrollDifference = scrollY - lastScrollY;

  // Always show at the top
  if (scrollY <= 20) {
    navbar.classList.remove('nav-hidden');
  }

  // Hide only after scrolling down 30px
  else if (scrollDifference > scrollThreshold) {
    navbar.classList.add('nav-hidden');
    lastScrollY = scrollY;
  }

  // Show only after scrolling up 30px
  else if (scrollDifference < -scrollThreshold) {
    navbar.classList.remove('nav-hidden');
    lastScrollY = scrollY;
  }

  // Keep your existing scrolled state
  if (scrollY > 60) {
    navbar.classList.add('scrolled');
  } else {
    navbar.classList.remove('scrolled');
  }

  // Back to top
  if (scrollY > 400) {
    backTop.classList.add('visible');
  } else {
    backTop.classList.remove('visible');
  }

  // Update active navigation
  updateActiveNav();
});


/* ============================================================
   ACTIVE NAVIGATION
   ============================================================ */

let isProgrammaticScroll = false;

document.querySelectorAll('.nav-links a[href*="#"]').forEach(link => {
  link.addEventListener('click', function (e) {
    const target = document.querySelector(this.getAttribute('href'));
    if (!target) return;
    e.preventDefault();

    navLinks.forEach(navLink => navLink.classList.remove('active'));
    this.classList.add('active');

    isProgrammaticScroll = true;

    const offset = parseInt(
      getComputedStyle(document.documentElement).getPropertyValue('--nav-h')
    ) || 84;

    window.scrollTo({
      top: target.offsetTop - offset,
      behavior: 'smooth'
    });

    // Re-enable scroll-based updates once the smooth scroll settles
    clearTimeout(window._navScrollLock);
    window._navScrollLock = setTimeout(() => {
      isProgrammaticScroll = false;
    }, 700); // slightly longer than the scroll animation typically takes
  });
});

const sections = document.querySelectorAll(
  'section[id]:not(#contact)'
);

function updateActiveNav() {

  if (isProgrammaticScroll) return;

  const scrollPosition =
    window.scrollY + navbar.offsetHeight + 100;

  let currentSection = 'home';

  sections.forEach(section => {

    if (scrollPosition >= section.offsetTop) {
      currentSection = section.id;
    }

  });

  navLinks.forEach(link => {

    const target = link.getAttribute('href');
    const hash = target ? target.split('#')[1] : '';
    link.classList.toggle('active', hash === currentSection);

  });
}

// Initial active state
window.addEventListener('load', updateActiveNav);


/* ---- Back to top ---- */

backTop.addEventListener('click', () => {
  window.scrollTo({
    top: 0,
    behavior: 'smooth'
  });
});


/* ---- Hamburger menu ---- */

const hamburger = document.getElementById('hamburger');
const mobileNav = document.getElementById('mobileNav');

hamburger.addEventListener('click', () => {
  const isOpen = hamburger.classList.toggle('open');

  mobileNav.classList.toggle('open', isOpen);

  hamburger.setAttribute('aria-expanded', isOpen);
  mobileNav.setAttribute('aria-hidden', !isOpen);
});

mobileNav.querySelectorAll('a').forEach(a => {

  a.addEventListener('click', () => {

    hamburger.classList.remove('open');
    mobileNav.classList.remove('open');

    hamburger.setAttribute('aria-expanded', 'false');
    mobileNav.setAttribute('aria-hidden', 'true');

  });

});


/* ============================================================
   PROGRESSIVE NAVIGATION
============================================================ */

const navItems = document.querySelectorAll(
  '.nav-links li[data-nav-item]'
);

function syncMobileNavigation() {

  navItems.forEach(item => {

    const key = item.dataset.navItem;

    const mobileItem = document.querySelector(
      `[data-mobile-nav="${key}"]`
    );

    if (!mobileItem) return;

    /*
     * An item is considered visible only when:
     * 1. The item itself is not display:none
     * 2. The desktop navigation itself is not display:none
     */

    const nav = item.closest('.nav-links');

    const navHidden =
      !nav ||
      window.getComputedStyle(nav).display === 'none';

    const itemHidden =
      window.getComputedStyle(item).display === 'none';

    const shouldShowInMobile =
      navHidden || itemHidden;

    mobileItem.style.display =
      shouldShowInMobile ? 'block' : 'none';

  });

}


/* Initial sync */
syncMobileNavigation();


/* Sync whenever screen size changes */
window.addEventListener(
  'resize',
  syncMobileNavigation
);


/* ---- Intersection Observer for scroll animations ---- */

const revealEls = document.querySelectorAll('.reveal');

const observer = new IntersectionObserver((entries) => {

  entries.forEach(entry => {

    if (entry.isIntersecting) {

      entry.target.classList.add('visible');

      observer.unobserve(entry.target);

    }

  });

}, {
  threshold: 0.12,
  rootMargin: '0px 0px -40px 0px'
});

revealEls.forEach(el => observer.observe(el));

/* ---- Auto-resize contact message textarea ---- */

const messageFields = document.querySelectorAll('.contact-form textarea');

messageFields.forEach(field => {

  const maxHeight = 220;

  const resize = () => {
    field.style.height = 'auto';
    field.style.height = Math.min(field.scrollHeight, maxHeight) + 'px';
  };

  field.addEventListener('input', resize);

  resize();

});
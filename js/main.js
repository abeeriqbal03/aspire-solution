/**
 * Aspire Solution — Main JavaScript
 * Handles: navbar, scroll reveal, testimonials slider, contact form AJAX,
 *          WhatsApp button, back-to-top, portfolio filter, FAQ accordion
 */

document.addEventListener('DOMContentLoaded', () => {

  /* ============================================================
     NAVBAR — scroll class + mobile toggle
     ============================================================ */
  const navbar    = document.querySelector('.navbar');
  const navToggle = document.querySelector('.nav-toggle');
  const navLinks  = document.querySelector('.nav-links');

  window.addEventListener('scroll', () => {
    navbar.classList.toggle('scrolled', window.scrollY > 50);
    backToTop.classList.toggle('show', window.scrollY > 400);
  }, { passive: true });

  navToggle?.addEventListener('click', () => {
    navLinks.classList.toggle('open');
    navToggle.querySelector('svg').innerHTML = navLinks.classList.contains('open')
      ? '<line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>'
      : '<line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/>';
  });

  // close mobile nav on link click
  document.querySelectorAll('.nav-links a').forEach(a => {
    a.addEventListener('click', () => { navLinks?.classList.remove('open'); });
  });

  /* ============================================================
     SCROLL REVEAL (Intersection Observer)
     ============================================================ */
  const revealEls = document.querySelectorAll('.reveal, .reveal-left, .reveal-right');
  const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); } });
  }, { threshold: 0.12, rootMargin: '0px 0px -60px 0px' });

  revealEls.forEach(el => revealObserver.observe(el));

  /* ============================================================
     COUNTER ANIMATION (stats bar)
     ============================================================ */
  const counters = document.querySelectorAll('[data-count]');
  const countObs = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (!e.isIntersecting) return;
      const el = e.target;
      const target = parseInt(el.dataset.count);
      const suffix = el.dataset.suffix || '';
      let current = 0;
      const step = Math.ceil(target / 60);
      const timer = setInterval(() => {
        current = Math.min(current + step, target);
        el.textContent = current + suffix;
        if (current >= target) clearInterval(timer);
      }, 24);
      countObs.unobserve(el);
    });
  }, { threshold: 0.5 });
  counters.forEach(c => countObs.observe(c));

  /* ============================================================
     TESTIMONIALS SLIDER
     ============================================================ */
  const track  = document.querySelector('.testimonials-track');
  const slides = document.querySelectorAll('.testimonial-slide');
  const dots   = document.querySelectorAll('.slider-dot');
  const prevBtn = document.querySelector('.slider-btn-prev');
  const nextBtn = document.querySelector('.slider-btn-next');
  let current = 0, autoTimer;

  function goTo(index) {
    current = (index + slides.length) % slides.length;
    track && (track.style.transform = `translateX(-${current * 100}%)`);
    dots.forEach((d, i) => d.classList.toggle('active', i === current));
  }

  function startAuto() {
    autoTimer = setInterval(() => goTo(current + 1), 5000);
  }

  prevBtn?.addEventListener('click', () => { clearInterval(autoTimer); goTo(current - 1); startAuto(); });
  nextBtn?.addEventListener('click', () => { clearInterval(autoTimer); goTo(current + 1); startAuto(); });
  dots.forEach((d, i) => d.addEventListener('click', () => { clearInterval(autoTimer); goTo(i); startAuto(); }));
  if (slides.length) { goTo(0); startAuto(); }

  /* ============================================================
     PORTFOLIO FILTER
     ============================================================ */
  const filterBtns  = document.querySelectorAll('.filter-btn');
  const portCards   = document.querySelectorAll('.portfolio-card');

  filterBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      filterBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      const filter = btn.dataset.filter;
      portCards.forEach(card => {
        const matches = filter === 'all' || card.dataset.cat === filter;
        card.style.display = matches ? '' : 'none';
      });
    });
  });

  /* ============================================================
     CONTACT FORM — AJAX Submission
     ============================================================ */
  const contactForm = document.getElementById('contactForm');
  const formMsg     = document.getElementById('formMsg');

  contactForm?.addEventListener('submit', async (e) => {
    e.preventDefault();
    const btn = contactForm.querySelector('button[type="submit"]');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner"></span> Sending…';

    try {
      const resp = await fetch('/process/contact.php', {
        method: 'POST',
        body:   new FormData(contactForm),
      });
      const data = await resp.json();
      formMsg.style.display = 'block';
      if (data.success) {
        formMsg.className = 'form-msg success';
        formMsg.textContent = '✅ ' + data.message;
        contactForm.reset();
      } else {
        formMsg.className = 'form-msg error';
        formMsg.textContent = '❌ ' + data.message;
      }
    } catch (err) {
      formMsg.className = 'form-msg error';
      formMsg.textContent = '❌ Something went wrong. Please try again.';
      formMsg.style.display = 'block';
    }

    btn.disabled = false;
    btn.innerHTML = 'Send Message <span>→</span>';

    setTimeout(() => { formMsg.style.display = 'none'; }, 6000);
  });

  /* ============================================================
     FAQ ACCORDION
     ============================================================ */
  document.querySelectorAll('.faq-question').forEach(q => {
    q.addEventListener('click', () => {
      const item = q.closest('.faq-item');
      const isOpen = item.classList.contains('open');
      document.querySelectorAll('.faq-item').forEach(i => i.classList.remove('open'));
      if (!isOpen) item.classList.add('open');
    });
  });

  /* ============================================================
     BACK TO TOP
     ============================================================ */
  const backToTop = document.getElementById('backToTop');
  backToTop?.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

  /* ============================================================
     SMOOTH ACTIVE NAV based on scroll position (single-page sections)
     ============================================================ */
  const sections = document.querySelectorAll('section[id]');
  const navLinks2 = document.querySelectorAll('.nav-links a');
  window.addEventListener('scroll', () => {
    let current = '';
    sections.forEach(sec => {
      if (window.scrollY >= sec.offsetTop - 120) current = sec.id;
    });
    navLinks2.forEach(a => {
      a.classList.toggle('active', a.getAttribute('href')?.includes(current) && current !== '');
    });
  }, { passive: true });

});

/* Buzzetic Digital Marketing Agency — Bespoke GSAP + Lenis Motion Layer */
(function () {
  const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const ACCENT = '#3b82f6';

  // Electric blue scroll progress bar
  const bar = document.createElement('div');
  bar.id = 'bz-scroll-progress';
  bar.setAttribute('aria-hidden', 'true');
  bar.style.cssText = `position:fixed;top:0;left:0;width:100%;height:3px;z-index:9999;transform-origin:left center;transform:scaleX(0);background:linear-gradient(90deg,${ACCENT},#60a5fa,#10b981);pointer-events:none;`;
  document.body.appendChild(bar);
  const updateBar = () => {
    const max = document.documentElement.scrollHeight - window.innerHeight;
    bar.style.transform = `scaleX(${max > 0 ? Math.min(1, Math.max(0, window.scrollY / max)) : 0})`;
  };
  window.addEventListener('scroll', updateBar, { passive: true });
  updateBar();

  if (reduced) return;

  // Fine-pointer desktop cursor ring
  const finePointer = window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  if (finePointer) {
    const ring = document.createElement('div');
    ring.setAttribute('aria-hidden', 'true');
    ring.style.cssText = 'position:fixed;top:0;left:0;width:28px;height:28px;border-radius:9999px;border:1.5px solid rgba(59,130,246,0.55);pointer-events:none;z-index:9998;transform:translate(-50%,-50%);transition:width 0.2s ease,height 0.2s ease,border-color 0.2s ease,background-color 0.2s ease;';
    document.body.appendChild(ring);
    let rx = window.innerWidth / 2, ry = window.innerHeight / 2, tx = rx, ty = ry;
    window.addEventListener('mousemove', (e) => { tx = e.clientX; ty = e.clientY; }, { passive: true });
    (function loop() {
      rx += (tx - rx) * 0.16; ry += (ty - ry) * 0.16;
      ring.style.left = rx + 'px'; ring.style.top = ry + 'px';
      requestAnimationFrame(loop);
    })();
    document.addEventListener('mouseover', (e) => {
      const hit = !!e.target.closest('a, button');
      ring.style.width = hit ? '44px' : '28px';
      ring.style.height = hit ? '44px' : '28px';
      ring.style.borderColor = hit ? '#60a5fa' : 'rgba(59,130,246,0.55)';
      ring.style.backgroundColor = hit ? 'rgba(59,130,246,0.1)' : 'transparent';
    });
  }

  function initGSAP() {
    if (!window.gsap || !window.ScrollTrigger) return;
    gsap.registerPlugin(ScrollTrigger);

    if (window.Lenis) {
      const lenis = new Lenis({
        duration: 1.05,
        smoothWheel: true,
        prevent: (node) => !!node.closest('[data-lenis-prevent], .overflow-y-auto, pre, modal, dialog')
      });
      lenis.on('scroll', ScrollTrigger.update);
      gsap.ticker.add((time) => lenis.raf(time * 1000));
      gsap.ticker.lagSmoothing(0);
    }

    // Immediate hero choreography (clearProps guarantees visibility)
    const heroTargets = document.querySelectorAll('.hero h1, .hero p, .hero-cta, .hero-buttons, .page-hero h1, .page-hero p');
    if (heroTargets.length) {
      gsap.from(heroTargets, {
        autoAlpha: 0, y: 26, duration: 0.85, stagger: 0.09, ease: 'power3.out', clearProps: 'transform,opacity,visibility'
      });
    }

    // ScrollTrigger staggered reveals for cards & sections
    document.querySelectorAll('section').forEach((sec) => {
      if (sec.classList.contains('hero') || sec.classList.contains('page-hero')) return;
      const cards = sec.querySelectorAll('.card, .service-card, .pricing-card, .blog-card, .feature-card, .faq-item, .stat-card');
      if (cards.length) {
        gsap.from(cards, {
          autoAlpha: 0, y: 24, duration: 0.7, stagger: 0.07, ease: 'power3.out', clearProps: 'transform,opacity,visibility',
          scrollTrigger: { trigger: sec, start: 'top 86%', once: true }
        });
      }
    });

    // Subtle 3D tilt & magnetic CTAs on desktop
    if (finePointer) {
      document.querySelectorAll('.btn-primary, .nav-cta a').forEach((btn) => {
        btn.addEventListener('mousemove', (e) => {
          const r = btn.getBoundingClientRect();
          const dx = Math.max(-5, Math.min(5, (e.clientX - (r.left + r.width / 2)) * 0.16));
          const dy = Math.max(-5, Math.min(5, (e.clientY - (r.top + r.height / 2)) * 0.16));
          btn.style.transform = `translate(${dx}px, ${dy}px)`;
        });
        btn.addEventListener('mouseleave', () => { btn.style.transform = ''; });
      });

      document.querySelectorAll('.service-card, .pricing-card, .blog-card').forEach((card) => {
        card.addEventListener('mousemove', (e) => {
          const r = card.getBoundingClientRect();
          const dx = (e.clientX - r.left) / r.width - 0.5;
          const dy = (e.clientY - r.top) / r.height - 0.5;
          card.style.transform = `perspective(800px) rotateX(${(-dy * 3.5).toFixed(2)}deg) rotateY(${(dx * 3.5).toFixed(2)}deg) translateY(-3px)`;
        });
        card.addEventListener('mouseleave', () => { card.style.transform = ''; });
      });
    }

    // Animated ROI / stat counters (skip phones, years, times)
    document.querySelectorAll('.stat-number, .metric-value, .trust-stat h3, .kpi-num').forEach((el) => {
      const raw = (el.textContent || '').trim();
      const m = raw.match(/^([^\d]*)(\d+(?:\.\d+)?)([^\d]*)$/);
      if (!m) return;
      const num = parseFloat(m[2]);
      if (num > 1900 && num < 2100 && !m[3]) return; // skip year
      const isFloat = m[2].includes('.');
      const obj = { val: 0 };
      ScrollTrigger.create({
        trigger: el, start: 'top 90%', once: true,
        onEnter: () => {
          gsap.to(obj, {
            val: num, duration: 1.2, ease: 'power2.out',
            onUpdate: () => {
              el.textContent = m[1] + (isFloat ? obj.val.toFixed(1) : Math.round(obj.val)) + m[3];
            }
          });
        }
      });
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initGSAP);
  } else {
    initGSAP();
  }
})();

/**
 * KYROS SOLUTIONS — Navegación, transiciones y controles interactivos
 * Pure Vanilla JS + HTML5 Canvas + rAF Scroll Physics (60fps, zero external runtime dependencies)
 */
(() => {
  'use strict';

  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const isPointerFine = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  document.documentElement.classList.add('js-ready');

  const clamp = (v, min, max) => Math.min(max, Math.max(min, v));
  const lerp = (a, b, t) => a + (b - a) * t;

  const initMorphingHeader = () => {
    const header = document.getElementById('site-header');
    const megaWrap = document.querySelector('[data-mega-wrap]');
    const megaBtn = document.querySelector('[data-mega-toggle]');

    let closeTimer = null;
    const setMegaOpen = (open) => {
      if (!megaWrap || !megaBtn) return;
      megaWrap.classList.toggle('is-open', open);
      megaBtn.setAttribute('aria-expanded', String(open));
    };

    if (megaWrap && megaBtn) {
      let hoverOpen = false;
      megaWrap.addEventListener('mouseenter', () => {
        if (!isPointerFine) return;
        hoverOpen = !megaWrap.classList.contains('is-open');
        if (closeTimer) clearTimeout(closeTimer);
        setMegaOpen(true);
      });
      megaWrap.addEventListener('focusout', (event) => {
        if (!megaWrap.contains(event.relatedTarget)) setMegaOpen(false);
      });
      megaWrap.addEventListener('mouseleave', () => {
        closeTimer = setTimeout(() => setMegaOpen(false), 160);
      });
      megaBtn.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        setMegaOpen(hoverOpen || !megaWrap.classList.contains('is-open'));
        hoverOpen = false;
      });
      document.addEventListener('click', (e) => {
        if (!megaWrap.contains(e.target)) setMegaOpen(false);
      });
      document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && megaWrap.classList.contains('is-open')) {
          setMegaOpen(false);
          megaBtn.focus();
        }
      });
    }

    const mobileToggle = document.getElementById('nav-toggle');
    const mobileDrawer = document.getElementById('mobile-sheet');
    const iconOpen = document.getElementById('nav-icon-open');
    const iconClose = document.getElementById('nav-icon-close');
    if (mobileToggle && mobileDrawer) {
      const setMobile = (open) => {
        mobileDrawer.classList.toggle('is-open', open);
        mobileDrawer.setAttribute('aria-hidden', String(!open));
        mobileToggle.setAttribute('aria-expanded', String(open));
        mobileToggle.setAttribute('aria-label', open ? 'Cerrar menú' : 'Abrir menú');
        document.body.classList.toggle('overflow-hidden', open);
        if (iconOpen) iconOpen.classList.toggle('hidden', open);
        if (iconClose) iconClose.classList.toggle('hidden', !open);
      };
      window.matchMedia('(min-width: 1024px)').addEventListener('change', () => {
        if (mobileDrawer.classList.contains('is-open')) setMobile(false);
      });
      mobileToggle.addEventListener('click', () => setMobile(!mobileDrawer.classList.contains('is-open')));
      mobileDrawer.querySelectorAll('[data-sheet-close], a').forEach((el) => {
        el.addEventListener('click', () => setMobile(false));
      });
      document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') setMobile(false);
      });
    }

    if (!header) return;

    const themedSections = Array.from(document.querySelectorAll('[data-nav-theme]'));
    let lastY = window.scrollY;
    let hidden = false;

    const updateHeader = () => {
      const y = window.scrollY;
      const mode = y > 54 ? 'pill' : 'bar';
      header.setAttribute('data-nav-mode', mode);

      let tone = header.getAttribute('data-default-tone') || 'dark';
      const probeY = 46;
      for (const sec of themedSections) {
        const r = sec.getBoundingClientRect();
        if (r.top <= probeY && r.bottom >= probeY) {
          tone = sec.getAttribute('data-nav-theme') || 'dark';
          break;
        }
      }
      header.setAttribute('data-nav-tone', tone);

      const dy = y - lastY;
      const megaIsOpen = megaWrap?.classList.contains('is-open');
      if (y < 360 || megaIsOpen) {
        hidden = false;
      } else if (dy > 14 && y > 520) {
        hidden = true;
      } else if (dy < -8) {
        hidden = false;
      }
      header.setAttribute('data-nav-hidden', String(hidden));
      lastY = y;
    };

    updateHeader();
    window.addEventListener('scroll', updateHeader, { passive: true });
    window.addEventListener('resize', updateHeader, { passive: true });
  };

  const initScrollChoreography = () => {
    const recogPin = document.querySelector('[data-recog-pin]');
    if (!recogPin) return;
    const recogTrack = recogPin.querySelector('[data-recog-track]');
    const coinEl = recogPin?.querySelector('[data-coin]');
    const coinFill = recogPin?.querySelector('[data-coin-fill]');
    const coinMark = recogPin?.querySelector('[data-coin-mark]');

    let ticking = false;

    const update = () => {
      ticking = false;
      const vw = window.innerWidth;
      const vh = window.innerHeight;
      const isDesktop = vw >= 1024 && !prefersReducedMotion;

      // Block 8 Horizontal Glass Card Ribbon + Morphing Radar KYROS Coin
      if (recogPin && recogTrack) {
        if (isDesktop && vh >= 680) {
          const r = recogPin.getBoundingClientRect();
          const scrollable = Math.max(1, r.height - vh);
          const p = clamp(-r.top / scrollable, 0, 1);
          const maxShift = Math.max(0, recogTrack.scrollWidth - vw + 120);
          const shiftX = -maxShift * clamp(p / 0.86, 0, 1);
          recogTrack.style.transform = `translate3d(${shiftX.toFixed(1)}px, 0, 0)`;

          if (coinEl) {
            const coinEnter = clamp(p / 0.32, 0, 1);
            const coinLift = lerp(6, 0, coinEnter);
            const coinScale = lerp(0.86, 1.0, coinEnter);
            coinEl.style.transform = `translate3d(0, ${coinLift.toFixed(1)}px, 0) scale(${coinScale.toFixed(3)})`;
          }
          if (coinFill) {
            const fillP = clamp((p - 0.52) / 0.38, 0, 1);
            const easedFill = 1 - Math.pow(1 - fillP, 2.2);
            coinFill.style.transform = `scale(${easedFill.toFixed(3)})`;
            if (coinMark) {
              coinMark.style.color = easedFill > 0.52 ? '#0056fb' : '#ffffff';
            }
          }
        } else {
          recogTrack.style.transform = '';
          if (coinEl) coinEl.style.transform = '';
          if (coinFill) coinFill.style.transform = 'scale(0)';
          if (coinMark) coinMark.style.color = '#ffffff';
        }
      }
    };

    const onScroll = () => {
      if (!ticking) {
        ticking = true;
        requestAnimationFrame(update);
      }
    };

    update();
    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll, { passive: true });
  };

  /* ════════════════════════════════════════════════════════════════════════
     6. WORD REVEALS, COUNTERS, HERO SHOWREEL, SPOTLIGHT & CASE MODAL
     ════════════════════════════════════════════════════════════════════════ */
  const splitWordsInElement = (root) => {
    if (root.dataset.wordsSplit === '1') return;
    root.dataset.wordsSplit = '1';
    if (root.querySelector('.tw-word')) return;

    let idx = 0;
    const walk = (node) => {
      const children = Array.from(node.childNodes);
      children.forEach((child) => {
        if (child.nodeType === Node.TEXT_NODE) {
          const raw = child.nodeValue || '';
          if (!raw.trim()) return;
          const parts = raw.split(/(\s+)/);
          const frag = document.createDocumentFragment();
          parts.forEach((part) => {
            if (!part) return;
            if (/^\s+$/.test(part)) {
              frag.appendChild(document.createTextNode(' '));
            } else {
              const clip = document.createElement('span');
              clip.className = 'tw-word-clip';
              const w = document.createElement('span');
              w.className = 'tw-word';
              w.style.setProperty('--w', String(idx++));
              w.textContent = part;
              clip.appendChild(w);
              frag.appendChild(clip);
            }
          });
          node.replaceChild(frag, child);
        } else if (child.nodeType === Node.ELEMENT_NODE && child.tagName !== 'SVG' && child.tagName !== 'IMG') {
          walk(child);
        }
      });
    };
    walk(root);
  };

  const initRevealsAndCounters = () => {
    const wordTargets = document.querySelectorAll('[data-anim-words]');
    wordTargets.forEach(splitWordsInElement);
    const revealTargets = document.querySelectorAll('[data-reveal]');
    const counterTargets = document.querySelectorAll('[data-count]');

    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
      wordTargets.forEach((el) => el.classList.add('is-inview'));
      revealTargets.forEach((el) => el.classList.add('is-inview'));
      return;
    }

    const activateEl = (el) => {
      if (el.classList.contains('is-inview')) return;
      const delay = el.getAttribute('data-anim-delay') || el.getAttribute('data-reveal-delay');
      if (delay) {
        el.style.setProperty('--anim-base', `${delay}ms`);
        el.style.setProperty('--reveal-delay', `${delay}ms`);
      }
      el.classList.add('is-inview');
    };

    const revealObserver = new IntersectionObserver((entries, obs) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        activateEl(entry.target);
        obs.unobserve(entry.target);
      });
    }, { threshold: 0.02, rootMargin: '60px 0px -2% 0px' });

    wordTargets.forEach((el) => revealObserver.observe(el));
    revealTargets.forEach((el) => revealObserver.observe(el));

    const sweepReveals = () => {
      const limit = window.innerHeight * 1.04;
      wordTargets.forEach((el) => {
        if (!el.classList.contains('is-inview') && el.getBoundingClientRect().top <= limit) activateEl(el);
      });
      revealTargets.forEach((el) => {
        if (!el.classList.contains('is-inview') && el.getBoundingClientRect().top <= limit) activateEl(el);
      });
    };
    sweepReveals();
    window.addEventListener('scroll', sweepReveals, { passive: true });

    if (counterTargets.length) {
      const counterObserver = new IntersectionObserver((entries, obs) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return;
          const el = entry.target;
          obs.unobserve(el);
          const target = parseFloat(el.getAttribute('data-count') || '0');
          if (!target) return;
          const prefix = el.getAttribute('data-prefix') || '';
          const suffix = el.getAttribute('data-suffix') || '';
          const decimals = parseInt(el.getAttribute('data-decimals') || '0', 10);
          const dur = 1350;
          const t0 = performance.now();

          const step = (now) => {
            const p = clamp((now - t0) / dur, 0, 1);
            const eased = 1 - Math.pow(1 - p, 3);
            const val = (target * eased).toFixed(decimals);
            el.textContent = `${prefix}${val}${suffix}`;
            if (p < 1) requestAnimationFrame(step);
          };
          requestAnimationFrame(step);
        });
      }, { threshold: 0.35 });

      counterTargets.forEach((el) => counterObserver.observe(el));
    }
  };

  const initInteractiveWidgets = () => {
    document.querySelectorAll('[data-explorer]').forEach(root => {
      const stage = root.querySelector('.instrument');
      const rows = root.querySelectorAll('details');
      const desktop = matchMedia('(min-width: 961px)');
      desktop.addEventListener('change', () => {
        if (desktop.matches && !root.querySelector('details[open]')) rows[0].open = true;
      });
      rows.forEach(row => {
        let opening = false;
        const heading = row.querySelector('summary');
        heading.addEventListener('click', event => {
          opening = !row.open;
          if (row.open && stage.clientWidth) event.preventDefault();
        });
        row.addEventListener('toggle', () => {
          if (!row.open) return;
          rows.forEach(other => { if (other !== row) other.open = false; });
          const image = row.querySelector('img');
          const current = stage.querySelector('img');
          if (current.src !== image.src) current.replaceWith(image.cloneNode());
          if (opening && !stage.clientWidth && heading.getBoundingClientRect().top < 76) {
            heading.scrollIntoView({block: 'start', behavior: prefersReducedMotion ? 'instant' : 'smooth'});
          }
          opening = false;
        });
      });
    });

    const localTime = document.querySelector('[data-local-time]');
    if (localTime) {
      const clock = new Intl.DateTimeFormat('es-DO', {
        timeZone: 'America/Santo_Domingo', hour: '2-digit', minute: '2-digit', hourCycle: 'h23'
      });
      const updateClock = () => { localTime.textContent = clock.format(new Date()); };
      updateClock();
      setInterval(updateClock, 10000);
    }

    document.querySelectorAll('[data-hero-showreel]').forEach((studio) => {
      const tabs = Array.from(studio.querySelectorAll('[data-reel-tab]'));
      const select = (index) => {
        tabs.forEach((tab, i) => {
          const active = i === index;
          tab.setAttribute('aria-selected', String(active));
          tab.tabIndex = active ? 0 : -1;
          document.getElementById(tab.getAttribute('aria-controls')).hidden = !active;
        });
      };
      tabs.forEach((tab, i) => {
        tab.addEventListener('click', () => select(i));
        tab.addEventListener('keydown', (event) => {
          const next = {
            ArrowRight: (i + 1) % tabs.length,
            ArrowLeft: (i + tabs.length - 1) % tabs.length,
            Home: 0, End: tabs.length - 1
          }[event.key];
          if (next === undefined) return;
          event.preventDefault();
          select(next);
          tabs[next].focus();
        });
      });
    });

    // Keep only the selected answer open within its own FAQ group.
    const expandAnswer = (item, expanded) => {
      item.classList.toggle('is-open', expanded);
      item.querySelector('[data-faq-btn]').setAttribute('aria-expanded', String(expanded));
      item.querySelector('[data-faq-body]').inert = !expanded;
    };
    document.querySelectorAll('[data-faq]').forEach((item, i) => {
      const button = item.querySelector('[data-faq-btn]');
      const answer = item.querySelector('[data-faq-body]');
      if (!button || !answer) return;
      answer.id = 'faq-answer-' + i;
      button.setAttribute('aria-controls', answer.id);
      expandAnswer(item, item.classList.contains('is-open'));
      button.addEventListener('click', () => {
        const opening = !item.classList.contains('is-open');
        item.parentElement.querySelectorAll('[data-faq].is-open').forEach((other) => {
          if (other !== item) expandAnswer(other, false);
        });
        expandAnswer(item, opening);
      });
    });

    // Pointer-reactive specular spotlight ([data-spotlight]) + magnetic pull
    if (isPointerFine && !prefersReducedMotion) {
      document.querySelectorAll('[data-spotlight]').forEach((card) => {
        card.addEventListener('pointermove', (e) => {
          const r = card.getBoundingClientRect();
          card.style.setProperty('--mx', `${(e.clientX - r.left).toFixed(1)}px`);
          card.style.setProperty('--my', `${(e.clientY - r.top).toFixed(1)}px`);
        }, { passive: true });
      });

      document.querySelectorAll('[data-magnetic]').forEach((el) => {
        el.addEventListener('pointermove', (e) => {
          const r = el.getBoundingClientRect();
          const dx = (e.clientX - (r.left + r.width / 2)) * 0.16;
          const dy = (e.clientY - (r.top + r.height / 2)) * 0.22;
          el.style.transform = `translate3d(${dx.toFixed(1)}px, ${dy.toFixed(1)}px, 0)`;
        });
        el.addEventListener('pointerleave', () => {
          el.style.transform = '';
        });
      });

      document.querySelectorAll('[data-tilt-card]').forEach((card) => {
        card.addEventListener('pointermove', (e) => {
          const r = card.getBoundingClientRect();
          const nx = (e.clientX - r.left) / r.width - 0.5;
          const ny = (e.clientY - r.top) / r.height - 0.5;
          card.style.transform = `perspective(900px) rotateX(${(-ny * 5).toFixed(2)}deg) rotateY(${(nx * 6).toFixed(2)}deg) translateY(-3px)`;
        });
        card.addEventListener('pointerleave', () => { card.style.transform = ''; });
      });
    }
  };

  const initSectionMotion = () => {
    if (prefersReducedMotion || !('IntersectionObserver' in window)) return;
    document.querySelectorAll('.studio .my-4.grid').forEach(grid => {
      Array.from(grid.children).forEach((item, index) => item.style.setProperty('--beat', index));
    });
    const observer = new IntersectionObserver(entries => {
      for (const entry of entries) {
        if (!entry.isIntersecting) continue;
        entry.target.classList.add('in-frame');
        observer.unobserve(entry.target);
      }
    }, { threshold: .14 });
    document.querySelectorAll('.studio, .instrument, .reach-map, .footer-brand').forEach(el => observer.observe(el));
  };

  const boot = () => {
    initSectionMotion();


    initMorphingHeader();
    initScrollChoreography();
    initRevealsAndCounters();
    initInteractiveWidgets();
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }
})();

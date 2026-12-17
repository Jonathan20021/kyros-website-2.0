/* Portada · vitrina de productos KYROS.
 * Pestañas con activación automática, avance solo (pausable), barrido de
 * capturas, color de marca por producto e inclinación 3D con el puntero. */
(() => {
  'use strict';
  const root = document.querySelector('[data-kx]');
  if (!root) return;

  const tabs = Array.from(root.querySelectorAll('.kx__tab'));
  const panels = tabs.map(t => document.getElementById(t.getAttribute('aria-controls')));
  const tablist = root.querySelector('.kx__tabs');
  if (!tabs.length || panels.some(p => !p)) return;

  const reduce = matchMedia('(prefers-reduced-motion: reduce)');
  const fine = matchMedia('(hover: hover) and (pointer: fine)');
  let index = 0;
  let started = false;
  const holds = new Set();          // motivos de pausa: hover, foco, fuera de vista, pestaña oculta

  root.classList.add('kx--js');
  panels.forEach((p, i) => { if (i !== 0) p.inert = true; });

  const syncPause = () => {
    const paused = holds.size > 0 || reduce.matches || !started;
    root.classList.toggle('is-paused', paused);
  };
  const hold = (why, on) => { on ? holds.add(why) : holds.delete(why); syncPause(); };

  const paint = tab => {
    root.style.setProperty('--tone', tab.dataset.tone);
    root.style.setProperty('--accent', tab.dataset.accent);
    root.style.setProperty('--ink', tab.dataset.ink);
  };

  const keepTabVisible = tab => {
    const max = tablist.scrollWidth - tablist.clientWidth;
    if (max <= 0) return;
    const left = tab.offsetLeft - (tablist.clientWidth - tab.offsetWidth) / 2;
    tablist.scrollTo({ left: Math.max(0, Math.min(left, max)), behavior: reduce.matches ? 'auto' : 'smooth' });
  };

  const show = (next, { focus = false } = {}) => {
    next = (next + tabs.length) % tabs.length;
    const prevPanel = panels[index];
    if (next === index && panels[next].classList.contains('is-active')) return;

    tabs.forEach((t, i) => {
      const on = i === next;
      t.setAttribute('aria-selected', on ? 'true' : 'false');
      t.tabIndex = on ? 0 : -1;
      t.classList.toggle('is-active', on);
    });

    if (prevPanel !== panels[next]) {
      prevPanel.classList.remove('is-active');
      prevPanel.classList.add('is-leaving');
      prevPanel.inert = true;
      setTimeout(() => prevPanel.classList.remove('is-leaving'), reduce.matches ? 0 : 900);
    }
    const panel = panels[next];
    panel.inert = false;
    panel.classList.remove('is-leaving', 'is-first');
    // Reinicia las transiciones de entrada aunque se vuelva al mismo panel.
    void panel.offsetWidth;
    panel.classList.add('is-active');

    paint(tabs[next]);
    index = next;
    keepTabVisible(tabs[next]);
    if (focus) tabs[next].focus({ preventScroll: true });
  };

  // Avance solo: la barra de la pestaña activa es el reloj.
  tabs.forEach(t => {
    const bar = t.querySelector('.kx__bar i');
    bar.addEventListener('animationend', () => { if (t.classList.contains('is-active')) show(index + 1); });
  });

  // Ratón y teclado.
  tabs.forEach((t, i) => {
    t.addEventListener('click', e => {
      if (e.metaKey || e.ctrlKey || e.shiftKey || e.button === 1) return;   // abrir en otra pestaña sigue funcionando
      e.preventDefault();
      show(i);
    });
    t.addEventListener('keydown', e => {
      const keys = { ArrowRight: index + 1, ArrowLeft: index - 1, Home: 0, End: tabs.length - 1 };
      if (!(e.key in keys)) return;
      e.preventDefault();
      show(keys[e.key], { focus: true });
    });
  });

  // Se pausa mientras se lee (texto o pestañas), no por tener el ratón en la sección.
  root.querySelectorAll('.kx__tabs, .kx__text').forEach(el => {
    el.addEventListener('pointerenter', e => { if (e.pointerType === 'mouse') hold('hover', true); });
    el.addEventListener('pointerleave', () => hold('hover', false));
  });

  // Botón visible para parar o reanudar el avance (WCAG 2.2.2).
  const toggle = root.querySelector('[data-kx-toggle]');
  toggle?.addEventListener('click', () => {
    const stop = !holds.has('user');
    hold('user', stop);
    toggle.setAttribute('aria-pressed', stop ? 'true' : 'false');
    toggle.querySelector('[data-kx-toggle-label]').textContent = stop ? 'Reanudar' : 'Pausar';
  });
  root.addEventListener('focusin', e => { if (e.target.matches(':focus-visible')) hold('focus', true); });
  root.addEventListener('focusout', e => { if (!root.contains(e.relatedTarget)) hold('focus', false); });
  document.addEventListener('visibilitychange', () => hold('hidden', document.hidden));
  reduce.addEventListener?.('change', syncPause);

  // Entra al llegar a la sección; fuera de la vista, el reloj se para.
  const io = new IntersectionObserver(entries => {
    entries.forEach(en => {
      if (en.isIntersecting && !started) {
        started = true;
        show(0);
        // Precarga del resto de capturas para que cada cambio entre ya pintado.
        root.querySelectorAll('img[loading="lazy"]').forEach(img => { img.loading = 'eager'; });
      }
      hold('offscreen', !en.isIntersecting);
    });
  }, { threshold: 0.25 });
  io.observe(root);

  // Inclinación 3D del escenario y brillo que sigue al puntero.
  let raf = 0, tx = 0, ty = 0, cx = 0, cy = 0;
  const tick = () => {
    cx += (tx - cx) * 0.08; cy += (ty - cy) * 0.08;
    root.style.setProperty('--kx-rx', (cy * -5).toFixed(2) + 'deg');
    root.style.setProperty('--kx-ry', (cx * 7).toFixed(2) + 'deg');
    root.style.setProperty('--kx-mx', (50 + cx * 18).toFixed(1) + '%');
    root.style.setProperty('--kx-my', (45 + cy * 14).toFixed(1) + '%');
    raf = (Math.abs(tx - cx) > 0.001 || Math.abs(ty - cy) > 0.001) ? requestAnimationFrame(tick) : 0;
  };
  root.addEventListener('pointermove', e => {
    if (!fine.matches || reduce.matches) return;
    const r = root.getBoundingClientRect();
    tx = ((e.clientX - r.left) / r.width - 0.5) * 2;
    ty = ((e.clientY - r.top) / r.height - 0.5) * 2;
    if (!raf) raf = requestAnimationFrame(tick);
  });
  root.addEventListener('pointerleave', () => { tx = 0; ty = 0; if (!raf) raf = requestAnimationFrame(tick); });

  syncPause();
})();

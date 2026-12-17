/* The Caribbean plate and its flight paths share a single camera. */
(() => {
  'use strict';
  const hero = document.querySelector('.orbit');
  if (!hero) return;
  const scene = hero.querySelector('.orbit-scene');
  const earth = hero.querySelector('.orbit-earth');
  const canvas = hero.querySelector('.orbit-flight');
  const toggle = hero.querySelector('.orbit-toggle');
  const ctx = canvas.getContext('2d');
  if (!ctx) return;

  const motion = matchMedia('(prefers-reduced-motion: reduce)');
  const tau = 2 * Math.PI;
  const limit = n => Math.max(0, Math.min(n, 1));
  const stars = Array.from({length: 235}, () => ({
    x: Math.random(), y: Math.random() * .73,
    depth: Math.random() ** 3, phase: Math.random() * tau
  }));

  // Anchor in source pixels, including the crop on portrait screens.
  const hub = [1059, 582];
  const routes = [
    [124, 673, 405], [518, 440, 134], [743, 537, 83],
    [1219, 594, 62], [1511, 637, 150], [1960, 693, 430]
  ];
  let width, height, scale, startX, startY, sunY;
  let frame = 0, last = 0, time = 0, visible = false, paused = false;
  let x = 0, y = 0, targetX = 0, targetY = 0;

  // Reuse one small light texture for stars, meteors, flares and signals.
  const light = document.createElement('canvas');
  light.width = light.height = 128;
  const brush = light.getContext('2d');
  const halo = brush.createRadialGradient(64, 64, 0, 64, 64, 64);
  halo.addColorStop(0, '#ffffff');
  halo.addColorStop(.09, '#b8f4ff');
  halo.addColorStop(.26, '#49b5ff99');
  halo.addColorStop(.55, '#1570ff38');
  halo.addColorStop(1, '#005aff00');
  brush.fillStyle = halo;
  brush.fillRect(0, 0, 128, 128);
  function glow(px, py, rx, ry = rx) {
    ctx.drawImage(light, px - rx, py - ry, rx * 2, ry * 2);
  }

  function sky(t) {
    for (const star of stars) {
      const px = (star.x * width + t * (1 + star.depth * 3)) % width;
      const py = star.y * height;
      const edge = Math.abs(px / width - .5);
      const size = .55 + star.depth * 2.15;
      ctx.globalAlpha = (.6 + .35 * Math.sin(t * 1.7 + star.phase)) * (edge < .25 ? .34 : .9);
      glow(px + x * star.depth * 15, py + y * star.depth * 10, size);
      if (star.depth > .87) glow(px + x * star.depth * 15, py + y * star.depth * 10, 7, 1);
    }
    // Alternating streaks stay in the margins of the headline.
    for (const side of [-1, 1]) {
      const cycle = t / 5.8 + (side === 1 ? .03 : .55);
      const phase = (cycle % 1) * 3.3;
      if (phase > 1) continue;
      const dx = Math.min(width * .22, 345);
      const px = width * (.5 + .47 * side) - side * dx * phase;
      const py = height * (.11 + .12 * (Math.floor(cycle) % 2)) + dx * .77 * phase;
      const tail = dx * .52;
      const beam = ctx.createLinearGradient(px, py, px + side * tail, py - tail * .77);
      beam.addColorStop(0, '#edffff');
      beam.addColorStop(.2, '#73caffbd');
      beam.addColorStop(1, '#398fff00');
      ctx.globalAlpha = Math.sin(Math.PI * phase) * .95;
      ctx.strokeStyle = beam;
      ctx.lineWidth = 1.25;
      ctx.beginPath();
      ctx.moveTo(px, py);
      ctx.lineTo(px + side * tail, py - tail * .77);
      ctx.stroke();
      glow(px, py, 12);
    }
  }

  // Satellites cross the horizon at different inclinations. Fade the
  // orbital plane through the centre so that the type stays undisturbed.
  function satellites(t) {
    if (width < 740) return;
    for (const side of [-1, 1]) {
      ctx.save();
      ctx.translate(width / 2, sunY + height * .29);
      ctx.scale(side, 1);
      const rx = width * .75;
      const ry = height * .58;
      const angle = -.23 * Math.min(1, width / height / 1.6);
      ctx.rotate(angle);
      const line = ctx.createLinearGradient(0, 0, width * .69, 0);
      line.addColorStop(0, '#539bff00');
      line.addColorStop(.54, '#539bff00');
      line.addColorStop(.72, '#579cff70');
      line.addColorStop(1, '#5eb6ff15');
      ctx.strokeStyle = line;
      ctx.lineWidth = .9;
      ctx.beginPath();
      ctx.ellipse(0, 0, rx, ry, 0, -Math.PI / 2, 0);
      ctx.stroke();
      const phase = (t / 10 + (side > 0 ? .51 : .15)) % 1;
      const a = -.92 + phase * .87;
      const sx = rx * Math.cos(a), sy = ry * Math.sin(a);
      ctx.globalAlpha = Math.sin(phase * Math.PI) * limit((sx / width - .42) * 20);
      glow(sx, sy, 17);
      glow(sx, sy, 29, 2.8);
      ctx.restore();
    }
  }

  function signals(t) {
    ctx.save();
    ctx.translate(startX, startY);
    ctx.scale(scale, scale);
    const [hx, hy] = hub;
    const fade = limit((t - .29) / .86);
    routes.forEach(([ex, ey, lift], i) => {
      const mx = (hx + ex) / 2, my = (hy + ey) / 2 - lift;
      const phase = (t / (2.7 + (i % 3) * .52) + i * .347) % 1;
      const p = i % 2 ? phase : 1 - phase;
      const px = hx + (ex - hx) * p;
      const py = hy + (ey - hy) * p - 2 * lift * p * (1 - p);
      ctx.beginPath();
      ctx.moveTo(hx, hy);
      ctx.quadraticCurveTo(mx, my, ex, ey);
      ctx.lineWidth = .95 / scale;
      ctx.strokeStyle = '#6dc8ff';
      ctx.globalAlpha = .6 * fade;
      ctx.stroke();
      // A tapered train follows the exact same quadratic curve.
      const trail = ctx.createLinearGradient(px + (i % 2 ? 1 : -1) * (ex - hx) * .0024, py, px - (ex - hx) * .24 * (i % 2 ? 1 : -1), py);
      trail.addColorStop(0, '#ecffff00');
      trail.addColorStop(.01, '#ecffff');
      trail.addColorStop(.06, '#81e3ff');
      trail.addColorStop(1, '#378eff00');
      ctx.globalAlpha = fade * limit((1 - phase) * 6);
      ctx.strokeStyle = trail;
      ctx.lineWidth = 1.6 / scale;
      ctx.stroke();
      glow(px, py, 18);
      ctx.globalAlpha = fade;
      glow(ex, ey, 14);
    });
    const pulse = (t / 2.5) % 1;
    ctx.globalAlpha = fade * (1 - pulse);
    ctx.lineWidth = 1.6 / scale;
    ctx.strokeStyle = '#a1e8ff';
    ctx.beginPath();
    ctx.ellipse(hx, hy, 48 * pulse, 19 * pulse, 0, 0, tau);
    ctx.stroke();
    ctx.globalAlpha = fade;
    glow(hx, hy, 30);
    glow(hx, hy, 54, 5);
    ctx.restore();
  }

  function paint() {
    const t = time;
    const intro = Math.pow(1 - limit(t / 2), 4);
    const scroll = limit(window.scrollY / height);
    const zoom = 1.025 + scroll * .19 + .011 * Math.sin(t * .48) - .009 * intro;
    scene.style.transform = `translate3d(${x * 6}px,${intro * height * .15 + y * 4 + scroll * height * .13}px,0) scale(${zoom})`;
    ctx.clearRect(0, 0, width, height);
    ctx.globalCompositeOperation = 'lighter';
    sky(t);
    ctx.globalAlpha = limit(t / 1.3);
    satellites(t);
    const flare = .66 + .24 * Math.sin(t * 1.85) + .7 * Math.exp(-((t - .95) ** 2) * 9);
    ctx.globalAlpha = Math.min(1, flare);
    glow(width * .5, sunY, width * .32, 4.5);
    glow(width * .5, sunY, 155 * flare, 64 * flare);
    signals(t);
  }

  function tick(now) {
    const elapsed = last ? now - last : 0;
    if (!last || elapsed >= 1000 / 60 - 1) {
      time += Math.min(elapsed, 80) / 1000;
      last = now;
      x += (targetX - x) * .065;
      y += (targetY - y) * .065;
      paint();
    }
    frame = requestAnimationFrame(tick);
  }

  function resize() {
    width = hero.clientWidth;
    height = hero.clientHeight;
    const ratio = Math.min(devicePixelRatio, width < 800 ? 2 : 1.5);
    canvas.width = Math.round(width * ratio);
    canvas.height = Math.round(height * ratio);
    ctx.setTransform(ratio, 0, 0, ratio, 0, 0);
    scale = Math.max(width / 2022, earth.clientHeight / 778);
    startX = (width - 2022 * scale) / 2;
    startY = height - (earth.clientHeight + 778 * scale) / 2;
    sunY = startY + 376 * scale;
    if (paused && !motion.matches) paint();
  }

  function sync() {
    cancelAnimationFrame(frame);
    last = 0;
    toggle.hidden = motion.matches;
    hero.classList.toggle('orbit-paused', paused);
    if (motion.matches) {
      scene.style.transform = '';
      ctx.clearRect(0, 0, width, height);
    } else if (visible && !document.hidden && !paused) {
      frame = requestAnimationFrame(tick);
    }
  }

  toggle.addEventListener('click', () => {
    paused = !paused;
    toggle.setAttribute('aria-label', paused ? 'Reproducir animación de portada' : 'Pausar animación de portada');
    sync();
  });
  hero.addEventListener('pointermove', event => {
    if (event.pointerType !== 'mouse') return;
    targetX = event.clientX / width * 2 - 1;
    targetY = (event.clientY + window.scrollY) / height * 2 - 1;
  });
  hero.addEventListener('pointerleave', () => { targetX = targetY = 0; });
  document.addEventListener('visibilitychange', sync);
  motion.addEventListener('change', sync);
  resize();
  new ResizeObserver(resize).observe(hero);
  new IntersectionObserver(([entry]) => {
    visible = entry.isIntersecting;
    sync();
  }).observe(hero);
})();

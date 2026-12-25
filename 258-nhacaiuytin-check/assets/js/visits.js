(() => {
  const box = document.querySelector('[data-visits]');
  if (!box || !window.fetch) {
    return;
  }
  const seen = document.querySelector('[data-seen]');
  const beat = 45000;
  const say = (n) => Number(n).toLocaleString('en-US');
  let last = 0;
  let timer = 0;
  let pen = null;
  const rgb = (color) => {
    pen = pen || document.createElement('canvas').getContext('2d', { willReadFrequently: true });
    pen.clearRect(0, 0, 1, 1);
    pen.fillStyle = '#000';
    pen.fillStyle = color;
    pen.fillRect(0, 0, 1, 1);
    return pen.getImageData(0, 0, 1, 1).data;
  };
  const lum = (d) => {
    const [r, g, b] = [d[0], d[1], d[2]].map((v) => {
      const x = v / 255;
      return x <= 0.03928 ? x / 12.92 : ((x + 0.055) / 1.055) ** 2.4;
    });
    return 0.2126 * r + 0.7152 * g + 0.0722 * b;
  };
  const solid = (color) => color !== 'rgba(0, 0, 0, 0)' && rgb(color)[3] > 128;
  const cover = (el, part) => {
    const style = window.getComputedStyle(el, part);
    return style.content !== 'none'
      && solid(style.backgroundColor)
      && parseFloat(style.width) >= el.offsetWidth * 0.9
      && parseFloat(style.height) >= el.offsetHeight * 0.5;
  };
  const backdrop = () => {
    for (let el = box; el; el = el.parentElement) {
      for (const part of ['::after', '::before']) {
        if (el !== box && cover(el, part)) {
          return [rgb(window.getComputedStyle(el, part).backgroundColor)];
        }
      }
      const style = window.getComputedStyle(el);
      if (solid(style.backgroundColor)) {
        return [rgb(style.backgroundColor)];
      }
      if (style.backgroundImage !== 'none') {
        const stops = style.backgroundImage.match(/rgba?\([^)]*\)/g);
        return stops && !style.backgroundImage.includes('url(') ? stops.map(rgb) : null;
      }
    }
    return [[255, 255, 255, 255]];
  };
  const tone = () => {
    delete box.dataset.tone;
    const back = backdrop();
    if (!back) {
      return;
    }
    const light = back.map((d) => lum(d) > 0.18);
    if (light.some((v) => v !== light[0])) {
      return;
    }
    const fore = rgb(window.getComputedStyle(box).color);
    const fade = parseFloat(window.getComputedStyle(box).opacity) || 1;
    const ratio = (alpha) => Math.min(...back.map((base) => {
      const a = lum(fore.slice(0, 3).map((v, i) => v * alpha + base[i] * (1 - alpha)));
      const b = lum(base);
      return (Math.max(a, b) + 0.05) / (Math.min(a, b) + 0.05);
    }));
    if (ratio(fade) >= 4) {
      return;
    }
    box.dataset.tone = ratio(0.85) >= 4 ? 'solid' : (light[0] ? 'dark' : 'light');
  };
  let wait = 0;
  new MutationObserver(() => {
    window.clearTimeout(wait);
    wait = window.setTimeout(() => box.hidden || tone(), 400);
  }).observe(document.documentElement, { attributes: true, attributeFilter: ['data-theme'] });
  const show = (data) => {
    if (!data || typeof data.total !== 'number') {
      return;
    }
    box.querySelector('[data-online]').textContent = say(data.online);
    box.querySelector('[data-total]').textContent = say(data.total);
    if (box.hidden) {
      box.hidden = false;
      tone();
    }
    if (seen && typeof data.views === 'number') {
      seen.querySelector('[data-seen-count]').textContent = say(data.views);
      seen.dataset.seen = 'on';
    }
  };
  const fresh = () => Array.from(window.crypto.getRandomValues(new Uint8Array(8)), (n) => n.toString(16).padStart(2, '0')).join('');
  let self = '';
  const who = () => {
    try {
      const [id, at] = (window.localStorage.getItem('1gom_visit') || '').split('.');
      self = /^[a-f0-9]{16}$/.test(id) && Date.now() - Number(at) < 1800000 ? id : fresh();
      window.localStorage.setItem('1gom_visit', `${self}.${Date.now()}`);
    } catch (e) {
      self = self || fresh();
    }
    return self;
  };
  const send = (kind) => {
    last = Date.now();
    const body = new URLSearchParams({ k: kind, s: who() });
    if (kind === 'hit' && box.dataset.post) {
      body.set('p', box.dataset.post);
    }
    fetch(box.dataset.visits, { method: 'POST', body, credentials: 'omit', cache: 'no-store', keepalive: true })
      .then((r) => (r.ok ? r.json() : null))
      .then(show)
      .catch(() => {});
  };
  const run = () => {
    window.clearInterval(timer);
    timer = window.setInterval(() => send('ping'), beat);
  };
  document.addEventListener('visibilitychange', () => {
    if (document.hidden) {
      window.clearInterval(timer);
      return;
    }
    if (Date.now() - last >= beat) {
      send('ping');
    }
    run();
  });
  const start = () => {
    send('quiet' in box.dataset ? 'ping' : 'hit');
    if (!document.hidden) {
      run();
    }
  };
  if ('requestIdleCallback' in window) {
    window.requestIdleCallback(start, { timeout: 3000 });
  } else {
    window.setTimeout(start, 1);
  }
})();

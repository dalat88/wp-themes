const $$ = (selector, root = document) => Array.from(root.querySelectorAll(selector));

document.addEventListener('click', (event) => {
  const opener = event.target.closest('[data-menu]');
  if (opener) {
    const panel = document.getElementById(opener.dataset.menu);
    const open = opener.getAttribute('aria-expanded') !== 'true';
    opener.setAttribute('aria-expanded', String(open));
    panel.classList.toggle('s156-is-open', open);
    document.body.classList.toggle('s156-is-locked', open && getComputedStyle(panel).position === 'fixed');
    return;
  }
  const kids = event.target.closest('[data-kids]');
  $$('[data-kids][aria-expanded="true"]').forEach((button) => {
    if (button !== kids) {
      button.setAttribute('aria-expanded', 'false');
      button.parentElement.classList.remove('s156-is-open');
    }
  });
  if (kids) {
    const open = kids.getAttribute('aria-expanded') !== 'true';
    kids.setAttribute('aria-expanded', String(open));
    kids.parentElement.classList.toggle('s156-is-open', open);
  }
});

document.addEventListener('keydown', (event) => {
  if (event.key !== 'Escape') {
    return;
  }
  $$('[data-menu][aria-expanded="true"], [data-kids][aria-expanded="true"]').forEach((button) => {
    button.click();
    button.focus();
  });
});

const lost = (image) => {
  const box = image.closest('.s156-crestmark');
  if (box) {
    box.classList.add('s156-is-mono');
    image.remove();
  } else if (image.getAttribute('alt') === '') {
    image.classList.add('s156-is-gone');
  }
};
$$('img').filter((image) => image.complete && image.src && !image.naturalWidth).forEach(lost);
document.addEventListener('error', (event) => {
  if (event.target.tagName === 'IMG') {
    lost(event.target);
  }
}, true);

const centre = (root) => $$('[data-scroll]', root).forEach((nav) => {
  const here = nav.querySelector('[aria-current]');
  if (here) {
    const box = nav.getBoundingClientRect();
    const mark = here.getBoundingClientRect();
    nav.scrollLeft += mark.left - box.left - (box.width - mark.width) / 2;
  }
});
centre(document);

const zones = $$('[data-live]');
let wait = 30000;

const refresh = async () => {
  if (document.hidden || document.activeElement?.matches('[data-live] input')) {
    return;
  }
  try {
    const answer = await fetch(window.location.href, { headers: { Accept: 'text/html' }, credentials: 'same-origin' });
    if (!answer.ok) {
      throw new Error(String(answer.status));
    }
    const page = new DOMParser().parseFromString(await answer.text(), 'text/html');
    if (zones.some((zone) => (page.getElementById(zone.id)?.dataset.day ?? zone.dataset.day) !== zone.dataset.day)) {
      if ($$('input').every((field) => field.value === field.defaultValue)) {
        window.location.reload();
      }
      return;
    }
    zones.forEach((zone) => {
      const next = page.getElementById(zone.id);
      if (!next || next.innerHTML === zone.innerHTML) {
        return;
      }
      zone.innerHTML = next.innerHTML;
      centre(zone);
      zone.dispatchEvent(new Event('s156:fresh', { bubbles: true }));
    });
    wait = 30000;
  } catch {
    wait = Math.min(wait * 2, 240000);
  }
};

const turn = () => window.setTimeout(async () => {
  await refresh();
  turn();
}, wait);

if (zones.length) {
  turn();
  document.addEventListener('visibilitychange', refresh);
}

const tick = () => $$('[data-until]').forEach((box) => {
  const left = Math.max(0, Number(box.dataset.until) - Math.floor(Date.now() / 1000));
  const parts = [Math.floor(left / 3600), Math.floor((left % 3600) / 60), left % 60];
  $$('[data-unit]', box).forEach((cell, i) => {
    cell.textContent = String(parts[i]).padStart(2, '0');
  });
});
if (document.querySelector('[data-until]')) {
  tick();
  window.setInterval(tick, 1000);
}

const wins = $$('[data-win]');
const wide = window.matchMedia('(min-width: 1101px)');
let layer = 10;
const raise = (win) => {
  layer += 1;
  win.style.zIndex = String(layer);
  wins.forEach((other) => other.classList.toggle('s156-is-front', other === win));
};

wins.forEach((win) => {
  const bar = win.querySelector('[data-grip]');
  const fold = win.querySelector('[data-fold]');
  const grow = win.querySelector('[data-grow]');
  let x = 0;
  let y = 0;
  let from = null;
  win.classList.add('s156-is-ready');
  win.addEventListener('pointerdown', () => wide.matches && raise(win));
  bar.addEventListener('pointerdown', (event) => {
    if (!wide.matches || event.button !== 0 || event.target.closest('a, button') || win.classList.contains('s156-is-wide')) {
      return;
    }
    from = { x: event.clientX - x, y: event.clientY - y };
    bar.setPointerCapture(event.pointerId);
  });
  bar.addEventListener('pointermove', (event) => {
    if (!from) {
      return;
    }
    const box = win.getBoundingClientRect();
    const left = box.left - x;
    x = Math.max(60 - left - box.width, Math.min(document.documentElement.clientWidth - left - 60, event.clientX - from.x));
    y = Math.max(-win.offsetTop, event.clientY - from.y);
    win.style.translate = `${x}px ${y}px`;
  });
  const drop = () => {
    from = null;
  };
  bar.addEventListener('pointerup', drop);
  bar.addEventListener('pointercancel', drop);
  fold.addEventListener('click', () => {
    const shut = win.classList.toggle('s156-is-shut');
    fold.setAttribute('aria-expanded', String(!shut));
  });
  grow.addEventListener('click', () => {
    const wideNow = win.classList.toggle('s156-is-wide');
    grow.setAttribute('aria-pressed', String(wideNow));
    x = 0;
    y = 0;
    win.style.translate = '';
    win.style.width = '';
    win.style.height = '';
    document.body.classList.toggle('s156-is-locked', wideNow);
  });
});

document.addEventListener('keydown', (event) => {
  if (event.key === 'Escape') {
    document.querySelector('.s156-is-wide [data-grow]')?.click();
  }
});

const clock = document.querySelector('[data-clock]');
const tell = () => {
  clock.textContent = new Intl.DateTimeFormat('vi-VN', { hour: '2-digit', minute: '2-digit', hour12: false, timeZone: 'Asia/Ho_Chi_Minh' }).format(new Date());
};
tell();
window.setInterval(tell, 10000);

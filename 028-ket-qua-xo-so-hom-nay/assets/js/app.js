const $$ = (selector, root = document) => Array.from(root.querySelectorAll(selector));

document.addEventListener('click', (event) => {
  const opener = event.target.closest('[data-menu]');
  if (opener) {
    const panel = document.getElementById(opener.dataset.menu);
    const open = opener.getAttribute('aria-expanded') !== 'true';
    opener.setAttribute('aria-expanded', String(open));
    panel.classList.toggle('s152-is-open', open);
    document.body.classList.toggle('s152-is-locked', open && getComputedStyle(panel).position === 'fixed');
    return;
  }
  const kids = event.target.closest('[data-kids]');
  $$('[data-kids][aria-expanded="true"]').forEach((button) => {
    if (button !== kids) {
      button.setAttribute('aria-expanded', 'false');
      button.parentElement.classList.remove('s152-is-open');
    }
  });
  if (kids) {
    const open = kids.getAttribute('aria-expanded') !== 'true';
    kids.setAttribute('aria-expanded', String(open));
    kids.parentElement.classList.toggle('s152-is-open', open);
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
  const box = image.closest('.s152-emblem');
  if (box) {
    box.classList.add('s152-is-mono');
    image.remove();
  } else if (image.getAttribute('alt') === '') {
    image.classList.add('s152-is-gone');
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
      zone.dispatchEvent(new Event('s152:fresh', { bubbles: true }));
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

const clock = document.querySelector('[data-clock]');
const train = document.querySelector('[data-track]');
const vnNow = () => {
  const now = new Date(Date.now() + 7 * 3600000);
  return now.getUTCHours() * 60 + now.getUTCMinutes();
};
const run = () => {
  const now = vnNow();
  if (clock) {
    clock.textContent = `${String(Math.floor(now / 60)).padStart(2, '0')}:${String(now % 60).padStart(2, '0')}`;
  }
  if (train) {
    const from = Number(train.dataset.from);
    const to = Number(train.dataset.to);
    train.style.setProperty('--at', `${Math.max(0, Math.min(1, (now - from) / (to - from))) * 100}%`);
    train.classList.add('s152-is-running');
  }
};
run();
window.setInterval(run, 15000);

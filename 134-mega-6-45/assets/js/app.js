const $$ = (selector, root = document) => Array.from(root.querySelectorAll(selector));

document.addEventListener('click', (event) => {
  const opener = event.target.closest('[data-menu]');
  if (opener) {
    const panel = document.getElementById(opener.dataset.menu);
    const open = opener.getAttribute('aria-expanded') !== 'true';
    opener.setAttribute('aria-expanded', String(open));
    panel.classList.toggle('s162-is-open', open);
    document.body.classList.toggle('s162-is-locked', open && getComputedStyle(panel).position === 'fixed');
    return;
  }
  const kids = event.target.closest('[data-kids]');
  $$('[data-kids][aria-expanded="true"]').forEach((button) => {
    if (button !== kids) {
      button.setAttribute('aria-expanded', 'false');
      button.parentElement.classList.remove('s162-is-open');
    }
  });
  if (kids) {
    const open = kids.getAttribute('aria-expanded') !== 'true';
    kids.setAttribute('aria-expanded', String(open));
    kids.parentElement.classList.toggle('s162-is-open', open);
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
  const box = image.closest('.s162-emblem');
  if (box) {
    box.classList.add('s162-is-mono');
    image.remove();
  } else if (image.getAttribute('alt') === '') {
    image.classList.add('s162-is-gone');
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
      zone.dispatchEvent(new Event('s162:fresh', { bubbles: true }));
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

$$('[data-cage]').forEach((show) => {
  const rows = JSON.parse(show.dataset.cage);
  const balls = [...show.querySelectorAll('[data-ball]')];
  const drop = show.querySelector('.s162-drop');
  const ky = show.querySelector('[data-cage-ky]');
  let at = 0;
  show.addEventListener('click', (event) => {
    const button = event.target.closest('[data-cage-step]');
    if (!button) {
      return;
    }
    at = Math.min(rows.length - 1, Math.max(0, at + Number(button.dataset.cageStep)));
    const [number, day, numbers, money, url] = rows[at];
    ky.textContent = `#${number}`;
    ky.href = url;
    show.querySelector('[data-cage-day]').textContent = day;
    show.querySelector('[data-cage-money]').textContent = money;
    balls.forEach((ball) => ball.classList.toggle('s162-is-out', numbers.includes(ball.dataset.ball)));
    drop.replaceChildren(...numbers.map((n) => Object.assign(document.createElement('li'), { textContent: n })));
    show.querySelector('[data-cage-step="1"]').disabled = at === rows.length - 1;
    show.querySelector('[data-cage-step="-1"]').disabled = at === 0;
  });
});

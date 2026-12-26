const $$ = (selector, root = document) => Array.from(root.querySelectorAll(selector));

document.addEventListener('click', (event) => {
  const opener = event.target.closest('[data-menu]');
  if (opener) {
    const panel = document.getElementById(opener.dataset.menu);
    const open = opener.getAttribute('aria-expanded') !== 'true';
    opener.setAttribute('aria-expanded', String(open));
    panel.classList.toggle('s159-is-open', open);
    document.body.classList.toggle('s159-is-locked', open && getComputedStyle(panel).position === 'fixed');
    return;
  }
  const kids = event.target.closest('[data-kids]');
  $$('[data-kids][aria-expanded="true"]').forEach((button) => {
    if (button !== kids) {
      button.setAttribute('aria-expanded', 'false');
      button.parentElement.classList.remove('s159-is-open');
    }
  });
  if (kids) {
    const open = kids.getAttribute('aria-expanded') !== 'true';
    kids.setAttribute('aria-expanded', String(open));
    kids.parentElement.classList.toggle('s159-is-open', open);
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
  const box = image.closest('.s159-emblem');
  if (box) {
    box.classList.add('s159-is-mono');
    image.remove();
  } else if (image.getAttribute('alt') === '') {
    image.classList.add('s159-is-gone');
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
      zone.dispatchEvent(new Event('s159:fresh', { bubbles: true }));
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

{
  const field = document.querySelector('[data-field]');
  if (field) {
    const move = (event) => {
      const box = field.getBoundingClientRect();
      field.style.setProperty('--x', Math.min(1, Math.max(0, (event.clientX - box.left) / box.width)).toFixed(3));
      field.style.setProperty('--y', Math.min(1, Math.max(0, (event.clientY - box.top) / box.height)).toFixed(3));
    };
    field.addEventListener('pointermove', move);
    field.addEventListener('pointerdown', move);
  }

  const own = document.querySelector('[data-own]');
  if (own) {
    const rows = own.dataset.draws.trim().split(/\s+/).map((line) => line.split(':')[1].match(/\d\d/g));
    const input = own.querySelector('[data-own-input]');
    const strip = own.querySelector('[data-own-strip]');
    const test = () => {
      const pick = input.value.replace(/\D/g, '');
      if (pick.length !== 2) {
        return;
      }
      const marks = rows.map((tails) => tails.includes(pick));
      strip.replaceChildren(...marks.map((hit) => {
        const bar = document.createElement('i');
        bar.classList.toggle('s159-is-hit', hit);
        return bar;
      }));
      own.querySelector('[data-own-say]').textContent = `Số ${pick} có mặt ở ${marks.filter(Boolean).length} trong ${rows.length} kỳ miền Bắc gần nhất. Trung bình một số bất kỳ có mặt khoảng ${Math.round(rows.length * (1 - 0.99 ** 27))} kỳ.`;
    };
    input.addEventListener('input', test);
    test();
  }

  const trays = document.querySelector('[data-trays]');
  if (trays) {
    const buttons = $$('[data-tray]', trays);
    const open = (id) => buttons.forEach((button) => {
      button.setAttribute('aria-pressed', String(button.dataset.tray === id));
      document.getElementById(button.dataset.tray).hidden = button.dataset.tray !== id;
    });
    trays.classList.add('s159-is-split');
    buttons.forEach((button) => button.addEventListener('click', () => open(button.dataset.tray)));
    open(buttons[0].dataset.tray);
  }
}

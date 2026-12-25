const $$ = (selector, root = document) => Array.from(root.querySelectorAll(selector));

document.addEventListener('click', (event) => {
  const opener = event.target.closest('[data-menu]');
  if (opener) {
    const panel = document.getElementById(opener.dataset.menu);
    const open = opener.getAttribute('aria-expanded') !== 'true';
    opener.setAttribute('aria-expanded', String(open));
    panel.classList.toggle('s166-is-open', open);
    document.body.classList.toggle('s166-is-locked', open && getComputedStyle(panel).position === 'fixed');
    return;
  }
  const kids = event.target.closest('[data-kids]');
  $$('[data-kids][aria-expanded="true"]').forEach((button) => {
    if (button !== kids) {
      button.setAttribute('aria-expanded', 'false');
      button.parentElement.classList.remove('s166-is-open');
    }
  });
  if (kids) {
    const open = kids.getAttribute('aria-expanded') !== 'true';
    kids.setAttribute('aria-expanded', String(open));
    kids.parentElement.classList.toggle('s166-is-open', open);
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
  const box = image.closest('.s166-trademark');
  if (box) {
    box.classList.add('s166-is-mono');
    image.remove();
  } else if (image.getAttribute('alt') === '') {
    image.classList.add('s166-is-gone');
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
      zone.dispatchEvent(new Event('s166:fresh', { bubbles: true }));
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

const clockText = (seconds) => {
  const pad = (n) => String(n).padStart(2, '0');
  const hours = Math.floor(seconds / 3600);
  const rest = `${pad(Math.floor((seconds % 3600) / 60))}:${pad(seconds % 60)}`;
  return hours ? `${hours}:${rest}` : rest;
};

const clockHour = new Intl.DateTimeFormat('vi-VN', { hour: '2-digit', minute: '2-digit', hour12: false, timeZone: 'Asia/Ho_Chi_Minh' });

const clockNext = (box, now) => {
  const step = Number(box.dataset.step);
  let next = Number(box.dataset.next);
  let open = Number(box.dataset.open);
  let last = Number(box.dataset.last);
  while (next <= now) {
    if (next < open) {
      next = open;
    } else if (next + step <= last) {
      next += step;
    } else {
      open += 86400;
      last += 86400;
      next = open;
    }
  }
  return next;
};

const runClocks = () => {
  const now = Math.floor(Date.now() / 1000);
  $$('[data-clock]').forEach((box) => {
    const step = Number(box.dataset.step);
    const next = clockNext(box, now);
    const left = next - now;
    const gone = left <= step ? (step - left) / step : 0;
    const parts = $$('[data-part]', box);
    box.querySelector('[data-left]').textContent = clockText(left);
    parts.forEach((part, i) => part.style.setProperty('--fill', String(Math.min(1, Math.max(0, gone * parts.length - i)))));
    box.querySelector('[data-whole]')?.style.setProperty('--fill', String(gone));
    if (box.querySelector('[data-at]')) {
      box.querySelector('[data-at]').textContent = clockHour.format(next * 1000);
      box.querySelector('[data-word]').textContent = left <= step ? 'Kỳ kế tiếp sau' : 'Nghỉ, quay lại sau';
    }
  });
};
runClocks();
window.setInterval(runClocks, 1000);

let shownDraw = '';

const showDraw = (button) => {
  const zone = button.closest('.s166-nowon-zone');
  const lit = button.dataset.show.split(' ');
  $$('[data-lamp]', zone).forEach((lamp) => lamp.classList.toggle('s166-is-lit', lit.includes(lamp.dataset.lamp)));
  $$('[data-show]', zone).forEach((other) => other.setAttribute('aria-pressed', String(other === button)));
  zone.querySelector('[data-ky]').textContent = button.dataset.name;
  zone.querySelector('[data-say]').textContent = button.dataset.show;
  const go = zone.querySelector('[data-go]');
  if (go) {
    go.href = button.dataset.link;
  }
  const count = { even: lit.filter((n) => Number(n) % 2 === 0).length, low: lit.filter((n) => Number(n) <= 40).length };
  $$('[data-split]', zone).forEach((split) => {
    const value = count[split.dataset.split];
    split.querySelector('[data-a]').textContent = value;
    split.querySelector('[data-b]').textContent = lit.length - value;
    split.querySelector('meter').value = value;
  });
};

const field = document.querySelector('.s166-ticket input[name="so"]');
if (field) {
  const pad = document.createElement('div');
  pad.className = 's166-pad';
  pad.setAttribute('role', 'group');
  pad.setAttribute('aria-label', 'Chọn số trên bảng');
  for (let i = 1; i <= 80; i += 1) {
    const key = document.createElement('button');
    key.type = 'button';
    key.textContent = String(i).padStart(2, '0');
    pad.append(key);
  }
  const read = () => (field.value.match(/\d+/g) || []).map((n) => String(Number(n)).padStart(2, '0'));
  const paint = () => {
    const mine = read();
    $$('button', pad).forEach((key) => key.setAttribute('aria-pressed', String(mine.includes(key.textContent))));
  };
  pad.addEventListener('click', (event) => {
    const key = event.target.closest('button');
    if (key) {
      const mine = read();
      field.value = (mine.includes(key.textContent) ? mine.filter((n) => n !== key.textContent) : [...mine, key.textContent]).sort().join(' ');
      paint();
    }
  });
  field.addEventListener('input', paint);
  field.closest('form').append(pad);
  paint();
}

document.addEventListener('click', (event) => {
  const button = event.target.closest('[data-show]');
  if (button) {
    shownDraw = button.parentElement.previousElementSibling ? button.dataset.name : '';
    showDraw(button);
  }
});

document.addEventListener('s166:fresh', (event) => {
  const again = $$('[data-show]', event.target).find((button) => button.dataset.name === shownDraw);
  if (again) {
    showDraw(again);
  }
});

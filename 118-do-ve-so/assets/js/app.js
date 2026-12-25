const $$ = (selector, root = document) => Array.from(root.querySelectorAll(selector));

document.addEventListener('click', (event) => {
  const opener = event.target.closest('[data-menu]');
  if (opener) {
    const panel = document.getElementById(opener.dataset.menu);
    const open = opener.getAttribute('aria-expanded') !== 'true';
    opener.setAttribute('aria-expanded', String(open));
    panel.classList.toggle('s169-is-open', open);
    document.body.classList.toggle('s169-is-locked', open && getComputedStyle(panel).position === 'fixed');
    return;
  }
  const kids = event.target.closest('[data-kids]');
  $$('[data-kids][aria-expanded="true"]').forEach((button) => {
    if (button !== kids) {
      button.setAttribute('aria-expanded', 'false');
      button.parentElement.classList.remove('s169-is-open');
    }
  });
  if (kids) {
    const open = kids.getAttribute('aria-expanded') !== 'true';
    kids.setAttribute('aria-expanded', String(open));
    kids.parentElement.classList.toggle('s169-is-open', open);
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
  const box = image.closest('.s169-emblem');
  if (box) {
    box.classList.add('s169-is-mono');
    image.remove();
  } else if (image.getAttribute('alt') === '') {
    image.classList.add('s169-is-gone');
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
      zone.dispatchEvent(new Event('s169:fresh', { bubbles: true }));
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

const ticketWindow = document.querySelector('[data-window]');

if (ticketWindow) {
  const weekdays = ['', 'thứ Hai', 'thứ Ba', 'thứ Tư', 'thứ Năm', 'thứ Sáu', 'thứ Bảy', 'Chủ Nhật'];
  const number = ticketWindow.elements.ve;
  const place = ticketWindow.elements.dai;
  const day = ticketWindow.elements.ngay;
  const hint = ticketWindow.querySelector('[data-hint]');
  const plainHint = hint.textContent;

  const fillCells = () => {
    const text = number.value.replace(/\D/g, '');
    $$('[data-guide]').forEach((guide) => $$('[data-cell]', guide).forEach((cell) => {
      cell.textContent = text[text.length - Number(cell.dataset.cell)] || '';
    }));
  };

  const sayHint = () => {
    const option = place.selectedOptions[0];
    const days = (option?.dataset.days || '').split(' ').map(Number);
    const picked = day.value ? new Date(`${day.value}T12:00:00`).getDay() || 7 : 0;
    const digits = number.value.length;
    if (picked && !days.includes(picked)) {
      hint.textContent = `${option.textContent} thường quay ${days.map((n) => weekdays[n]).join(', ')}. Ngày bạn chọn là ${weekdays[picked]}, hãy xem lại vé.`;
    } else {
      hint.textContent = plainHint;
    }
    const need = place.value === 'mb' ? 5 : 6;
    number.setCustomValidity(digits >= 5 && digits !== need ? `Vé ${option.textContent.split(',')[0]} có ${need} chữ số, bạn đang nhập ${digits} số. Hãy xem lại vé hoặc đổi đài.` : '');
  };

  number.addEventListener('input', () => {
    number.value = number.value.replace(/\D/g, '').slice(0, 6);
    fillCells();
    sayHint();
  });
  [place, day].forEach((input) => input.addEventListener('change', sayHint));
  fillCells();
  sayHint();

  if (number.value) {
    $$('.s169-formbox-sheet [data-number]').forEach((cell) => cell.classList.toggle('s169-is-hit', number.value.endsWith(cell.dataset.number)));
  }
}

document.addEventListener('click', (event) => {
  const button = event.target.closest('[data-belt]');
  if (button) {
    const still = button.getAttribute('aria-pressed') !== 'true';
    button.setAttribute('aria-pressed', String(still));
    button.textContent = still ? 'Chạy tiếp' : 'Dừng băng chuyền';
    button.closest('.s169-belt').classList.toggle('s169-is-still', still);
  }
});

document.fonts.ready.then(() => centre(document));

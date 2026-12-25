const $$ = (selector, root = document) => Array.from(root.querySelectorAll(selector));

document.addEventListener('click', (event) => {
  const opener = event.target.closest('[data-menu]');
  if (opener) {
    const panel = document.getElementById(opener.dataset.menu);
    const open = opener.getAttribute('aria-expanded') !== 'true';
    opener.setAttribute('aria-expanded', String(open));
    panel.classList.toggle('s157-is-open', open);
    document.body.classList.toggle('s157-is-locked', open && getComputedStyle(panel).position === 'fixed');
    return;
  }
  const kids = event.target.closest('[data-kids]');
  $$('[data-kids][aria-expanded="true"]').forEach((button) => {
    if (button !== kids) {
      button.setAttribute('aria-expanded', 'false');
      button.parentElement.classList.remove('s157-is-open');
    }
  });
  if (kids) {
    const open = kids.getAttribute('aria-expanded') !== 'true';
    kids.setAttribute('aria-expanded', String(open));
    kids.parentElement.classList.toggle('s157-is-open', open);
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
  const box = image.closest('.s157-symbol');
  if (box) {
    box.classList.add('s157-is-mono');
    image.remove();
  } else if (image.getAttribute('alt') === '') {
    image.classList.add('s157-is-gone');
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
      zone.dispatchEvent(new Event('s157:fresh', { bubbles: true }));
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
  const study = document.querySelector('[data-study]');
  const range = study?.querySelector('[data-range]');
  const cells = study ? $$('[data-cell]', study) : [];
  if (cells.length) {
    const books = {};
    const date = (day) => day.split('-').reverse().join('/');
    const open = (region) => {
      books[region] ??= study.dataset[region].split(' ').filter(Boolean).map((line) => {
        const [day, tails] = line.split(':');
        return { day, tails: tails.match(/\*?\d\d/g) || [] };
      });
      return books[region];
    };
    let region = 'mb';
    let chosen = study.querySelector('[data-read-number]').textContent;

    const paint = () => {
      const all = open(region);
      range.max = Math.max(5, all.length);
      const used = all.slice(0, Number(range.value));
      const count = {};
      const days = [];
      let gap = -1;
      used.forEach((draw, i) => draw.tails.forEach((tail) => {
        const n = tail.slice(-2);
        count[n] = (count[n] || 0) + 1;
        if (n === chosen) {
          gap = gap < 0 ? i : gap;
          if (days[days.length - 1] !== draw.day) {
            days.push(draw.day);
          }
        }
      }));
      const values = cells.map((cell) => count[cell.dataset.cell] || 0);
      const low = Math.min(...values);
      const high = Math.max(...values);
      const total = values.reduce((a, b) => a + b, 0);
      cells.forEach((cell, i) => {
        cell.className = `s157-tone-${high > low ? Math.round((9 * (values[i] - low)) / (high - low)) : 0}`;
        cell.lastElementChild.textContent = values[i];
        cell.setAttribute('aria-pressed', String(cell.dataset.cell === chosen));
      });
      $$('[data-row]', study).forEach((box, i) => {
        box.textContent = values.slice(i * 10, i * 10 + 10).reduce((a, b) => a + b, 0);
      });
      $$('[data-col]', study).forEach((box, i) => {
        box.textContent = values.filter((_, k) => k % 10 === i).reduce((a, b) => a + b, 0);
      });
      study.querySelector('[data-all]').textContent = total;
      study.querySelector('[data-low]').textContent = `${low} lần`;
      study.querySelector('[data-high]').textContent = `${high} lần`;
      study.querySelector('[data-many]').textContent = used.length;
      study.querySelector('[data-span]').textContent = `Từ ${date(used[used.length - 1].day)} tới ${date(used[0].day)}`;
      study.querySelector('[data-read-number]').textContent = chosen;
      study.querySelector('[data-read-count]').textContent = `${count[chosen] || 0} lần`;
      study.querySelector('[data-read-mean]').textContent = `${(total / 100).toFixed(1).replace('.', ',')} lần`;
      study.querySelector('[data-read-gap]').textContent = gap < 0 ? `Cả ${used.length} kỳ` : `${gap} kỳ`;
      study.querySelector('[data-read-days]').textContent = days.length ? `Các ngày về gần nhất: ${days.slice(0, 6).map((day) => date(day).slice(0, 5)).join(', ')}.` : `Số ${chosen} chưa về trong khoảng đang đếm.`;
    };

    study.addEventListener('click', (event) => {
      const cell = event.target.closest('[data-cell]');
      const tab = event.target.closest('[data-region]');
      if (cell) {
        chosen = cell.dataset.cell;
      } else if (tab) {
        region = tab.dataset.region;
        $$('[data-region]', study).forEach((button) => button.setAttribute('aria-pressed', String(button === tab)));
      } else {
        return;
      }
      paint();
    });
    range.addEventListener('input', paint);
    paint();
  }
}

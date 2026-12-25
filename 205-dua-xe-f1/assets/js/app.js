const $$ = (selector, root = document) => Array.from(root.querySelectorAll(selector));

document.addEventListener('click', (event) => {
  const opener = event.target.closest('[data-menu]');
  if (opener) {
    const panel = document.getElementById(opener.dataset.menu);
    const open = opener.getAttribute('aria-expanded') !== 'true';
    opener.setAttribute('aria-expanded', String(open));
    panel.classList.toggle('s180-is-open', open);
    document.body.classList.toggle('s180-is-locked', open && getComputedStyle(panel).position === 'fixed');
    return;
  }
  const kids = event.target.closest('[data-kids]');
  $$('[data-kids][aria-expanded="true"]').forEach((button) => {
    if (button !== kids) {
      button.setAttribute('aria-expanded', 'false');
      button.parentElement.classList.remove('s180-is-open');
    }
  });
  if (kids) {
    const open = kids.getAttribute('aria-expanded') !== 'true';
    kids.setAttribute('aria-expanded', String(open));
    kids.parentElement.classList.toggle('s180-is-open', open);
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
  const box = image.closest('.s180-crestmark');
  if (box) {
    box.classList.add('s180-is-mono');
    image.remove();
  } else if (image.getAttribute('alt') === '') {
    image.classList.add('s180-is-gone');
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

const boards = new Map();

const plain = (text) => text.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '').replace(/đ/g, 'd');

const sift = (board) => {
  const pick = boards.get(board.id || 'board') || { state: 'all', kind: '', find: '' };
  let seen = 0;
  $$('[data-find]', board).forEach((row) => {
    const sport = row.closest('[data-sport]');
    const show = (pick.state === 'all' || row.dataset.state === pick.state)
      && (pick.find === '' || row.dataset.find.includes(pick.find))
      && (pick.kind === '' || !sport || sport.dataset.sport === pick.kind);
    row.hidden = !show;
    seen += show ? 1 : 0;
  });
  $$('[data-group], [data-sport]', board).forEach((group) => {
    group.hidden = !group.querySelector('[data-find]:not([hidden])');
    if (group.tagName === 'DETAILS' && pick.find !== '') {
      group.dataset.open ??= String(group.open);
      group.open = !group.hidden;
    } else if (group.dataset.open) {
      group.open = group.dataset.open === 'true';
      delete group.dataset.open;
    }
  });
  $$('[data-filter]', board).forEach((button) => button.setAttribute('aria-pressed', String(button.dataset.filter === pick.state)));
  $$('[data-kind]', board).forEach((button) => button.setAttribute('aria-pressed', String(button.dataset.kind === pick.kind)));
  const none = board.querySelector('[data-none]');
  if (none) {
    none.hidden = seen > 0;
  }
};

const fold = (board) => {
  const pick = boards.get(board.id || 'board') || { state: 'all', kind: '', find: '' };
  board.querySelector('[data-unfold]')?.remove();
  const groups = $$('[data-group]', board).filter((group) => !group.hidden);
  if (board.querySelector('[data-sport]') || pick.open || pick.state !== 'all' || pick.find !== '' || groups.length < 22) {
    return;
  }
  const rest = groups.slice(16);
  rest.forEach((group) => {
    group.hidden = true;
  });
  const button = document.createElement('button');
  button.type = 'button';
  button.className = 's180-button s180-unfold';
  button.dataset.unfold = '';
  button.textContent = `Xem thêm ${rest.length} giải`;
  board.append(button);
};

const choose = (board, change) => {
  const key = board.id || 'board';
  boards.set(key, Object.assign({ state: 'all', kind: '', find: '' }, boards.get(key), change));
  sift(board);
  fold(board);
};

document.addEventListener('click', (event) => {
  const state = event.target.closest('[data-filter]');
  const kind = event.target.closest('[data-kind]');
  const more = event.target.closest('[data-unfold]');
  if (more) {
    const board = more.closest('[data-board]');
    const next = $$('[data-group]', board)[16];
    choose(board, { open: true });
    next?.querySelector('a, summary')?.focus({ preventScroll: true });
  } else if (state) {
    choose(state.closest('[data-board]'), { state: state.dataset.filter });
  } else if (kind) {
    choose(kind.closest('[data-board]'), { kind: kind.getAttribute('aria-pressed') === 'true' ? '' : kind.dataset.kind });
  }
});

document.addEventListener('input', (event) => {
  if (event.target.matches('[data-find-input]')) {
    choose(event.target.closest('[data-board]'), { find: plain(event.target.value.trim()) });
  }
});

document.addEventListener('s180:fresh', (event) => {
  $$('[data-board]', event.target).forEach((board) => {
    const pick = boards.get(board.id || 'board');
    const input = board.querySelector('[data-find-input]');
    if (pick) {
      if (input) {
        input.value = pick.find;
      }
      sift(board);
    }
    fold(board);
  });
});

$$('[data-board]').forEach(fold);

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
      const before = new Map($$('[data-event]', zone).map((row) => [row.dataset.event, row.textContent]));
      zone.innerHTML = next.innerHTML;
      $$('[data-event]', zone).forEach((row) => {
        if (before.has(row.dataset.event) && before.get(row.dataset.event) !== row.textContent && row.dataset.state === 'live') {
          row.classList.add('s180-is-fresh');
        }
      });
      centre(zone);
      zone.dispatchEvent(new Event('s180:fresh', { bubbles: true }));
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

$$('[data-tool="f1"]').forEach((box) => {
  const scale = [25, 18, 15, 12, 10, 8, 6, 4, 2, 1];
  box.addEventListener('input', () => {
    let total = 0;
    $$('tbody tr', box).forEach((row) => {
      const place = Number(row.querySelector('[data-place]').value);
      const sprint = Number(row.querySelector('[data-sprint]')?.value || 0);
      const points = (scale[place - 1] || 0) + (sprint >= 1 && sprint <= 8 ? 9 - sprint : 0);
      row.querySelector('[data-points]').textContent = points;
      total += points;
    });
    box.querySelector('[data-total]').textContent = total;
  });
});

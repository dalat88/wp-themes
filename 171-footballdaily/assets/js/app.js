const $$ = (selector, root = document) => Array.from(root.querySelectorAll(selector));

document.addEventListener('click', (event) => {
  const opener = event.target.closest('[data-menu]');
  if (opener) {
    const panel = document.getElementById(opener.dataset.menu);
    const open = opener.getAttribute('aria-expanded') !== 'true';
    opener.setAttribute('aria-expanded', String(open));
    panel.classList.toggle('s260-is-open', open);
    document.body.classList.toggle('s260-is-locked', open && getComputedStyle(panel).position === 'fixed');
    return;
  }
  const kids = event.target.closest('[data-kids]');
  $$('[data-kids][aria-expanded="true"]').forEach((button) => {
    if (button !== kids) {
      button.setAttribute('aria-expanded', 'false');
      button.parentElement.classList.remove('s260-is-open');
    }
  });
  if (kids) {
    const open = kids.getAttribute('aria-expanded') !== 'true';
    kids.setAttribute('aria-expanded', String(open));
    kids.parentElement.classList.toggle('s260-is-open', open);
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
  const box = image.closest('.s260-symbol');
  if (box) {
    box.classList.add('s260-is-mono');
    image.remove();
  } else if (image.getAttribute('alt') === '') {
    image.classList.add('s260-is-gone');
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
  const pick = boards.get(board.id || 'board') || { state: 'all', find: '' };
  let seen = 0;
  $$('[data-find]', board).forEach((row) => {
    const show = (pick.state === 'all' || row.dataset.state === pick.state)
      && (pick.find === '' || row.dataset.find.includes(pick.find));
    row.hidden = !show;
    seen += show ? 1 : 0;
  });
  $$('[data-group]', board).forEach((group) => {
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
  const none = board.querySelector('[data-none]');
  if (none) {
    none.hidden = seen > 0;
  }
};

const fold = (board) => {
  const pick = boards.get(board.id || 'board') || { state: 'all', find: '' };
  board.querySelector('[data-unfold]')?.remove();
  const groups = $$('[data-group]', board).filter((group) => !group.hidden);
  if (pick.open || pick.state !== 'all' || pick.find !== '' || groups.length < 22) {
    return;
  }
  const rest = groups.slice(16);
  rest.forEach((group) => {
    group.hidden = true;
  });
  const button = document.createElement('button');
  button.type = 'button';
  button.className = 's260-button s260-unfold';
  button.dataset.unfold = '';
  button.textContent = `Xem thêm ${rest.length} giải`;
  board.append(button);
};

const choose = (board, change) => {
  const key = board.id || 'board';
  boards.set(key, Object.assign({ state: 'all', find: '' }, boards.get(key), change));
  sift(board);
  fold(board);
};

document.addEventListener('click', (event) => {
  const state = event.target.closest('[data-filter]');
  const more = event.target.closest('[data-unfold]');
  if (more) {
    const board = more.closest('[data-board]');
    const next = $$('[data-group]', board)[16];
    choose(board, { open: true });
    next?.querySelector('a, summary')?.focus({ preventScroll: true });
  } else if (state) {
    choose(state.closest('[data-board]'), { state: state.dataset.filter });
  }
});

document.addEventListener('input', (event) => {
  if (event.target.matches('[data-find-input]')) {
    choose(event.target.closest('[data-board]'), { find: plain(event.target.value.trim()) });
  }
});

document.addEventListener('s260:fresh', (event) => {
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
          row.classList.add('s260-is-fresh');
        }
      });
      centre(zone);
      zone.dispatchEvent(new Event('s260:fresh', { bubbles: true }));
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

const styles = {
  dec: (price) => price.toFixed(2),
  hk: (price) => (price - 1).toFixed(2),
  my: (price) => (price <= 2 ? price - 1 : -1 / (price - 1)).toFixed(2),
  id: (price) => (price >= 2 ? price - 1 : -1 / (price - 1)).toFixed(2),
};

let style = 'dec';
try {
  style = styles[localStorage.getItem('s260-chances')] ? localStorage.getItem('s260-chances') : 'dec';
} catch {
  style = 'dec';
}

const paint = (root = document) => {
  $$('[data-price]', root).forEach((cell) => {
    cell.textContent = styles[style](Number(cell.dataset.price));
  });
  $$('[data-odds-format]', root).forEach((button) => {
    button.setAttribute('aria-pressed', String(button.dataset.oddsFormat === style));
  });
};

document.addEventListener('click', (event) => {
  const button = event.target.closest('[data-odds-format]');
  if (!button) {
    return;
  }
  style = button.dataset.oddsFormat;
  try {
    localStorage.setItem('s260-chances', style);
  } catch {
    document.documentElement.dataset.odds = style;
  }
  paint();
});

document.addEventListener('s260:fresh', (event) => paint(event.target));

if (style !== 'dec') {
  paint();
}

document.addEventListener('click', (event) => {
  const button = event.target.closest('[data-video]');
  if (!button) {
    return;
  }
  const frame = document.createElement('iframe');
  frame.src = `https://www.youtube-nocookie.com/embed/${encodeURIComponent(button.dataset.video)}?autoplay=1`;
  frame.title = button.dataset.title;
  frame.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen';
  frame.className = 's260-video-frame';
  button.replaceWith(frame);
  frame.focus();
});

const pad = document.querySelector('[data-pad]');

if (pad) {
  const tabs = $$('[data-tab]', pad);
  const leaves = $$('[data-leaf]', pad);

  const turn = (tab) => {
    const front = Number(tab.dataset.tab);
    const old = leaves.find((leaf) => leaf.dataset.depth === '0');
    if (Number(old.dataset.leaf) === front) {
      return;
    }
    leaves.forEach((leaf) => {
      const depth = (Number(leaf.dataset.leaf) - front + leaves.length) % leaves.length;
      leaf.dataset.depth = depth;
      leaf.inert = depth !== 0;
      leaf.toggleAttribute('data-torn', leaf === old);
    });
    tabs.forEach((one) => {
      one.toggleAttribute('aria-current', one === tab);
      if (one === tab) {
        one.setAttribute('aria-current', 'true');
      }
    });
    setTimeout(() => old.removeAttribute('data-torn'), 420);
  };

  pad.addEventListener('click', (event) => {
    const tab = event.target.closest('[data-tab]');
    if (tab && !event.metaKey && !event.ctrlKey && !event.shiftKey) {
      event.preventDefault();
      turn(tab);
    }
  });
}

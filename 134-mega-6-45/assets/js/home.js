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

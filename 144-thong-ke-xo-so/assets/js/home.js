{
  const study = document.querySelector('[data-study]');
  const range = study?.querySelector('[data-range]');
  const cells = study ? $$('[data-cell]', study) : [];
  if (cells.length) {
    const books = {};
    const date = (day) => day.split('-').reverse().join('/');
    const open = (region) => {
      books[region] ??= study.dataset[region].split(/\s+/).filter(Boolean).map((line) => {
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

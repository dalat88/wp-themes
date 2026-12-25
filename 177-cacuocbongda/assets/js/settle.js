(() => {
    const box = document.querySelector('[data-settle]');
    if (!box) {
        return;
    }
    const out = box.querySelector('[data-settle-out]');
    const field = (name) => box.querySelector(`[name="${name}"]`);
    const number = (name) => Number(field(name).value);
    const isTotal = () => ['over', 'under'].includes(field('kind').value);
    const label = { 2: 'Thắng đủ', 1: 'Thắng nửa', 0: 'Hoàn tiền', '-1': 'Thua nửa', '-2': 'Thua đủ' };

    const fillLines = () => {
        const line = field('line');
        const total = isTotal();
        const [from, to] = total ? [0.5, 6] : [-3, 3];
        const first = total ? line.dataset.total : line.dataset.handicap;
        line.replaceChildren();
        for (let v = from; v <= to; v += 0.25) {
            const text = (v > 0 && !total ? '+' : '') + String(v);
            line.add(new Option(text, String(v), false, String(v) === first));
        }
    };

    const update = () => {
        const kind = field('kind').value;
        const price = number('price');
        const [home, away, line] = [number('home'), number('away'), number('line')];
        if (!(price > 1)) {
            out.textContent = 'Nhập giá lớn hơn 1 để tính.';
            return;
        }
        const margin = {
            home: (l) => home - away + l,
            away: (l) => away - home + l,
            over: (l) => home + away - l,
            under: (l) => l - home - away,
        }[kind];
        const split = Math.abs(line * 4) % 2 === 1;
        const halves = (split ? [line - 0.25, line + 0.25] : [line, line]).map((l) => Math.sign(margin(l)));
        const back = halves.reduce((sum, r) => sum + (r > 0 ? price : r === 0 ? 1 : 0) * 50, 0);
        out.textContent = `${label[halves[0] + halves[1]]}: 100 điểm nhận về ${Math.round(back).toLocaleString('vi-VN')}.`;
    };

    field('kind').addEventListener('change', fillLines);
    box.addEventListener('input', update);
    fillLines();
    update();
})();

(() => {
    const box = document.querySelector('[data-margin]');
    if (!box) {
        return;
    }
    const inputs = [...box.querySelectorAll('input')];
    const out = box.querySelector('[data-margin-out]');
    const one = (n) => n.toLocaleString('vi-VN', { minimumFractionDigits: 1, maximumFractionDigits: 1 });

    const update = () => {
        const prices = inputs.map((input) => Number(input.value));
        if (prices.some((price) => !(price > 1))) {
            out.textContent = 'Mỗi ô cần một giá lớn hơn 1.';
            return;
        }
        const sum = prices.reduce((total, price) => total + 1 / price, 0);
        inputs.forEach((input, i) => {
            const hk = Math.round((prices[i] - 1) * 100) / 100;
            const flip = hk ? -1 / hk : 0;
            const cells = input.closest('tr').querySelectorAll('td');
            cells[1].textContent = hk.toFixed(2);
            cells[2].textContent = (hk <= 1 ? hk : flip).toFixed(2);
            cells[3].textContent = (hk >= 1 ? hk : flip).toFixed(2);
            cells[4].textContent = `${one(100 / prices[i])}%`;
            cells[5].firstElementChild.textContent = `${one(100 / prices[i] / sum)}%`;
        });
        const [margin, back] = out.querySelectorAll('b').length === 2 ? out.querySelectorAll('b') : [];
        if (margin) {
            margin.textContent = `${one((sum - 1) * 100)}%`;
            back.textContent = one(100 / sum);
        } else {
            out.innerHTML = `Biên lời <b>${one((sum - 1) * 100)}%</b>. Về dài hạn 100 điểm nhận lại khoảng <b>${one(100 / sum)}</b> điểm.`;
        }
    };
    box.addEventListener('input', update);
})();

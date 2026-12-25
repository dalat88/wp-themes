(() => {
    const bar = document.querySelector('[role="group"] [data-pick]')?.parentElement;
    if (!bar) {
        return;
    }
    const buttons = [...bar.children];
    const rows = [...document.querySelectorAll('tr[data-league]')];
    bar.addEventListener('click', (event) => {
        const button = event.target.closest('[data-pick]');
        if (!button) {
            return;
        }
        buttons.forEach((b) => b.setAttribute('aria-pressed', String(b === button)));
        rows.forEach((row) => {
            row.hidden = button.dataset.pick !== '' && row.dataset.league !== button.dataset.pick;
        });
    });
})();

(() => {
    const clock = document.querySelector('[data-countdown]');
    if (!clock) {
        return;
    }
    const pad = (n) => String(n).padStart(2, '0');
    const start = Number(clock.dataset.countdown) * 1000;
    const timer = setInterval(() => {
        const left = Math.max(0, Math.floor((start - Date.now()) / 1000));
        clock.textContent = left
            ? [Math.floor(left / 3600), Math.floor(left / 60) % 60, left % 60].map(pad).join(':')
            : 'Đang đá';
        if (!left) {
            clearInterval(timer);
        }
    }, 1000);
})();

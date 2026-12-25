(() => {
    const box = document.querySelector('[data-now]');
    if (!box) {
        return;
    }
    setInterval(async () => {
        if (document.hidden) {
            return;
        }
        const answer = await fetch(location.href).catch(() => null);
        if (!answer || !answer.ok) {
            return;
        }
        const page = new DOMParser().parseFromString(await answer.text(), 'text/html');
        const fresh = page.querySelector('[data-now]');
        if (fresh) {
            box.replaceChildren(...fresh.children);
        }
    }, 60000);
})();

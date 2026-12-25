(() => {
    let copy;
    function cleanup() {
        copy?.remove();
        copy = null;
        document.body.classList.remove('xp-printing');
    }
    window.addEventListener('afterprint', cleanup);
    document.addEventListener('click', (event) => {
        const button = event.target.closest('[data-xoso-print]');
        if (!button) return;
        const card = button.closest('.xp-result-card, .xp-vietlott-card');
        if (!card) return;
        cleanup();
        copy = document.createElement('div');
        copy.className = 'xp-print-copy xp-api-output';
        copy.appendChild(card.cloneNode(true));
        copy.querySelectorAll('[id]').forEach((node) => node.removeAttribute('id'));
        document.body.appendChild(copy);
        document.body.classList.add('xp-printing');
        try {
            window.print();
        } finally {
            cleanup();
        }
    });
})();

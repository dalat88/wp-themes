(() => {
    const open = () => {
        const fold = document.getElementById(decodeURIComponent(location.hash.slice(1)));
        if (fold?.matches('details')) {
            fold.open = true;
        }
    };
    addEventListener('hashchange', open);
    open();
})();

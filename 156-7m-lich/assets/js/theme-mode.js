(function () {
    var mode;
    try {
        mode = localStorage.getItem('svli-theme');
    } catch (e) {}
    document.documentElement.dataset.theme = mode || 'light';
})();

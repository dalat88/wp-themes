(function () {
    var mode;
    try {
        mode = localStorage.getItem('svpl-theme');
    } catch (e) {}
    document.documentElement.dataset.theme = mode || 'light';
})();

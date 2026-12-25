(function () {
    var mode;
    try {
        mode = localStorage.getItem('svkq-theme');
    } catch (e) {}
    document.documentElement.dataset.theme = mode || 'light';
})();

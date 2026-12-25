(function () {
    var mode;
    try {
        mode = localStorage.getItem('svnt-theme');
    } catch (e) {}
    document.documentElement.dataset.theme = mode || 'light';
})();

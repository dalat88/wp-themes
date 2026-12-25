(function () {
    var mode;
    try {
        mode = localStorage.getItem('svat-theme');
    } catch (e) {}
    document.documentElement.dataset.theme = mode || 'light';
})();

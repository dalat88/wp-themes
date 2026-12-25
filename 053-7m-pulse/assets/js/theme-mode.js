(function () {
    var mode;
    try {
        mode = localStorage.getItem('svpu-theme');
    } catch (e) {}
    document.documentElement.dataset.theme = mode || 'light';
})();

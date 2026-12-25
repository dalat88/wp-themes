(function () {
    var mode;
    try {
        mode = localStorage.getItem('svst-theme');
    } catch (e) {}
    document.documentElement.dataset.theme = mode || 'light';
})();

(function () {
    var mode;
    try {
        mode = localStorage.getItem('svbx-theme');
    } catch (e) {}
    document.documentElement.dataset.theme = mode || 'light';
})();

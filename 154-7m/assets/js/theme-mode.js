(function () {
    var mode;
    try {
        mode = localStorage.getItem('sm-theme');
    } catch (e) {}
    document.documentElement.dataset.theme = mode || 'light';
})();

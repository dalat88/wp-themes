(function () {
    var mode;
    try {
        mode = localStorage.getItem('svtd-theme');
    } catch (e) {}
    document.documentElement.dataset.theme = mode || 'light';
})();

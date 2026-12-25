(function () {
    'use strict';
    try {
        var data = document.getElementById('skts-mode-data');
        var mode = localStorage.getItem('skts-theme') || (data ? JSON.parse(data.textContent).mode : 'light');
        if (mode === 'auto') {
            mode = matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
        }
        document.documentElement.dataset.theme = mode;
    } catch (e) {}
})();

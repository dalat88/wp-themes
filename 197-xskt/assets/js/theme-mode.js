(function (d) {
    function apply(mode) {
        var hour = (new Date().getUTCHours() + 7) % 24;
        d.dataset.themeMode = mode;
        d.dataset.theme = mode === 'auto' ? (hour >= 6 && hour < 18 ? 'light' : 'dark') : mode;
    }
    var mode = 'light';
    try {
        mode = localStorage.getItem('skt-theme') || mode;
    } catch (e) {}
    apply(mode);
    document.addEventListener('click', function (e) {
        if (!e.target.closest('[data-skt-theme]')) {
            return;
        }
        mode = { auto: 'light', light: 'dark', dark: 'auto' }[mode] || 'auto';
        try {
            localStorage.setItem('skt-theme', mode);
        } catch (e) {}
        apply(mode);
    });
    setInterval(function () {
        if (mode === 'auto') {
            apply(mode);
        }
    }, 60000);
})(document.documentElement);

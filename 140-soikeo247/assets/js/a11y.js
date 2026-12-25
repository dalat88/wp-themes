(function () {
    'use strict';
    var body = document.body;
    if (!body || !('addEventListener' in window)) {
        return;
    }
    body.addEventListener(
        'pointerdown',
        function () {
            body.classList.add('using-mouse');
        },
        { passive: true }
    );
    body.addEventListener(
        'keydown',
        function () {
            body.classList.remove('using-mouse');
        },
        { passive: true }
    );
})();

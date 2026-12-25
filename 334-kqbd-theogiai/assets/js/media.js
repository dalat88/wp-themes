(function () {
    'use strict';
    var data = document.getElementById('kztg-media-data');
    if (!data) {
        return;
    }
    var cfg = JSON.parse(data.textContent);
    var sent = {};

    function swap(img) {
        var m = /(?:^|\s)kztg-picture-([a-z]+)(?:\s|$)/.exec(img.className);
        if (img.dataset.ph || !m || !cfg.placeholders[m[1]]) {
            return;
        }
        var url = img.currentSrc || img.src;
        img.dataset.ph = '1';
        img.src = cfg.placeholders[m[1]];
        if (url.indexOf(cfg.origin) === 0 && !sent[url] && navigator.sendBeacon) {
            sent[url] = true;
            var body = JSON.stringify({ c: m[1], v: url.split('/').pop() });
            navigator.sendBeacon(cfg.report, new Blob([body], { type: 'application/json' }));
        }
    }

    document.addEventListener(
        'error',
        function (e) {
            if (e.target.tagName === 'IMG') {
                swap(e.target);
            }
        },
        true
    );
    Array.prototype.forEach.call(document.querySelectorAll('img.kztg-picture'), function (img) {
        if (img.complete && !img.naturalWidth) {
            swap(img);
        }
    });
})();

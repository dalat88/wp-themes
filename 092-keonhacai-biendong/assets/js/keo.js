(function () {
    'use strict';
    document.querySelectorAll('[data-tabs]').forEach(function (list) {
        var tabs = Array.prototype.slice.call(list.querySelectorAll('[role="tab"]'));
        function pick(tab, focus) {
            tabs.forEach(function (t) {
                var on = t === tab;
                t.setAttribute('aria-selected', on ? 'true' : 'false');
                t.tabIndex = on ? 0 : -1;
                var pane = document.getElementById(t.getAttribute('aria-controls'));
                if (pane) {
                    pane.hidden = !on;
                }
            });
            if (focus) {
                tab.focus();
            }
        }
        tabs.forEach(function (tab, i) {
            tab.addEventListener('click', function () {
                pick(tab, false);
            });
            tab.addEventListener('keydown', function (ev) {
                var d = ev.key === 'ArrowRight' ? 1 : ev.key === 'ArrowLeft' ? -1 : 0;
                if (d) {
                    ev.preventDefault();
                    pick(tabs[(i + d + tabs.length) % tabs.length], true);
                }
            });
        });
    });
})();

(function () {
    'use strict';
    var els = document.querySelectorAll('[data-countdown]');
    if (!els.length) {
        return;
    }
    var pad = function (n) {
        return (n < 10 ? '0' : '') + n;
    };
    function tick() {
        var now = Date.now() / 1000;
        els.forEach(function (el) {
            var left = Math.round(+el.getAttribute('data-countdown') - now);
            if (left <= 0) {
                el.textContent = 'Sắp bắt đầu';
                el.classList.add('knbd-has-now');
                return;
            }
            var d = Math.floor(left / 86400),
                h = Math.floor((left % 86400) / 3600),
                m = Math.floor((left % 3600) / 60),
                s = left % 60;
            el.textContent = (d ? d + 'n ' : '') + pad(h) + ':' + pad(m) + ':' + pad(s);
        });
    }
    tick();
    setInterval(tick, 1000);
})();

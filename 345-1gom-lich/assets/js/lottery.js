(function () {
    'use strict';

    document.addEventListener('click', function (event) {
        var button = event.target.closest('[data-lot-digits]');
        if (!button) {
            return;
        }
        var on = button.getAttribute('aria-pressed') !== 'true';
        button.setAttribute('aria-pressed', String(on));
        button.closest('.goli-lot').classList.toggle('goli-when-short', on);
    });

    function refresh() {
        var cards = document.querySelectorAll('[data-lot-url]');
        if (!cards.length) {
            return;
        }
        if (document.hidden) {
            window.setTimeout(refresh, 10000);
            return;
        }
        var jobs = Array.from(cards, function (card) {
            return fetch(card.dataset.lotUrl, { credentials: 'omit' })
                .then(function (response) {
                    return response.ok ? response.json() : null;
                })
                .then(function (data) {
                    if (data && data.html) {
                        card.outerHTML = data.html;
                    }
                })
                .catch(function () {});
        });
        Promise.all(jobs).then(function () {
            window.setTimeout(refresh, 10000);
        });
    }

    window.setTimeout(refresh, 10000);
})();

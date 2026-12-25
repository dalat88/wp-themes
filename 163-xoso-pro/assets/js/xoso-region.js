(function () {
    'use strict';
    function jsonData(id) {
        var el = document.getElementById(id);
        try {
            return el ? JSON.parse(el.textContent) : null;
        } catch (e) {
            return null;
        }
    }

    var config = jsonData('xp-region-data') || {};
    var shell = document.querySelector('[data-xoso-archive-shell]');
    var activeRequest = null;
    var requestSequence = 0;
    if (!shell) return;

    function filter(card, digits) {
        card.querySelectorAll('[data-xoso-digits]').forEach(function (button) {
            button.setAttribute('aria-pressed', button.dataset.xosoDigits === digits ? 'true' : 'false');
        });
        card.querySelectorAll('.xp-result-number[data-number]').forEach(function (number) {
            var original = number.dataset.number || number.textContent;
            number.textContent = digits === 'all' ? original : original.slice(-Number(digits));
        });
    }

    function load(page, date, append) {
        var endpoint =
            shell.dataset.archiveType === 'province'
                ? config.provinceEndpoint
                : shell.dataset.archiveType === 'weekday'
                  ? config.weekdayEndpoint
                  : config.endpoint;
        if (!endpoint) return;
        var sequence = ++requestSequence;
        if (activeRequest) activeRequest.abort();
        activeRequest = typeof window.AbortController === 'function' ? new window.AbortController() : null;
        var query = new URLSearchParams({
            region: shell.dataset.region || '',
            province: shell.dataset.province || '',
            weekday_all: shell.dataset.weekdayAll || '',
            weekday: shell.dataset.weekday || '',
            game: shell.dataset.game || '',
            page: String(page || 1),
            date: date || '',
        });
        shell.querySelectorAll('.xp-region-ajax-error').forEach(function (message) {
            message.remove();
        });
        shell.setAttribute('aria-busy', 'true');
        var moreButton = shell.querySelector('[data-xoso-load-more]');
        if (moreButton) moreButton.disabled = true;
        window
            .fetch(endpoint + '?' + query.toString(), {
                credentials: 'same-origin',
                headers: { Accept: 'application/json' },
                signal: activeRequest ? activeRequest.signal : undefined,
            })
            .then(function (response) {
                if (!response.ok) throw new Error('HTTP ' + response.status);
                return response.json();
            })
            .then(function (payload) {
                if (sequence !== requestSequence) return;
                if (!payload.success || !payload.html) throw new Error('Invalid response');
                if (append) {
                    var template = document.createElement('template');
                    template.innerHTML = payload.html;
                    var incoming = template.content.querySelector('[data-xoso-archive]');
                    var current = shell.querySelector('[data-xoso-archive]');
                    if (!incoming || !current) throw new Error('Invalid archive markup');
                    current.append.apply(current, Array.from(incoming.childNodes));
                    var oldMore = shell.querySelector('[data-xoso-load-more-container]');
                    var nextMore = template.content.querySelector('[data-xoso-load-more-container]');
                    if (oldMore) {
                        if (nextMore) oldMore.replaceWith(nextMore);
                        else oldMore.remove();
                    }
                } else {
                    shell.innerHTML = payload.html;
                }
            })
            .catch(function (error) {
                if (sequence !== requestSequence || (error && error.name === 'AbortError')) return;
                shell.insertAdjacentHTML(
                    'afterbegin',
                    '<p class="xp-region-ajax-error">Chưa thể tải dữ liệu. Vui lòng thử lại.</p>'
                );
            })
            .finally(function () {
                if (sequence !== requestSequence) return;
                activeRequest = null;
                shell.setAttribute('aria-busy', 'false');
                if (moreButton && moreButton.isConnected) moreButton.disabled = false;
            });
    }

    shell.addEventListener('click', function (event) {
        var more = event.target.closest('[data-xoso-load-more]');
        if (more) {
            if (shell.getAttribute('aria-busy') !== 'true') load(Number(more.dataset.xosoLoadMore), '', true);
            return;
        }
        var pageButton = event.target.closest('[data-xoso-page]');
        if (pageButton) {
            load(Number(pageButton.dataset.xosoPage), '');
            return;
        }
        var card = event.target.closest('[data-xoso-region]');
        if (!card) return;
        var digit = event.target.closest('[data-xoso-digits]');
        if (digit) {
            filter(card, digit.dataset.xosoDigits);
            return;
        }
        var tab = event.target.closest('[data-xoso-loto-tab]');
        if (!tab) return;
        card.querySelectorAll('[data-xoso-loto-tab]').forEach(function (button) {
            button.setAttribute('aria-selected', button === tab ? 'true' : 'false');
        });
        card.querySelectorAll('.xp-loto-panel[id]').forEach(function (panel) {
            panel.hidden = panel.id !== tab.dataset.xosoLotoTab;
        });
    });
})();

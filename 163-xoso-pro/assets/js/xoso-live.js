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

    var config = jsonData('xp-live-data') || {};
    var container = document.querySelector('.xp-live-results');
    var timer;
    var renderKey = container ? container.dataset.renderKey || '' : '';
    var digitSelections = {};
    var lotoSelections = {};

    if (!container || !config.endpoint) {
        return;
    }

    function scheduledHomeTab() {
        var hour = Number(
            new Intl.DateTimeFormat('en-GB', {
                timeZone: 'Asia/Ho_Chi_Minh',
                hour: '2-digit',
                hourCycle: 'h23',
            }).format(new Date())
        );
        return hour === 16 ? 'mn' : hour === 17 ? 'mt' : 'mb';
    }
    var scheduledTab = scheduledHomeTab();
    var selectedHomeTab = scheduledTab;
    function activateHomeTab(key) {
        selectedHomeTab = key;
        container.querySelectorAll('[data-home-tab]').forEach(function (button) {
            var active = button.dataset.homeTab === key;
            button.setAttribute('aria-selected', active ? 'true' : 'false');
            button.tabIndex = active ? 0 : -1;
        });
        container.querySelectorAll('[data-home-panel]').forEach(function (panel) {
            panel.hidden = panel.dataset.homePanel !== key;
        });
    }
    function syncHomeTab() {
        var next = scheduledHomeTab();
        if (next !== scheduledTab) {
            scheduledTab = next;
            selectedHomeTab = next;
        }
        activateHomeTab(selectedHomeTab);
    }
    syncHomeTab();
    window.setInterval(syncHomeTab, 15000);
    container.addEventListener('keydown', function (event) {
        var button = event.target.closest('[data-home-tab]');
        if (!button || !['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) return;
        event.preventDefault();
        var buttons = Array.from(container.querySelectorAll('[data-home-tab]'));
        var index = buttons.indexOf(button);
        index =
            event.key === 'Home'
                ? 0
                : event.key === 'End'
                  ? buttons.length - 1
                  : (index + (event.key === 'ArrowRight' ? 1 : -1) + buttons.length) % buttons.length;
        activateHomeTab(buttons[index].dataset.homeTab);
        buttons[index].focus();
    });

    function schedule(delay) {
        window.clearTimeout(timer);
        timer = window.setTimeout(refresh, delay);
    }

    function timeOfDay() {
        var parts = new Intl.DateTimeFormat('en-GB', {
            timeZone: config.timeZone || 'Asia/Ho_Chi_Minh',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hourCycle: 'h23',
        }).formatToParts(new Date());
        var hourPart = parts.find(function (part) {
            return part.type === 'hour';
        });
        var minutePart = parts.find(function (part) {
            return part.type === 'minute';
        });
        var secondPart = parts.find(function (part) {
            return part.type === 'second';
        });
        var fallback = new Date();
        var minutes =
            Number(hourPart ? hourPart.value : fallback.getHours()) * 60 +
            Number(minutePart ? minutePart.value : fallback.getMinutes());
        return {
            minutes: minutes,
            seconds: minutes * 60 + Number(secondPart ? secondPart.value : fallback.getSeconds()),
        };
    }

    function isPlannedLiveWindow() {
        var now = timeOfDay().minutes;
        return (config.liveWindows || []).some(function (window) {
            return now >= Number(window.start) && now < Number(window.end);
        });
    }

    function millisecondsUntilNextLiveWindow() {
        var now = timeOfDay().seconds;
        var starts = (config.liveWindows || [])
            .map(function (window) {
                return Number(window.start) * 60;
            })
            .filter(function (start) {
                return start > now;
            });
        var next = starts.length
            ? Math.min.apply(Math, starts)
            : Math.min.apply(
                  Math,
                  (config.liveWindows || []).map(function (window) {
                      return Number(window.start) * 60 + 86400;
                  })
              );
        return Number.isFinite(next)
            ? Math.max(1000, (next - now) * 1000 + 250)
            : Number(config.idleInterval || 300000);
    }

    function nextInterval(payload) {
        var fast = payload && typeof payload.fast_poll === 'boolean' ? payload.fast_poll : isPlannedLiveWindow();
        return fast
            ? Number(config.liveInterval || 3000)
            : Math.min(Number(config.idleInterval || 300000), millisecondsUntilNextLiveWindow());
    }

    function applyDigitFilter(card, digits) {
        card.querySelectorAll('[data-xoso-digits]').forEach(function (button) {
            button.setAttribute('aria-pressed', button.dataset.xosoDigits === digits ? 'true' : 'false');
        });
        card.querySelectorAll('.xp-result-number[data-number]').forEach(function (number) {
            var original = number.dataset.number || number.textContent;
            number.textContent = digits === 'all' ? original : original.slice(-Number(digits));
        });
    }

    function activateLotoTab(card, targetId) {
        var target = document.getElementById(targetId);
        if (!target || !card.contains(target)) {
            return;
        }
        card.querySelectorAll('[data-xoso-loto-tab]').forEach(function (button) {
            button.setAttribute('aria-selected', button.dataset.xosoLotoTab === targetId ? 'true' : 'false');
        });
        card.querySelectorAll('.xp-loto-panel[id]').forEach(function (panel) {
            panel.hidden = panel.id !== targetId;
        });
    }

    function restoreSelections() {
        container.querySelectorAll('[data-xoso-region]').forEach(function (card) {
            var region = card.dataset.xosoRegion;
            applyDigitFilter(card, digitSelections[region] || 'all');
            if (lotoSelections[region]) {
                activateLotoTab(card, lotoSelections[region]);
            }
        });
    }

    container.addEventListener('click', function (event) {
        var homeTab = event.target.closest('[data-home-tab]');
        if (homeTab) {
            activateHomeTab(homeTab.dataset.homeTab);
            return;
        }
        var card = event.target.closest('[data-xoso-region]');
        if (!card) {
            return;
        }
        var region = card.dataset.xosoRegion;
        var digitButton = event.target.closest('[data-xoso-digits]');
        if (digitButton) {
            digitSelections[region] = digitButton.dataset.xosoDigits;
            applyDigitFilter(card, digitSelections[region]);
            return;
        }
        var tab = event.target.closest('[data-xoso-loto-tab]');
        if (tab) {
            lotoSelections[region] = tab.dataset.xosoLotoTab;
            activateLotoTab(card, lotoSelections[region]);
        }
    });

    function refresh() {
        if (document.hidden) {
            schedule(nextInterval());
            return;
        }
        container.setAttribute('aria-busy', 'true');
        var endpoint = new URL(config.endpoint, window.location.href);
        if (renderKey) {
            endpoint.searchParams.set('render_key', renderKey);
        }
        window
            .fetch(endpoint.toString(), {
                method: 'GET',
                credentials: 'same-origin',
                headers: { Accept: 'application/json' },
                cache: isPlannedLiveWindow() ? 'no-store' : 'default',
            })
            .then(function (response) {
                if (!response.ok) {
                    throw new Error('HTTP ' + response.status);
                }
                return response.json();
            })
            .then(function (response) {
                var payload = response && response.data ? response.data : response;
                if (!payload || !payload.success || !payload.render_key) {
                    throw new Error('Invalid live response');
                }
                if (payload.changed && payload.html) {
                    container.innerHTML = payload.html;
                    restoreSelections();
                    syncHomeTab();
                }
                renderKey = payload.render_key;
                schedule(nextInterval(payload));
            })
            .catch(function () {
                schedule(nextInterval());
            })
            .finally(function () {
                container.setAttribute('aria-busy', 'false');
            });
    }

    document.addEventListener('visibilitychange', function () {
        if (!document.hidden) {
            refresh();
        }
    });

    schedule(nextInterval());
})();

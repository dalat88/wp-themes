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

    var shell = document.querySelector('[data-xoso-trial]');
    if (!shell) return;

    var config = jsonData('xp-trial-data') || { provinces: {}, schedule: {} };
    var mode = shell.dataset.mode;
    var region = shell.dataset.region || mode;
    var nav = document.querySelector('[data-trial-nav]');
    var groupNavHtml = nav ? nav.innerHTML : '';
    var groupNavClass = nav ? nav.className : 'xp-trial-nav';
    var results = shell.querySelector('[data-trial-results]');
    var button = shell.querySelector('[data-trial-run]');
    var status = shell.querySelector('[data-trial-status]');
    var time = shell.querySelector('[data-trial-time]');
    var historyBox = shell.querySelector('[data-trial-history]');
    var historyKey = 'xosoTrialHistory:' + mode;
    var historyTtl = 30 * 60 * 1000;
    var animationTimer = 0;
    var historyCleanupTimer = 0;
    var digitSelections = {};

    try {
        localStorage.removeItem(historyKey);
    } catch (e) {}

    function randomInt(max) {
        var limit = Math.floor(4294967296 / max) * max;
        var value;
        do {
            var data = new Uint32Array(1);
            window.crypto.getRandomValues(data);
            value = data[0];
        } while (value >= limit);
        return value % max;
    }

    function digits(length) {
        var value = '';
        for (var index = 0; index < length; index++) value += randomInt(10);
        return value;
    }

    function uniqueNumbers(max, count, excluded) {
        var values = [];
        var blocked = excluded || [];
        while (values.length < count) {
            var number = randomInt(max) + 1;
            if (values.indexOf(number) < 0 && blocked.indexOf(number) < 0) values.push(number);
        }
        return values.sort(function (a, b) {
            return a - b;
        });
    }

    function escapeHtml(value) {
        return String(value).replace(/[&<>"']/g, function (character) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[character];
        });
    }

    function selectedLabel(name) {
        var select = shell.querySelector('[data-trial-select="' + name + '"]');
        if (select) return select.options[select.selectedIndex].text;
        if (name === 'province' && mode === 'province') {
            var item =
                config.provinces && config.provinces[region] ? config.provinces[region][shell.dataset.province] : null;
            return item ? item.label : '';
        }
        return '';
    }

    function selectedValue(name) {
        var select = shell.querySelector('[data-trial-select="' + name + '"]');
        if (select) return select.value;
        return name === 'province' && mode === 'province' ? shell.dataset.province : '';
    }

    function updateProvinceNav() {
        if (!nav || (mode !== 'xsmn' && mode !== 'xsmt' && mode !== 'province')) return;
        var province = selectedValue('province');
        var data = config.provinces && config.provinces[region] ? config.provinces[region][province] : null;
        if (!data) {
            nav.className = groupNavClass;
            nav.innerHTML = groupNavHtml;
            return;
        }
        var items = [
            ['XS ' + data.label, data.result, false],
            ['Lô gan ' + data.label, data.logan, false],
            ['Quay thử ' + data.label, data.trial, true],
            ['Dự đoán ' + data.label, data.prediction, false],
        ];
        nav.className = 'xp-trial-nav xp-is-province';
        nav.setAttribute('aria-label', 'Công cụ chuyên sâu ' + data.label);
        nav.innerHTML = items
            .map(function (item) {
                return (
                    '<a href="' +
                    escapeHtml(item[1]) +
                    '"' +
                    (item[2] ? ' aria-current="page"' : '') +
                    '>' +
                    escapeHtml(item[0]) +
                    '</a>'
                );
            })
            .join('');
    }

    function syncProvinceControls() {
        var province = selectedValue('province');
        var weekday = shell.querySelector('[data-trial-select="weekday"]');
        var weekdayField = shell.querySelector('[data-trial-field="weekday"]');
        if (!weekday || !weekdayField) return;
        weekday.disabled = Boolean(province);
        weekdayField.hidden = Boolean(province);
    }

    function prizeConfig(kind) {
        var north = [
            ['db', 'ĐB', 1, 5],
            ['g1', 'G.1', 1, 5],
            ['g2', 'G.2', 2, 5],
            ['g3', 'G.3', 6, 5],
            ['g4', 'G.4', 4, 4],
            ['g5', 'G.5', 6, 4],
            ['g6', 'G.6', 3, 3],
            ['g7', 'G.7', 4, 2],
        ];
        var province = [
            ['g8', 'G.8', 1, 2],
            ['g7', 'G.7', 1, 3],
            ['g6', 'G.6', 3, 4],
            ['g5', 'G.5', 1, 4],
            ['g4', 'G.4', 7, 5],
            ['g3', 'G.3', 2, 5],
            ['g2', 'G.2', 1, 5],
            ['g1', 'G.1', 1, 5],
            ['db', 'ĐB', 1, 6],
        ];
        return kind === 'xsmb' ? north : province;
    }

    function createDraw(kind) {
        var draw = {};
        prizeConfig(kind).forEach(function (prize) {
            draw[prize[0]] = [];
            for (var index = 0; index < prize[2]; index++) draw[prize[0]].push(digits(prize[3]));
        });
        return draw;
    }

    function pendingNumbers(values, prize, drawId) {
        return values
            .map(function (number) {
                return (
                    '<span class="xp-number-pending" data-trial-value="' +
                    number +
                    '" data-trial-prize="' +
                    prize +
                    '" data-trial-draw="' +
                    escapeHtml(drawId) +
                    '"' +
                    (prize === 'db' ? ' data-trial-special="1"' : '') +
                    ' aria-label="Đang chờ kết quả"><i aria-hidden="true"></i></span>'
                );
            })
            .join('');
    }

    function digitFilters() {
        return (
            '<div class="xp-digit-filters" role="group" aria-label="Chọn dạng hiển thị số">' +
            '<button type="button" data-xoso-digits="all" aria-pressed="true">Tất cả</button>' +
            '<button type="button" data-xoso-digits="2" aria-pressed="false">2 số</button>' +
            '<button type="button" data-xoso-digits="3" aria-pressed="false">3 số</button></div>'
        );
    }

    function groupLoto(numbers) {
        var heads = Array.from({ length: 10 }, function () {
            return [];
        });
        var tails = Array.from({ length: 10 }, function () {
            return [];
        });
        numbers.forEach(function (number) {
            var value = String(number).slice(-2).padStart(2, '0');
            heads[Number(value.charAt(0))].push(value);
            tails[Number(value.charAt(1))].push(value);
        });
        return { heads: heads, tails: tails };
    }

    function lotoValues(values) {
        if (!values.length) return '<span class="xp-loto-empty">—</span>';
        var counts = {};
        values.forEach(function (value) {
            counts[value] = (counts[value] || 0) + 1;
        });
        return Object.keys(counts)
            .map(function (value) {
                return (
                    '<span class="xp-loto-number">' +
                    value +
                    (counts[value] > 1 ? '<sup>' + counts[value] + '</sup>' : '') +
                    '</span>'
                );
            })
            .join('');
    }

    function lotoTable(numbers, label) {
        var groups = groupLoto(numbers);
        var rows = '';
        for (var digit = 0; digit <= 9; digit++) {
            rows +=
                '<tr><th scope="row">' +
                digit +
                '</th><td>' +
                lotoValues(groups.heads[digit]) +
                '</td><th scope="row">' +
                digit +
                '</th><td>' +
                lotoValues(groups.tails[digit]) +
                '</td></tr>';
        }
        return (
            '<table class="xp-loto-table"><colgroup><col class="xp-loto-digit-col"><col><col class="xp-loto-digit-col"><col></colgroup><thead><tr><th colspan="2">Đầu loto ' +
            escapeHtml(label) +
            '</th><th colspan="2">Đuôi loto ' +
            escapeHtml(label) +
            '</th></tr></thead><tbody>' +
            rows +
            '</tbody></table>'
        );
    }

    function stackedLotoTables(numbers, label) {
        var groups = groupLoto(numbers);
        return (
            '<div class="xp-loto-stacked">' +
            [
                ['Đầu', groups.heads],
                ['Đuôi', groups.tails],
            ]
                .map(function (group) {
                    var rows = '';
                    for (var digit = 0; digit <= 9; digit++)
                        rows +=
                            '<tr><th scope="row">' + digit + '</th><td>' + lotoValues(group[1][digit]) + '</td></tr>';
                    return (
                        '<table class="xp-loto-table xp-loto-table-single"><colgroup><col class="xp-loto-digit-col"><col></colgroup><thead><tr><th colspan="2">' +
                        group[0] +
                        ' loto ' +
                        escapeHtml(label) +
                        '</th></tr></thead><tbody>' +
                        rows +
                        '</tbody></table>'
                    );
                })
                .join('') +
            '</div>'
        );
    }

    function singleResultBoard(kind, title, isProvince, drawId) {
        var draw = createDraw(kind);
        var rows = prizeConfig(kind)
            .map(function (prize) {
                return (
                    '<tr class="xp-prize-row xp-prize-row-' +
                    prize[0] +
                    '"><th scope="row">' +
                    prize[1] +
                    '</th><td>' +
                    pendingNumbers(draw[prize[0]], prize[0], drawId) +
                    '</td></tr>'
                );
            })
            .join('');
        var classes = 'xp-result-card' + (isProvince ? ' xp-province-result-card' : '');
        var tableClass = kind === 'xsmb' ? 'xp-result-table-north' : 'xp-result-table-province';
        var table = '<table class="xp-result-table ' + tableClass + '"><tbody>' + rows + '</tbody></table>';
        var body;
        if (isProvince) {
            body =
                '<div class="xp-province-result-grid">' +
                table +
                '<div class="xp-province-loto" data-trial-loto="' +
                escapeHtml(drawId) +
                '" data-loto-label="' +
                escapeHtml(title) +
                '" data-loto-stacked="1">' +
                stackedLotoTables([], title) +
                '</div></div><div class="xp-result-tools">' +
                digitFilters() +
                '</div>';
        } else {
            body =
                table +
                '<div class="xp-result-tools">' +
                digitFilters() +
                '</div><div class="xp-loto-panels"><div class="xp-loto-panel" data-trial-loto="' +
                escapeHtml(drawId) +
                '" data-loto-label="miền Bắc">' +
                lotoTable([], 'miền Bắc') +
                '</div></div>';
        }
        return {
            html:
                '<section class="' +
                classes +
                '" data-xoso-region="trial-' +
                escapeHtml(drawId) +
                '"><header class="xp-result-card-header"><h2>' +
                escapeHtml(title) +
                '</h2><span class="xp-result-draw">Đang quay</span></header>' +
                body +
                '</section>',
            summary: title + ' ĐB ' + draw.db[0],
        };
    }

    function multiRegionBoard(kind, slugs) {
        var provinces = slugs
            .map(function (slug) {
                var item = config.provinces[kind] ? config.provinces[kind][slug] : null;
                return item ? { slug: slug, label: item.label, draw: createDraw(kind) } : null;
            })
            .filter(Boolean);
        var regionLabel = kind === 'xsmn' ? 'Xổ số miền Nam' : 'Xổ số miền Trung';
        var heading =
            '<tr><th scope="col">Giải</th>' +
            provinces
                .map(function (item) {
                    return '<th scope="col">' + escapeHtml(item.label) + '</th>';
                })
                .join('') +
            '</tr>';
        var rows = prizeConfig(kind)
            .map(function (prize) {
                var cells = provinces
                    .map(function (item) {
                        return '<td>' + pendingNumbers(item.draw[prize[0]], prize[0], item.slug) + '</td>';
                    })
                    .join('');
                return (
                    '<tr class="xp-prize-row xp-prize-row-' +
                    prize[0] +
                    '"><th scope="row">' +
                    prize[1] +
                    '</th>' +
                    cells +
                    '</tr>'
                );
            })
            .join('');
        var tabs = provinces
            .map(function (item, index) {
                return (
                    '<button type="button" role="tab" data-xoso-loto-tab="xp-trial-loto-' +
                    escapeHtml(item.slug) +
                    '" aria-selected="' +
                    (index === 0 ? 'true' : 'false') +
                    '">' +
                    escapeHtml(item.label) +
                    '</button>'
                );
            })
            .join('');
        var panels = provinces
            .map(function (item, index) {
                return (
                    '<div id="xp-trial-loto-' +
                    escapeHtml(item.slug) +
                    '" class="xp-loto-panel" role="tabpanel" data-trial-loto="' +
                    escapeHtml(item.slug) +
                    '" data-loto-label="' +
                    escapeHtml(item.label) +
                    '"' +
                    (index ? ' hidden' : '') +
                    '>' +
                    lotoTable([], item.label) +
                    '</div>'
                );
            })
            .join('');
        return {
            html:
                '<section class="xp-result-card" data-xoso-region="trial-' +
                kind +
                '"><header class="xp-result-card-header"><h2>' +
                regionLabel +
                '</h2><span class="xp-result-draw">Đang quay</span></header><div class="xp-result-scroll"><table class="xp-result-table xp-result-table-multi"><thead>' +
                heading +
                '</thead><tbody>' +
                rows +
                '</tbody></table></div><div class="xp-result-tools">' +
                digitFilters() +
                '<div class="xp-province-tabs" role="tablist">' +
                tabs +
                '</div></div><div class="xp-loto-panels">' +
                panels +
                '</div></section>',
            summary: provinces
                .map(function (item) {
                    return item.label + ' ĐB ' + item.draw.db[0];
                })
                .join(' · '),
        };
    }

    function vietlottBoard(game) {
        var isPower = game === 'power655';
        var max = isPower ? 55 : 45;
        var values = uniqueNumbers(max, 6);
        var special = isPower ? uniqueNumbers(max, 1, values)[0] : null;
        var balls = values
            .map(function (number) {
                return '<span class="xp-trial-ball">' + String(number).padStart(2, '0') + '</span>';
            })
            .join('');
        if (special)
            balls +=
                '<span class="xp-trial-ball xp-is-special" title="Số đặc biệt">' +
                String(special).padStart(2, '0') +
                '</span>';
        var title = isPower ? 'Power 6/55' : 'Mega 6/45';
        return {
            html:
                '<section class="xp-trial-board"><header><h3>' +
                title +
                '</h3><span>6 số không trùng</span></header><div class="xp-trial-vietlott">' +
                balls +
                '</div></section>',
            summary:
                title +
                ' ' +
                values
                    .map(function (number) {
                        return String(number).padStart(2, '0');
                    })
                    .join('-'),
        };
    }

    function prepareDraw() {
        var block;
        if (mode === 'xsmb') {
            block = singleResultBoard('xsmb', 'Xổ số miền Bắc', false, 'mb');
        } else if (mode === 'xsmn' || mode === 'xsmt' || mode === 'province') {
            var province = selectedValue('province');
            if (province) {
                block = singleResultBoard(region, selectedLabel('province'), true, province);
            } else {
                var weekday = selectedValue('weekday');
                var schedule =
                    config.schedule && config.schedule[region] && config.schedule[region][weekday]
                        ? config.schedule[region][weekday]
                        : [];
                block = multiRegionBoard(region, schedule);
            }
            updateProvinceNav();
        } else {
            block = vietlottBoard(selectedValue('game'));
        }
        results.innerHTML = block.html;
        return block.summary;
    }

    function revealedNumbers(drawId) {
        return Array.from(
            results.querySelectorAll('.xp-result-number[data-trial-draw="' + CSS.escape(drawId) + '"]')
        ).map(function (number) {
            return number.dataset.number;
        });
    }

    function refreshLoto() {
        results.querySelectorAll('[data-trial-loto]').forEach(function (target) {
            var numbers = revealedNumbers(target.dataset.trialLoto);
            var label = target.dataset.lotoLabel || '';
            target.innerHTML = target.dataset.lotoStacked
                ? stackedLotoTables(numbers, label)
                : lotoTable(numbers, label);
        });
    }

    function applyDigitFilter(card, digitsValue) {
        card.querySelectorAll('[data-xoso-digits]').forEach(function (filter) {
            filter.setAttribute('aria-pressed', filter.dataset.xosoDigits === digitsValue ? 'true' : 'false');
        });
        card.querySelectorAll('.xp-result-number[data-number]').forEach(function (number) {
            var original = number.dataset.number;
            number.textContent = digitsValue === 'all' ? original : original.slice(-Number(digitsValue));
        });
    }

    function activateLotoTab(card, targetId) {
        card.querySelectorAll('[data-xoso-loto-tab]').forEach(function (tab) {
            tab.setAttribute('aria-selected', tab.dataset.xosoLotoTab === targetId ? 'true' : 'false');
        });
        card.querySelectorAll('.xp-loto-panel[id]').forEach(function (panel) {
            panel.hidden = panel.id !== targetId;
        });
    }

    results.addEventListener('click', function (event) {
        var card = event.target.closest('[data-xoso-region]');
        if (!card) return;
        var filter = event.target.closest('[data-xoso-digits]');
        if (filter) {
            digitSelections[card.dataset.xosoRegion] = filter.dataset.xosoDigits;
            applyDigitFilter(card, filter.dataset.xosoDigits);
            return;
        }
        var tab = event.target.closest('[data-xoso-loto-tab]');
        if (tab) activateLotoTab(card, tab.dataset.xosoLotoTab);
    });

    function pendingSequence() {
        var pending = Array.from(results.querySelectorAll('[data-trial-value]'));
        if (mode !== 'xsmb') return pending;
        var order = ['g7', 'g6', 'g5', 'g4', 'g3', 'g2', 'g1', 'db'];
        return order.reduce(function (sequence, prize) {
            return sequence.concat(
                pending.filter(function (item) {
                    return item.dataset.trialPrize === prize;
                })
            );
        }, []);
    }

    function revealNumber(pending) {
        var value = pending.dataset.trialValue;
        var drawId = pending.dataset.trialDraw;
        var special = pending.dataset.trialSpecial === '1';
        var number = document.createElement('strong');
        number.className = 'xp-result-number' + (special ? ' xp-result-number-db' : '');
        number.dataset.number = value;
        number.dataset.trialDraw = drawId;
        number.textContent = value;
        var card = pending.closest('[data-xoso-region]');
        pending.replaceWith(number);
        if (card) applyDigitFilter(card, digitSelections[card.dataset.xosoRegion] || 'all');
        refreshLoto();
    }

    function nowLabel() {
        return new Intl.DateTimeFormat('vi-VN', {
            timeZone: 'Asia/Ho_Chi_Minh',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            day: '2-digit',
            month: '2-digit',
            year: 'numeric',
        }).format(new Date());
    }

    function readHistory() {
        var items = [];
        try {
            items = JSON.parse(sessionStorage.getItem(historyKey) || '[]');
        } catch (e) {}
        items = Array.isArray(items)
            ? items.filter(function (item) {
                  return Date.now() - Number(item.created || 0) < historyTtl;
              })
            : [];
        try {
            sessionStorage.setItem(historyKey, JSON.stringify(items));
        } catch (e) {}
        return items;
    }

    function renderHistory() {
        var items = readHistory();
        window.clearTimeout(historyCleanupTimer);
        if (!items.length) {
            historyBox.innerHTML = '<p>Chưa có lượt quay nào.</p>';
            return;
        }
        historyBox.innerHTML =
            '<ul>' +
            items
                .map(function (item) {
                    return (
                        '<li><strong>' +
                        escapeHtml(item.time) +
                        '</strong><span>' +
                        escapeHtml(item.summary) +
                        '</span></li>'
                    );
                })
                .join('') +
            '</ul>';
        var nextExpiry = Math.min.apply(
            null,
            items.map(function (item) {
                return Number(item.created) + historyTtl;
            })
        );
        historyCleanupTimer = window.setTimeout(renderHistory, Math.max(1000, nextExpiry - Date.now() + 100));
    }

    function saveHistory(summary, label) {
        var items = readHistory();
        items.unshift({ time: label, summary: summary, created: Date.now() });
        try {
            sessionStorage.setItem(historyKey, JSON.stringify(items.slice(0, 5)));
        } catch (e) {}
        renderHistory();
    }

    function prepare() {
        window.clearInterval(animationTimer);
        prepareDraw();
        status.textContent = 'Sẵn sàng quay';
        time.textContent = '';
        if (button) {
            button.disabled = false;
            button.classList.remove('xp-is-spinning');
        }
    }

    function run() {
        window.clearInterval(animationTimer);
        var summary = prepareDraw();
        var queue = pendingSequence();
        if (!queue.length) {
            var instantLabel = nowLabel();
            time.textContent = instantLabel;
            status.textContent = 'Đã hoàn tất lượt quay';
            saveHistory(summary, instantLabel);
            return;
        }
        if (button) {
            button.disabled = true;
            button.classList.add('xp-is-spinning');
        }
        status.textContent = 'Đang quay từng số…';
        var index = 0;
        animationTimer = window.setInterval(function () {
            revealNumber(queue[index]);
            index++;
            if (index >= queue.length) {
                window.clearInterval(animationTimer);
                var label = nowLabel();
                time.textContent = label;
                status.textContent = 'Đã hoàn tất lượt quay';
                results.querySelectorAll('.xp-result-draw').forEach(function (drawLabel) {
                    drawLabel.textContent = 'Hoàn tất';
                });
                if (button) {
                    button.disabled = false;
                    button.classList.remove('xp-is-spinning');
                }
                saveHistory(summary, label);
            }
        }, 420);
    }

    if (button) button.addEventListener('click', run);
    shell.querySelectorAll('[data-trial-select]').forEach(function (select) {
        select.addEventListener('change', function () {
            syncProvinceControls();
            updateProvinceNav();
            prepare();
        });
    });

    syncProvinceControls();
    renderHistory();
    if (mode === 'xsmb') run();
    else prepare();
})();

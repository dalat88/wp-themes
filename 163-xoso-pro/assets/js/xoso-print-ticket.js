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

    var output = document.querySelector('[data-print-output]');
    if (!output) return;
    var config = jsonData('xp-print-data') || {};
    var region = document.querySelector('[data-ticket-region]');
    var date = document.querySelector('[data-ticket-date]');
    var title = document.querySelector('[data-print-title]');
    var layout = '1';

    function agencyValues() {
        var values = {};
        document.querySelectorAll('[data-agency-input]').forEach(function (input) {
            values[input.dataset.agencyInput] = input.value;
        });
        return values;
    }

    function syncAgency() {
        var values = agencyValues();
        Object.keys(values).forEach(function (key) {
            document.querySelectorAll('[data-agency-output="' + key + '"]').forEach(function (target) {
                target.textContent = values[key];
            });
        });
    }

    function setLayout(value) {
        layout = value;
        var sheet = output.querySelector('[data-ticket-sheet]');
        if (sheet) sheet.dataset.layout = value;
        document.querySelectorAll('[data-ticket-layout]').forEach(function (button) {
            button.setAttribute('aria-pressed', button.dataset.ticketLayout === value ? 'true' : 'false');
        });
    }

    function updateDates(dates, selected) {
        date.innerHTML = dates
            .map(function (value) {
                var parts = value.split('-');
                return (
                    '<option value="' +
                    value +
                    '"' +
                    (value === selected ? ' selected' : '') +
                    '>' +
                    parts.reverse().join('/') +
                    '</option>'
                );
            })
            .join('');
    }

    function loadSheet(useSelectedDate) {
        if (!config.endpoint) return;
        var endpoint = new URL(config.endpoint, window.location.href);
        endpoint.searchParams.set('region', region.value);
        if (useSelectedDate && date.value) endpoint.searchParams.set('date', date.value);
        output.setAttribute('aria-busy', 'true');
        fetch(endpoint.toString(), { headers: { Accept: 'application/json' } })
            .then(function (response) {
                return response.json().then(function (payload) {
                    if (!response.ok || !payload.success) throw new Error(payload.message || 'Không thể tải bảng in.');
                    return payload;
                });
            })
            .then(function (payload) {
                output.innerHTML = payload.html;
                updateDates(payload.dates, payload.date);
                title.textContent = 'In vé dò - Kết quả xổ số ' + payload.label + ' ngày ' + payload.date_label;
                setLayout(layout);
                syncAgency();
            })
            .catch(function (error) {
                var message = document.createElement('p');
                message.className = 'xp-print-error';
                message.textContent = error.message || 'Không thể tải bảng in.';
                output.replaceChildren(message);
            })
            .finally(function () {
                output.setAttribute('aria-busy', 'false');
            });
    }

    document.querySelectorAll('[data-agency-input]').forEach(function (input) {
        input.addEventListener('input', syncAgency);
    });
    region.addEventListener('change', function () {
        loadSheet(false);
    });
    date.addEventListener('change', function () {
        loadSheet(true);
    });
    document.querySelector('[data-ticket-load]').addEventListener('click', function () {
        loadSheet(true);
    });
    document.addEventListener('click', function (event) {
        var layoutButton = event.target.closest('[data-ticket-layout]');
        if (layoutButton) {
            setLayout(layoutButton.dataset.ticketLayout);
            return;
        }
        if (event.target.closest('[data-ticket-print]')) window.print();
    });
})();

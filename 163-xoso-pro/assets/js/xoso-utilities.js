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

    var config = jsonData('xp-utilities-data') || {};

    function escapeHtml(value) {
        return String(value).replace(/[&<>"']/g, function (character) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[character];
        });
    }

    function normalizeEmbedWidth(value) {
        var normalized = String(value || '').trim();
        var percent = normalized.match(/^(\d{1,3})(?:\.\d+)?%$/);
        if (percent) return Math.min(100, Math.max(10, Number(percent[1]))) + '%';
        if (/^\d{2,4}(?:px)?$/i.test(normalized))
            return String(Math.min(2000, Math.max(200, parseInt(normalized, 10))));
        return '100%';
    }

    function normalizeEmbedHeight(value) {
        var parsed = parseInt(value, 10);
        return String(Math.min(6000, Math.max(500, Number.isFinite(parsed) ? parsed : 1500)));
    }

    document.querySelectorAll('[data-result-checker]').forEach(function (card) {
        var date = card.querySelector('[data-check-date]');
        var province = card.querySelector('[data-check-province]');
        var number = card.querySelector('[data-check-number]');
        var output = card.querySelector('[data-check-result]');
        card.querySelector('form').addEventListener('submit', function (event) {
            event.preventDefault();
            var value = number.value.replace(/\D/g, '');
            if (!date.value || value.length < 2 || value.length > 6) {
                output.className = 'xp-checker-result xp-is-lose';
                output.innerHTML = '<p>Vui lòng nhập đủ ngày và số cần dò.</p>';
                return;
            }
            output.className = 'xp-checker-result xp-is-loading';
            output.innerHTML = '<span class="xp-checker-loader" aria-label="Đang dò kết quả"></span>';
            var endpoint = new URL(config.checkerEndpoint, window.location.href);
            endpoint.searchParams.set('date', date.value);
            endpoint.searchParams.set('province', province.value);
            endpoint.searchParams.set('number', value);
            fetch(endpoint.toString(), { headers: { Accept: 'application/json' } })
                .then(function (response) {
                    return response.json().then(function (payload) {
                        if (!response.ok) throw new Error(payload.message || 'Không thể dò kết quả.');
                        return payload;
                    });
                })
                .then(function (payload) {
                    if (!payload.found_date) {
                        output.className = 'xp-checker-result xp-is-lose';
                        output.innerHTML =
                            '<div class="xp-checker-status"><span class="xp-checker-number">' +
                            escapeHtml(value) +
                            '</span><div><h3>Không có kỳ xổ trong ngày đã chọn</h3><p>' +
                            escapeHtml(payload.label) +
                            ' · ' +
                            escapeHtml(payload.date) +
                            '</p></div></div>';
                        return;
                    }
                    if (payload.matches.length) {
                        output.className = 'xp-checker-result xp-is-win';
                        output.innerHTML =
                            '<div class="xp-checker-status"><span class="xp-checker-number">' +
                            escapeHtml(value) +
                            '</span><div><h3>Vé có kết quả trùng khớp</h3><p>' +
                            escapeHtml(payload.label) +
                            ' · ' +
                            escapeHtml(payload.date) +
                            '</p></div></div><div class="xp-checker-matches">' +
                            payload.matches
                                .map(function (match) {
                                    return (
                                        '<article><small>' +
                                        escapeHtml(match.prize) +
                                        '</small><strong>' +
                                        escapeHtml(match.value) +
                                        '</strong><span>' +
                                        escapeHtml(match.detail || 'Trùng ' + match.digits + ' số cuối') +
                                        '</span></article>'
                                    );
                                })
                                .join('') +
                            '</div>';
                    } else {
                        output.className = 'xp-checker-result xp-is-lose';
                        output.innerHTML =
                            '<div class="xp-checker-status"><span class="xp-checker-number">' +
                            escapeHtml(value) +
                            '</span><div><h3>Không có kết quả trùng khớp</h3><p>' +
                            escapeHtml(payload.label) +
                            ' · ' +
                            escapeHtml(payload.date) +
                            '</p></div></div>';
                    }
                })
                .catch(function (error) {
                    output.className = 'xp-checker-result xp-is-lose';
                    output.innerHTML = '<p>' + escapeHtml(error.message) + '</p>';
                });
        });
    });

    var manager = document.querySelector('[data-embed-manager]');
    if (manager) {
        var widget = manager.querySelector('[data-embed-widget]');
        var width = manager.querySelector('[data-embed-width]');
        var height = manager.querySelector('[data-embed-height]');
        var color = manager.querySelector('[data-embed-color]');
        var code = manager.querySelector('[data-embed-code]');
        var preview = manager.querySelector('[data-embed-preview]');
        function updateEmbed(resetHeight) {
            if (resetHeight) height.value = widget.options[widget.selectedIndex].dataset.height || '1180';
            var safeWidth = normalizeEmbedWidth(width.value);
            var safeHeight = normalizeEmbedHeight(height.value);
            var embedUrl = new URL(config.embedBase + widget.value + '/', window.location.href);
            embedUrl.searchParams.set('mau', color.value);
            var src = embedUrl.toString();
            code.value =
                '<iframe src="' +
                src +
                '" title="Kết quả xổ số" width="' +
                safeWidth +
                '" height="' +
                safeHeight +
                '" loading="lazy" scrolling="auto" referrerpolicy="strict-origin-when-cross-origin" sandbox="allow-scripts allow-same-origin"></iframe>';
            preview.src = src;
            preview.style.height = safeHeight + 'px';
        }
        widget.addEventListener('change', function () {
            updateEmbed(true);
        });
        width.addEventListener('input', function () {
            updateEmbed(false);
        });
        height.addEventListener('input', function () {
            updateEmbed(false);
        });
        color.addEventListener('change', function () {
            updateEmbed(false);
        });
        manager.querySelector('[data-embed-copy]').addEventListener('click', function (event) {
            var button = event.currentTarget;
            var originalLabel = button.textContent;
            var copied = function () {
                button.textContent = 'Đã sao chép';
                window.setTimeout(function () {
                    button.textContent = originalLabel;
                }, 1800);
            };
            var legacyCopy = function () {
                code.focus();
                code.select();
                try {
                    if (document.execCommand('copy')) copied();
                } catch (error) {}
            };
            if (navigator.clipboard && typeof navigator.clipboard.writeText === 'function') {
                navigator.clipboard.writeText(code.value).then(copied).catch(legacyCopy);
                return;
            }
            legacyCopy();
        });
        updateEmbed(false);
    }

    document.addEventListener('click', function (event) {
        var card = event.target.closest('[data-xoso-region]');
        var filter = event.target.closest('[data-xoso-digits]');
        if (!card || !filter) return;
        var digits = filter.dataset.xosoDigits;
        card.querySelectorAll('[data-xoso-digits]').forEach(function (button) {
            button.setAttribute('aria-pressed', button === filter ? 'true' : 'false');
        });
        card.querySelectorAll('.xp-result-number[data-number]').forEach(function (item) {
            var original = item.dataset.number;
            item.textContent = digits === 'all' ? original : original.slice(-Number(digits));
        });
    });
})();

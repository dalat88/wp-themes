(function () {
    'use strict';

    var cardSelector = '.xp-result-card';
    var activeCard = null;
    var activeView = null;
    var returnFocus = null;
    var nativeEntered = false;
    var fitFrame = 0;

    function fullscreenElement() {
        return document.fullscreenElement || document.webkitFullscreenElement || null;
    }

    function updateButton(card, expanded) {
        var button = card.querySelector('[data-xoso-result-zoom]');
        if (!button) return;
        button.setAttribute('aria-pressed', expanded ? 'true' : 'false');
        button.setAttribute('aria-label', expanded ? 'Thu nhỏ bảng số' : 'Phóng lớn bảng số');
        button.setAttribute('title', expanded ? 'Thu nhỏ bảng số' : 'Phóng lớn bảng số');
        var label = button.querySelector('.screen-reader-text');
        if (label) label.textContent = expanded ? 'Thu nhỏ bảng số' : 'Phóng lớn bảng số';
    }

    function resetTable(view) {
        if (!view || !view.table) return;
        view.table.style.width = view.tableWidth;
        view.table.style.zoom = view.tableZoom;
    }

    function restoreView() {
        if (!activeView) return;
        resetTable(activeView);
        if (activeView.headerMarker.parentNode) {
            activeView.headerMarker.parentNode.insertBefore(activeView.header, activeView.headerMarker);
            activeView.headerMarker.remove();
        }
        if (activeView.stageMarker.parentNode) {
            activeView.stageMarker.parentNode.insertBefore(activeView.stage, activeView.stageMarker);
            activeView.stageMarker.remove();
        }
        activeView.shell.remove();
        activeView = null;
    }

    function closeZoom() {
        if (!activeCard) return;
        if (fitFrame) cancelAnimationFrame(fitFrame);
        fitFrame = 0;
        restoreView();
        activeCard.classList.remove('xp-is-zoomed');
        updateButton(activeCard, false);
        document.documentElement.classList.remove('xp-result-zoom-open');
        activeCard = null;
        nativeEntered = false;
        if (returnFocus && document.contains(returnFocus)) returnFocus.focus();
        returnFocus = null;
    }

    function exitZoom() {
        var exit = document.exitFullscreen || document.webkitExitFullscreen;
        if (fullscreenElement() && exit) {
            try {
                var result = exit.call(document);
                if (result && typeof result.catch === 'function') result.catch(closeZoom);
            } catch (error) {
                closeZoom();
            }
            return;
        }
        closeZoom();
    }

    function tableMinimumWidth(stage, table) {
        var width = stage.clientWidth;
        if (!table || !table.classList.contains('xp-result-table-multi')) return width;
        var row = table.tHead && table.tHead.rows.length ? table.tHead.rows[table.tHead.rows.length - 1] : null;
        var columns = row ? row.cells.length : 0;
        return columns > 2 ? Math.max(width, 48 + (columns - 1) * 150) : width;
    }

    function fitZoomTable() {
        fitFrame = 0;
        if (!activeView || !activeView.stage.isConnected) return;
        var stage = activeView.stage;
        var table = activeView.table;
        if (!table) return;
        table.style.zoom = '1';
        var minimumWidth = tableMinimumWidth(stage, table);
        table.style.width = minimumWidth + 'px';
        var availableHeight = Math.max(1, stage.clientHeight - 2);
        var naturalHeight = Math.max(1, table.getBoundingClientRect().height);
        var scale = Math.min(1, availableHeight / naturalHeight);
        if (scale < 0.999) {
            table.style.width = minimumWidth / scale + 'px';
            table.style.zoom = String(scale);
        }
    }

    function scheduleFit() {
        if (!activeView) return;
        if (fitFrame) cancelAnimationFrame(fitFrame);
        fitFrame = requestAnimationFrame(function () {
            fitZoomTable();
            fitFrame = requestAnimationFrame(fitZoomTable);
        });
    }

    function enterZoom(card, button) {
        if (activeCard && activeCard !== card) closeZoom();
        var header = card.querySelector(':scope > .xp-result-card-header');
        var stage = button.closest('.xp-result-zoom-stage-wrapped');
        var table = stage ? stage.querySelector('.xp-result-table') : null;
        if (!header || !stage || !table) return;

        var shell = document.createElement('div');
        shell.className = 'xp-result-zoom-shell';
        shell.setAttribute('role', 'dialog');
        shell.setAttribute('aria-modal', 'true');
        shell.setAttribute('aria-label', 'Bảng kết quả xổ số phóng lớn');
        var headerMarker = document.createComment('xoso-result-header');
        var stageMarker = document.createComment('xoso-result-stage');
        header.parentNode.insertBefore(headerMarker, header);
        stage.parentNode.insertBefore(stageMarker, stage);
        shell.appendChild(header);
        shell.appendChild(stage);
        card.appendChild(shell);

        activeCard = card;
        activeView = {
            shell: shell,
            header: header,
            stage: stage,
            table: table,
            headerMarker: headerMarker,
            stageMarker: stageMarker,
            tableWidth: table.style.width,
            tableZoom: table.style.zoom,
        };
        returnFocus = button;
        nativeEntered = false;
        card.classList.add('xp-is-zoomed');
        updateButton(card, true);
        document.documentElement.classList.add('xp-result-zoom-open');
        scheduleFit();

        var request = shell.requestFullscreen || shell.webkitRequestFullscreen;
        if (!request) return;
        try {
            var result = request.call(shell, { navigationUI: 'hide' });
            if (result && typeof result.catch === 'function') {
                result.catch(function () {});
            }
        } catch (error) {}
    }

    function zoomButton() {
        var button = document.createElement('button');
        button.type = 'button';
        button.className = 'xp-result-zoom-toggle';
        button.setAttribute('data-xoso-result-zoom', '');
        button.setAttribute('aria-pressed', 'false');
        button.setAttribute('aria-label', 'Phóng lớn bảng số');
        button.setAttribute('title', 'Phóng lớn bảng số');
        button.innerHTML = [
            '<svg viewBox="0 0 24 24" aria-hidden="true">',
            '<path class="xp-zoom-icon-expand" d="M4 9V4h5M15 4h5v5M20 15v5h-5M9 20H4v-5"/>',
            '<path class="xp-zoom-icon-collapse" d="M9 4v5H4M15 4v5h5M20 15h-5v5M4 15h5v5"/>',
            '</svg>',
            '<span class="screen-reader-text">Phóng lớn bảng số</span>',
        ].join('');
        return button;
    }

    function resultStage(card) {
        var stage = card.querySelector('.xp-result-zoom-stage-wrapped');
        if (stage) return stage;
        stage = card.querySelector('.xp-result-scroll');
        if (stage) {
            stage.classList.add('xp-result-zoom-stage', 'xp-result-zoom-stage-wrapped');
            return stage;
        }
        var table = card.querySelector('.xp-result-table');
        if (!table) return null;
        stage = document.createElement('div');
        stage.className = 'xp-result-zoom-stage xp-result-zoom-stage-wrapped';
        table.parentNode.insertBefore(stage, table);
        stage.appendChild(table);
        return stage;
    }

    function enhanceCard(card) {
        var header = card.querySelector(':scope > .xp-result-card-header');
        var stage = resultStage(card);
        if (!header || !stage) return;
        var existingButton = stage.querySelector(':scope > [data-xoso-result-zoom]');
        if (card.dataset.xosoZoomReady === '1' && existingButton) return;
        card.dataset.xosoZoomReady = '1';
        stage.classList.add('xp-result-zoom-stage', 'xp-result-zoom-stage-wrapped');
        if (!existingButton) stage.appendChild(zoomButton());
    }

    function enhance(root) {
        if (root.nodeType !== 1 && root.nodeType !== 9 && root.nodeType !== 11) return;
        if (root.nodeType === 1 && root.matches(cardSelector)) enhanceCard(root);
        root.querySelectorAll(cardSelector).forEach(enhanceCard);
    }

    document.addEventListener('click', function (event) {
        var button = event.target.closest('[data-xoso-result-zoom]');
        if (!button) return;
        var card = button.closest(cardSelector);
        if (!card) return;
        if (activeCard === card) exitZoom();
        else enterZoom(card, button);
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && activeCard && !fullscreenElement()) closeZoom();
    });

    function onFullscreenChange() {
        if (!activeCard || !activeView) return;
        if (fullscreenElement() === activeView.shell) {
            nativeEntered = true;
            scheduleFit();
            return;
        }
        if (nativeEntered) closeZoom();
    }

    document.addEventListener('fullscreenchange', onFullscreenChange);
    document.addEventListener('webkitfullscreenchange', onFullscreenChange);
    window.addEventListener('resize', scheduleFit, { passive: true });

    enhance(document);
    if (typeof MutationObserver === 'function') {
        new MutationObserver(function (mutations) {
            if (activeCard && !document.contains(activeCard)) closeZoom();
            mutations.forEach(function (mutation) {
                mutation.addedNodes.forEach(enhance);
            });
            if (activeView) scheduleFit();
        }).observe(document.body, { childList: true, subtree: true });
    }
})();

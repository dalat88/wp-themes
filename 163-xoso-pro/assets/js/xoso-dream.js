(function () {
    'use strict';
    var shell = document.querySelector('[data-xoso-dream]');
    if (!shell) return;

    var dataNode = shell.querySelector('[data-dream-data]');
    var data;
    try {
        data = JSON.parse(dataNode ? dataNode.textContent : '');
    } catch (error) {
        return;
    }

    function openNumberIndex() {
        if (window.location.hash === '#xp-tra-nguoc-con-so') {
            var index = shell.querySelector('#xp-tra-nguoc-con-so');
            if (index) index.open = true;
        }
    }
    openNumberIndex();
    window.addEventListener('hashchange', openNumberIndex);
    var input = shell.querySelector('[data-dream-search]');
    var list = shell.querySelector('[data-dream-list]');
    var count = shell.querySelector('[data-dream-count]');
    var empty = shell.querySelector('[data-dream-empty]');
    var more = shell.querySelector('[data-dream-more]');
    var directory = shell.querySelector('.xp-dream-directory');
    var categories = data.categories || {};
    var pageSize = 12;
    var state = { category: 'all', query: '', number: '', limit: pageSize };
    if (categories[shell.dataset.urlCategory]) state.category = shell.dataset.urlCategory;
    if (/^[0-9]{2}$/.test(shell.dataset.urlNumber || '')) state.number = shell.dataset.urlNumber;
    if (shell.dataset.urlQuery) {
        state.query = shell.dataset.urlQuery;
        input.value = state.query;
    }
    if (shell.dataset.urlCategory === 'numbers' || state.number) {
        var numberIndex = shell.querySelector('.xp-dream-number-index');
        if (numberIndex) numberIndex.open = true;
    }

    function clean(value) {
        return String(value || '')
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/đ/g, 'd')
            .replace(/Đ/g, 'D')
            .toLowerCase()
            .trim();
    }

    var records = (data.entries || []).map(function (row) {
        return {
            row: row,
            search: clean([row[0], row[1], row[4], (row[3] || []).join(' ')].join(' ')),
        };
    });

    function element(tag, className, text) {
        var node = document.createElement(tag);
        if (className) node.className = className;
        if (typeof text !== 'undefined') node.textContent = text;
        return node;
    }

    function createRow(row) {
        var article = element('article', 'xp-dream-item');
        article.setAttribute('role', 'row');

        var name = element('div', 'xp-dream-name');
        name.setAttribute('role', 'cell');
        name.appendChild(element('strong', '', row[0]));
        name.appendChild(element('span', '', categories[row[2]] || row[2]));
        name.appendChild(element('small', '', row[1]));
        article.appendChild(name);

        var numbers = element('div', 'xp-dream-numbers');
        numbers.setAttribute('role', 'cell');
        (row[3] || []).forEach(function (number) {
            var button = element('button', '', number);
            button.type = 'button';
            button.dataset.dreamNumber = number;
            numbers.appendChild(button);
        });
        article.appendChild(numbers);

        var meaning = element('p', '', row[4]);
        meaning.setAttribute('role', 'cell');
        article.appendChild(meaning);
        return article;
    }

    function matches(record) {
        var row = record.row;
        if ('all' !== state.category && row[2] !== state.category) return false;
        if (state.number && (row[3] || []).indexOf(state.number) === -1) return false;
        return !state.query || record.search.indexOf(clean(state.query)) !== -1;
    }

    function updateControls() {
        shell.querySelectorAll('[data-dream-category]').forEach(function (button) {
            button.setAttribute('aria-pressed', button.dataset.dreamCategory === state.category ? 'true' : 'false');
        });
        shell.querySelectorAll('.xp-dream-number-index [data-dream-number]').forEach(function (button) {
            button.setAttribute('aria-pressed', button.dataset.dreamNumber === state.number ? 'true' : 'false');
        });
    }

    function render() {
        var matched = records.filter(matches);
        var fragment = document.createDocumentFragment();
        matched.slice(0, state.limit).forEach(function (record) {
            fragment.appendChild(createRow(record.row));
        });
        list.replaceChildren(fragment);

        count.textContent = matched.length + (state.number ? ' kết quả cho số ' + state.number : ' kết quả');
        empty.hidden = matched.length > 0;
        var remaining = Math.max(0, matched.length - state.limit);
        more.hidden = remaining === 0;
        more.textContent = remaining ? 'Xem thêm ' + Math.min(pageSize, remaining) + ' mục' : 'Xem thêm';
        updateControls();
    }

    function resetState() {
        state.category = 'all';
        state.query = '';
        state.number = '';
        state.limit = pageSize;
        input.value = '';
    }

    function showDirectory() {
        if (directory) directory.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    input.addEventListener('input', function () {
        state.category = 'all';
        state.number = '';
        state.query = input.value;
        state.limit = pageSize;
        render();
    });

    shell.querySelector('[data-dream-clear]').addEventListener('click', function () {
        resetState();
        render();
        input.focus();
    });

    shell.querySelectorAll('[data-dream-category]').forEach(function (button) {
        button.addEventListener('click', function () {
            state.category = button.dataset.dreamCategory;
            state.query = '';
            state.number = '';
            state.limit = pageSize;
            input.value = '';
            render();
        });
    });

    shell.addEventListener('click', function (event) {
        if (!(event.target instanceof Element)) return;
        var numberButton = event.target.closest('[data-dream-number]');
        var pickButton = event.target.closest('[data-dream-pick]');
        if (numberButton && !numberButton.disabled) {
            state.category = 'all';
            state.query = '';
            state.number = numberButton.dataset.dreamNumber;
            state.limit = pageSize;
            input.value = '';
            render();
            showDirectory();
        } else if (pickButton) {
            state.category = 'all';
            state.number = '';
            state.query = pickButton.dataset.dreamPick;
            state.limit = pageSize;
            input.value = pickButton.dataset.dreamPick;
            render();
            showDirectory();
        }
    });

    more.addEventListener('click', function () {
        state.limit += pageSize;
        render();
    });

    render();
})();

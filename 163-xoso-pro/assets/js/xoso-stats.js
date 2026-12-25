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

    var form = document.querySelector('[data-xoso-stats-filter]');
    if (form) {
        form.addEventListener('change', function (event) {
            if (event.target.matches('select')) form.requestSubmit();
        });
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            var option = form.querySelector('[data-xoso-stat-type] option:checked');
            var urls = jsonData('xp-public-url-data');
            var scopeField = form.elements.tinh;
            var scope = scopeField ? scopeField.value : 'mien-bac';
            var number = form.elements.so ? form.elements.so.value : '00';
            form.action =
                urls && urls.stats[option.value]
                    ? urls.stats[option.value]
                          .replace('__SCOPE__', urls.statScopes[scope] || scope)
                          .replace('__RESULT_SCOPE__', urls.resultScopes[scope] || scope)
                          .replace('__NUMBER__', number)
                    : option.dataset.url;
            form.method = 'post';
            form.submit();
        });
    }
    var bookForm = document.querySelector('[data-xoso-book-filter]');
    if (bookForm)
        bookForm.addEventListener('change', function (event) {
            if (event.target.matches('select')) {
                var urls = jsonData('xp-public-url-data');
                var scope = bookForm.elements.tinh ? bookForm.elements.tinh.value : bookForm.dataset.bookRegion;
                var range = bookForm.elements.ky.value + '-ky';
                if (urls)
                    bookForm.action = urls.book
                        .replace('__RESULT_SCOPE__', urls.resultScopes[scope] || scope)
                        .replace('__RANGE__/', range ? range + '/' : '');
                bookForm.requestSubmit();
            }
        });
    document.addEventListener('click', function (event) {
        var button = event.target.closest('[data-xoso-stat-digits]');
        if (!button) return;
        var card = button.closest('.xp-stats-card');
        var mode = button.dataset.xosoStatDigits;
        card.querySelectorAll('[data-xoso-stat-digits]').forEach(function (item) {
            item.setAttribute('aria-pressed', item === button ? 'true' : 'false');
        });
        card.querySelectorAll('.xp-stats-num').forEach(function (number) {
            number.textContent = number.dataset[mode] || number.dataset.full;
        });
    });
})();

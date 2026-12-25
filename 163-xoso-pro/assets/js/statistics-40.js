(function () {
    'use strict';
    const form = document.querySelector('[data-xs40-filter]');
    const data = document.querySelector('[data-xs40-urls]');
    if (!form || !data) return;
    const config = JSON.parse(data.textContent);
    form.addEventListener('submit', function () {
        const type = form.elements.loai ? form.elements.loai.value : config.type;
        if (config.tools.includes(type)) {
            form.action = config.base + type + '/';
            return;
        }
        if (config.product) {
            form.action = config.base + form.elements.product_type.value + '-' + form.elements.product.value + '/';
            return;
        }
        form.action = config.base + type + '-' + form.elements.tinh.value + '/';
    });
})();

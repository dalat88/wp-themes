(function () {
    const rows = [...document.querySelectorAll('.xp-seo-table tbody tr')],
        search = document.getElementById('xp-seo-search'),
        group = document.getElementById('xp-seo-group'),
        visible = document.getElementById('xp-seo-visible');
    function filterRows() {
        const needle = search.value.trim().toLocaleLowerCase('vi'),
            selected = group.value;
        let count = 0;
        rows.forEach((row) => {
            const show =
                (!needle || row.dataset.search.includes(needle)) && (!selected || row.dataset.group === selected);
            row.hidden = !show;
            if (show) count++;
        });
        visible.textContent = count + ' URL';
    }
    function updateCount(field) {
        const output = field.parentNode.querySelector('.xp-seo-count'),
            recommended = Number(output.dataset.recommended),
            length = [...field.value].length;
        output.textContent = length + ' / ' + recommended;
        output.classList.toggle('xp-is-long', length > recommended);
    }
    document.querySelectorAll('.xp-seo-counted').forEach((field) => {
        updateCount(field);
        field.addEventListener('input', () => updateCount(field));
    });
    search.addEventListener('input', filterRows);
    group.addEventListener('change', filterRows);
    filterRows();
})();

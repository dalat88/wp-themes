jQuery(function ($) {
    $('[data-look-image]').each(function () {
        const row = $(this);
        const value = row.find('input');
        const show = row.find('[data-look-show]');
        const clear = row.find('[data-look-clear]');
        row.find('[data-look-pick]').on('click', function () {
            const frame = wp.media({ title: 'Chọn ảnh', library: { type: 'image' }, multiple: false });
            frame.on('select', function () {
                const image = frame.state().get('selection').first().toJSON();
                value.val(image.id);
                show.empty().append($('<img>', { src: image.sizes?.medium?.url || image.url, alt: '' }));
                clear.prop('hidden', false);
            });
            frame.open();
        });
        clear.on('click', function () {
            value.val(0);
            show.empty();
            clear.prop('hidden', true);
        });
    });
});

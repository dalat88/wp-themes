jQuery(function ($) {
    const tabs = $('.bznh-workshop-tabs a');
    const show = function (id) {
        tabs.removeAttr('aria-current')
            .filter('[href="#' + id + '"]')
            .attr('aria-current', 'true');
        $('.bznh-workshop-panel').each(function () {
            this.hidden = this.id !== id;
        });
        const wide = $('#' + id).is('[data-wide]');
        $('.bznh-workshop-grid').toggleClass('bznh-when-wide', wide);
        $('.bznh-workshop-preview').prop('hidden', wide);
    };
    tabs.on('click', function (e) {
        e.preventDefault();
        show(this.hash.slice(1));
        history.replaceState(null, '', this.hash);
    });
    tabs.filter((i, tab) => tab.hash === location.hash).each(() => show(location.hash.slice(1)));
    $('.bznh-workshop form').on('submit', function () {
        $(this)
            .find('input[name=_wp_http_referer]')
            .val((i, v) => v.split('#')[0] + location.hash);
    });

    const preview = document.querySelector('[data-preview]');
    const pickers = $('.bznh-workshop-picker');
    const paint = function () {
        pickers.each(function () {
            preview.style.setProperty(this.dataset.var, this.value);
        });
        preview.style.setProperty(preview.dataset.radiusVar, $('[data-out="radius"]').val() + 'px');
    };
    pickers.on('input', paint);
    $('.bznh-workshop-preset').on('click', function () {
        const palette = JSON.parse(this.dataset.palette);
        pickers.each(function (i) {
            $(this).wpColorPicker('color', palette[i]);
        });
        paint();
    });
    $('[data-out]').on('input', function () {
        $('#bznh-out-' + this.dataset.out).text(this.value);
        paint();
    });
    paint();

    let frame;
    $('[data-logo-pick]').on('click', function () {
        if (!frame) {
            frame = wp.media({ title: 'Chọn logo', library: { type: 'image' }, multiple: false });
            frame.on('select', function () {
                const image = frame.state().get('selection').first().toJSON();
                $('[data-logo-id]').val(image.id);
                $('[data-logo-preview]')
                    .empty()
                    .append($('<img>', { src: image.sizes?.medium?.url || image.url, alt: '' }));
                $('[data-logo-clear]').prop('hidden', false);
            });
        }
        frame.open();
    });
    $('[data-logo-clear]').on('click', function () {
        $('[data-logo-id]').val(0);
        $('[data-logo-preview]').empty();
        this.hidden = true;
    });

    $('[data-limit]').each(function () {
        const out = $(this).parent().find('[data-count]');
        const count = () => {
            out.text(this.value.length).toggleClass('bznh-workshop-long', this.value.length > +this.dataset.limit);
        };
        $(this).on('input', count);
        count();
    });
});

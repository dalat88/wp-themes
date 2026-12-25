jQuery(function ($) {
    $('[data-confirm]').on('click', function () {
        return window.confirm(this.dataset.confirm);
    });
    const changed = function (e, ui) {
        if (ui) {
            e.target.value = ui.color.toString();
        }
        $(e.target).trigger('input');
    };
    $('.bzsa-workshop-picker').wpColorPicker({ change: changed, clear: changed });
});

<?php
defined('ABSPATH') || exit;
(static function (string $skdc_template) {
    require $skdc_template;
})(skdc_view_file(skdc_ctx()['view']));

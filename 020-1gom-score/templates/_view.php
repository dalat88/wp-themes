<?php
defined('ABSPATH') || exit;
(static function (string $gosc_template) {
    require $gosc_template;
})(gosc_view_file(gosc_ctx()['view']));

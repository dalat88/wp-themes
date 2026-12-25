<?php
defined('ABSPATH') || exit;
(static function (string $gocu_template) {
    require $gocu_template;
})(gocu_view_file(gocu_ctx()['view']));

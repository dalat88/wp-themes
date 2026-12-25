<?php
defined('ABSPATH') || exit;
(static function (string $goar_template) {
    require $goar_template;
})(goar_view_file(goar_ctx()['view']));

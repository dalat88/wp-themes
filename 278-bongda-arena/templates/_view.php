<?php
defined('ABSPATH') || exit;
(static function (string $bzar_template) {
    require $bzar_template;
})(bzar_view_file(bzar_ctx()['view']));

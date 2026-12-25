<?php
defined('ABSPATH') || exit;
(static function (string $knbd_template) {
    require $knbd_template;
})(knbd_view_file(knbd_ctx()['view']));

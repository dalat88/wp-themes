<?php
defined('ABSPATH') || exit;
(static function (string $knah_template) {
    require $knah_template;
})(knah_view_file(knah_ctx()['view']));

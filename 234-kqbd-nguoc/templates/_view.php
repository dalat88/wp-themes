<?php
defined('ABSPATH') || exit;
(static function (string $kzng_template) {
    require $kzng_template;
})(kzng_view_file(kzng_ctx()['view']));

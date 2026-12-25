<?php
defined('ABSPATH') || exit;
(static function (string $utng_template) {
    require $utng_template;
})(utng_view_file(utng_ctx()['view']));

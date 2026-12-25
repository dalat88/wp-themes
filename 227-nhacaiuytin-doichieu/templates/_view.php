<?php
defined('ABSPATH') || exit;
(static function (string $utdc_template) {
    require $utdc_template;
})(utdc_view_file(utdc_ctx()['view']));

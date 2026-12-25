<?php
defined('ABSPATH') || exit;
(static function (string $utmw_template) {
    require $utmw_template;
})(utmw_view_file(utmw_ctx()['view']));

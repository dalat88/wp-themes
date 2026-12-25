<?php
defined('ABSPATH') || exit;
(static function (string $utlv_template) {
    require $utlv_template;
})(utlv_view_file(utlv_ctx()['view']));

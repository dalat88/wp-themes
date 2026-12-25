<?php
defined('ABSPATH') || exit;
(static function (string $utli_template) {
    require $utli_template;
})(utli_view_file(utli_ctx()['view']));

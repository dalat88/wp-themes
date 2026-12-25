<?php
defined('ABSPATH') || exit;
(static function (string $utbi_template) {
    require $utbi_template;
})(utbi_view_file(utbi_ctx()['view']));

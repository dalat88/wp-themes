<?php
defined('ABSPATH') || exit;
(static function (string $utou_template) {
    require $utou_template;
})(utou_view_file(utou_ctx()['view']));

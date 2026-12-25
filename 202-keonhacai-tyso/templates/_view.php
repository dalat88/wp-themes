<?php
defined('ABSPATH') || exit;
(static function (string $knlv_template) {
    require $knlv_template;
})(knlv_view_file(knlv_ctx()['view']));

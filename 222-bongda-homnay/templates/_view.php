<?php
defined('ABSPATH') || exit;
(static function (string $bdhn_template) {
    require $bdhn_template;
})(bdhn_view_file(bdhn_ctx()['view']));

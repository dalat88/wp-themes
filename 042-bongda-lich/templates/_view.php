<?php
defined('ABSPATH') || exit;
(static function (string $bdli_template) {
    require $bdli_template;
})(bdli_view_file(bdli_ctx()['view']));

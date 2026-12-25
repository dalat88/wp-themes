<?php
defined('ABSPATH') || exit;
(static function (string $bdtn_template) {
    require $bdtn_template;
})(bdtn_view_file(bdtn_ctx()['view']));

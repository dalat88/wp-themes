<?php
defined('ABSPATH') || exit;
(static function (string $bdl_template) {
    require $bdl_template;
})(bdl_view_file(bdl_ctx()['view']));

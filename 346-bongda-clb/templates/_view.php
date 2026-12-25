<?php
defined('ABSPATH') || exit;
(static function (string $bzcl_template) {
    require $bzcl_template;
})(bzcl_view_file(bzcl_ctx()['view']));

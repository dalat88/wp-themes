<?php
defined('ABSPATH') || exit;
(static function (string $bdtv_template) {
    require $bdtv_template;
})(bdtv_view_file(bdtv_ctx()['view']));

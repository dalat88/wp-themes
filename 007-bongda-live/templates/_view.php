<?php
defined('ABSPATH') || exit;
(static function (string $bdlv_template) {
    require $bdlv_template;
})(bdlv_view_file(bdlv_ctx()['view']));

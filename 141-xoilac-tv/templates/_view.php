<?php
defined('ABSPATH') || exit;
(static function (string $xlt_template) {
    require $xlt_template;
})(xlt_view_file(xlt_ctx()['view']));

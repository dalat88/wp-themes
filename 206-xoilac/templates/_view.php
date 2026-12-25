<?php
defined('ABSPATH') || exit;
(static function (string $xlc_template) {
    require $xlc_template;
})(xlc_view_file(xlc_ctx()['view']));

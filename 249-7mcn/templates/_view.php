<?php
defined('ABSPATH') || exit;
(static function (string $mcn_template) {
    require $mcn_template;
})(mcn_view_file(mcn_ctx()['view']));

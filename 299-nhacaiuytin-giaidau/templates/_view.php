<?php
defined('ABSPATH') || exit;
(static function (string $utgd_template) {
    require $utgd_template;
})(utgd_view_file(utgd_ctx()['view']));

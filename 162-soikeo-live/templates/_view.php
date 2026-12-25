<?php
defined('ABSPATH') || exit;
(static function (string $sklv_template) {
    require $sklv_template;
})(sklv_view_file(sklv_ctx()['view']));

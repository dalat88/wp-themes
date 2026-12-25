<?php
defined('ABSPATH') || exit;
(static function (string $bznh_template) {
    require $bznh_template;
})(bznh_view_file(bznh_ctx()['view']));

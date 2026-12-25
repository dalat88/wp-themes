<?php
defined('ABSPATH') || exit;
(static function (string $gl_template) {
    require $gl_template;
})(gl_view_file(gl_ctx()['view']));

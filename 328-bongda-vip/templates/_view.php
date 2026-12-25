<?php
defined('ABSPATH') || exit;
(static function (string $bzvi_template) {
    require $bzvi_template;
})(bzvi_view_file(bzvi_ctx()['view']));

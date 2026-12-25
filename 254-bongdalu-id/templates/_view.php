<?php
defined('ABSPATH') || exit;
(static function (string $blu_template) {
    require $blu_template;
})(blu_view_file(blu_ctx()['view']));

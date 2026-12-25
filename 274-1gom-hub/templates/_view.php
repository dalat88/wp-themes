<?php
defined('ABSPATH') || exit;
(static function (string $gohu_template) {
    require $gohu_template;
})(gohu_view_file(gohu_ctx()['view']));

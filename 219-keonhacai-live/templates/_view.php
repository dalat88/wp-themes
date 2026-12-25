<?php
defined('ABSPATH') || exit;
(static function (string $knl_template) {
    require $knl_template;
})(knl_view_file(knl_ctx()['view']));

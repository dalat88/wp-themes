<?php
defined('ABSPATH') || exit;
(static function (string $knpr_template) {
    require $knpr_template;
})(knpr_view_file(knpr_ctx()['view']));

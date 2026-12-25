<?php
defined('ABSPATH') || exit;
(static function (string $knk_template) {
    require $knk_template;
})(knk_view_file(knk_ctx()['view']));

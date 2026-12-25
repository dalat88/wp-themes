<?php
defined('ABSPATH') || exit;
(static function (string $knm_template) {
    require $knm_template;
})(knm_view_file(knm_ctx()['view']));

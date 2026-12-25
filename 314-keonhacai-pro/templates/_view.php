<?php
defined('ABSPATH') || exit;
(static function (string $knp_template) {
    require $knp_template;
})(knp_view_file(knp_ctx()['view']));

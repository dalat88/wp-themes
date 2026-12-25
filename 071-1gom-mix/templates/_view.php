<?php
defined('ABSPATH') || exit;
(static function (string $gomx_template) {
    require $gomx_template;
})(gomx_view_file(gomx_ctx()['view']));

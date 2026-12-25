<?php
defined('ABSPATH') || exit;
(static function (string $knmw_template) {
    require $knmw_template;
})(knmw_view_file(knmw_ctx()['view']));

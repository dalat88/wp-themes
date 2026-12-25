<?php
defined('ABSPATH') || exit;
(static function (string $knc_template) {
    require $knc_template;
})(knc_view_file(knc_ctx()['view']));

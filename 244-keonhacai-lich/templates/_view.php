<?php
defined('ABSPATH') || exit;
(static function (string $knli_template) {
    require $knli_template;
})(knli_view_file(knli_ctx()['view']));

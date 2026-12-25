<?php
defined('ABSPATH') || exit;
(static function (string $knts_template) {
    require $knts_template;
})(knts_view_file(knts_ctx()['view']));

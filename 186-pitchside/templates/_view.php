<?php
defined('ABSPATH') || exit;
(static function (string $ps_template) {
    require $ps_template;
})(ps_view_file(ps_ctx()['view']));

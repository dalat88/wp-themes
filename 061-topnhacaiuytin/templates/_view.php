<?php
defined('ABSPATH') || exit;
(static function (string $tnu_template) {
    require $tnu_template;
})(tnu_view_file(tnu_ctx()['view']));

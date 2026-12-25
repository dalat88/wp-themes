<?php
defined('ABSPATH') || exit;
(static function (string $skvd_template) {
    require $skvd_template;
})(skvd_view_file(skvd_ctx()['view']));

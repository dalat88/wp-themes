<?php
defined('ABSPATH') || exit;
(static function (string $kbo_template) {
    require $kbo_template;
})(kbo_view_file(kbo_ctx()['view']));

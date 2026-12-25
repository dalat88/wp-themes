<?php
defined('ABSPATH') || exit;
(static function (string $kngd_template) {
    require $kngd_template;
})(kngd_view_file(kngd_ctx()['view']));

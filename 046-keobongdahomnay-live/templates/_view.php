<?php
defined('ABSPATH') || exit;
(static function (string $kbl_template) {
    require $kbl_template;
})(kbl_view_file(kbl_ctx()['view']));

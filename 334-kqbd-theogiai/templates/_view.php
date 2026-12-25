<?php
defined('ABSPATH') || exit;
(static function (string $kztg_template) {
    require $kztg_template;
})(kztg_view_file(kztg_ctx()['view']));

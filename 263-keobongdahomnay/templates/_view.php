<?php
defined('ABSPATH') || exit;
(static function (string $kbh_template) {
    require $kbh_template;
})(kbh_view_file(kbh_ctx()['view']));

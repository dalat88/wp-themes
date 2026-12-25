<?php
defined('ABSPATH') || exit;
(static function (string $kzhn_template) {
    require $kzhn_template;
})(kzhn_view_file(kzhn_ctx()['view']));

<?php
defined('ABSPATH') || exit;
(static function (string $knou_template) {
    require $knou_template;
})(knou_view_file(knou_ctx()['view']));

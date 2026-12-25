<?php
defined('ABSPATH') || exit;
(static function (string $kqb_template) {
    require $kqb_template;
})(kqb_view_file(kqb_ctx()['view']));

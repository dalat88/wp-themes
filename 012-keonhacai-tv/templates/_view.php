<?php
defined('ABSPATH') || exit;
(static function (string $knt_template) {
    require $knt_template;
})(knt_view_file(knt_ctx()['view']));

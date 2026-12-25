<?php
defined('ABSPATH') || exit;
(static function (string $kf_template) {
    require $kf_template;
})(kf_view_file(kf_ctx()['view']));

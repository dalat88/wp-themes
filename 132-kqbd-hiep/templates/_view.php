<?php
defined('ABSPATH') || exit;
(static function (string $kzhi_template) {
    require $kzhi_template;
})(kzhi_view_file(kzhi_ctx()['view']));

<?php
defined('ABSPATH') || exit;
(static function (string $kzho_template) {
    require $kzho_template;
})(kzho_view_file(kzho_ctx()['view']));

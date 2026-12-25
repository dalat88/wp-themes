<?php
defined('ABSPATH') || exit;
(static function (string $kzca_template) {
    require $kzca_template;
})(kzca_view_file(kzca_ctx()['view']));

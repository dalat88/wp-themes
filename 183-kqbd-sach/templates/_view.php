<?php
defined('ABSPATH') || exit;
(static function (string $kzsa_template) {
    require $kzsa_template;
})(kzsa_view_file(kzsa_ctx()['view']));

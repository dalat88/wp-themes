<?php
defined('ABSPATH') || exit;
(static function (string $kzna_template) {
    require $kzna_template;
})(kzna_view_file(kzna_ctx()['view']));

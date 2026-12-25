<?php
defined('ABSPATH') || exit;
(static function (string $kna_template) {
    require $kna_template;
})(kna_view_file(kna_ctx()['view']));

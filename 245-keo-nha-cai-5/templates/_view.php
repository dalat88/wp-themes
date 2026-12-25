<?php
defined('ABSPATH') || exit;
(static function (string $kni_template) {
    require $kni_template;
})(kni_view_file(kni_ctx()['view']));

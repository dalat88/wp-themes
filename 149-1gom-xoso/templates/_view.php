<?php
defined('ABSPATH') || exit;
(static function (string $goxs_template) {
    require $goxs_template;
})(goxs_view_file(goxs_ctx()['view']));

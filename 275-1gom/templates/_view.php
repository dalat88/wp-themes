<?php
defined('ABSPATH') || exit;
(static function (string $gom_template) {
    require $gom_template;
})(gom_view_file(gom_ctx()['view']));

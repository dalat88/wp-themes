<?php
defined('ABSPATH') || exit;
(static function (string $bdhh_template) {
    require $bdhh_template;
})(bdhh_view_file(bdhh_ctx()['view']));

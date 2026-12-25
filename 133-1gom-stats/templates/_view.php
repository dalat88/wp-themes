<?php
defined('ABSPATH') || exit;
(static function (string $gost_template) {
    require $gost_template;
})(gost_view_file(gost_ctx()['view']));

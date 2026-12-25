<?php
defined('ABSPATH') || exit;
(static function (string $goli_template) {
    require $goli_template;
})(goli_view_file(goli_ctx()['view']));

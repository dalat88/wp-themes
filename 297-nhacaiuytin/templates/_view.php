<?php
defined('ABSPATH') || exit;
(static function (string $ncu_template) {
    require $ncu_template;
})(ncu_view_file(ncu_ctx()['view']));

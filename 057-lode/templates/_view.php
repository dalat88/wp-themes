<?php
defined('ABSPATH') || exit;
(static function (string $lde_template) {
    require $lde_template;
})(lde_view_file(lde_ctx()['view']));

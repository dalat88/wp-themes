<?php
defined('ABSPATH') || exit;
(static function (string $tsh_template) {
    require $tsh_template;
})(tsh_view_file(tsh_ctx()['view']));

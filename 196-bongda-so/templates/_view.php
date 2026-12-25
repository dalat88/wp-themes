<?php
defined('ABSPATH') || exit;
(static function (string $bdso_template) {
    require $bdso_template;
})(bdso_view_file(bdso_ctx()['view']));

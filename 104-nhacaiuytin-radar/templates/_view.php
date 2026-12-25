<?php
defined('ABSPATH') || exit;
(static function (string $utra_template) {
    require $utra_template;
})(utra_view_file(utra_ctx()['view']));

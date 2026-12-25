<?php
defined('ABSPATH') || exit;
(static function (string $bdbh_template) {
    require $bdbh_template;
})(bdbh_view_file(bdbh_ctx()['view']));

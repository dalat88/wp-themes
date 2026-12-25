<?php
defined('ABSPATH') || exit;
(static function (string $skmw_template) {
    require $skmw_template;
})(skmw_view_file(skmw_ctx()['view']));

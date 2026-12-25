<?php
defined('ABSPATH') || exit;
(static function (string $bds_template) {
    require $bds_template;
})(bds_view_file(bds_ctx()['view']));

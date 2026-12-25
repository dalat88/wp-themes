<?php
defined('ABSPATH') || exit;
(static function (string $skgd_template) {
    require $skgd_template;
})(skgd_view_file(skgd_ctx()['view']));

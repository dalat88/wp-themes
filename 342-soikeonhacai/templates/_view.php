<?php
defined('ABSPATH') || exit;
(static function (string $skn_template) {
    require $skn_template;
})(skn_view_file(skn_ctx()['view']));

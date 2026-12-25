<?php
defined('ABSPATH') || exit;
(static function (string $skpr_template) {
    require $skpr_template;
})(skpr_view_file(skpr_ctx()['view']));

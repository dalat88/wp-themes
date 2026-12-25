<?php
defined('ABSPATH') || exit;
(static function (string $ccb_template) {
    require $ccb_template;
})(ccb_view_file(ccb_ctx()['view']));

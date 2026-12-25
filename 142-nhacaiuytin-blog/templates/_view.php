<?php
defined('ABSPATH') || exit;
(static function (string $ncb_template) {
    require $ncb_template;
})(ncb_view_file(ncb_ctx()['view']));

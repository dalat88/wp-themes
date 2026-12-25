<?php
defined('ABSPATH') || exit;
(static function (string $ncp_template) {
    require $ncp_template;
})(ncp_view_file(ncp_ctx()['view']));

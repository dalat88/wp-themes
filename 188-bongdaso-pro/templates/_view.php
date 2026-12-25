<?php
defined('ABSPATH') || exit;
(static function (string $bdp_template) {
    require $bdp_template;
})(bdp_view_file(bdp_ctx()['view']));

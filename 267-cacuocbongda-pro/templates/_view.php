<?php
defined('ABSPATH') || exit;
(static function (string $ccp_template) {
    require $ccp_template;
})(ccp_view_file(ccp_ctx()['view']));

<?php
defined('ABSPATH') || exit;
(static function (string $kql_template) {
    require $kql_template;
})(kql_view_file(kql_ctx()['view']));

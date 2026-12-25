<?php
defined('ABSPATH') || exit;
(static function (string $tls_template) {
    require $tls_template;
})(tls_view_file(tls_ctx()['view']));

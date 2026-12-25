<?php
defined('ABSPATH') || exit;
(static function (string $skli_template) {
    require $skli_template;
})(skli_view_file(skli_ctx()['view']));

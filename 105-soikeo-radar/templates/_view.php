<?php
defined('ABSPATH') || exit;
(static function (string $skra_template) {
    require $skra_template;
})(skra_view_file(skra_ctx()['view']));

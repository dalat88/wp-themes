<?php
defined('ABSPATH') || exit;
(static function (string $skts_template) {
    require $skts_template;
})(skts_view_file(skts_ctx()['view']));

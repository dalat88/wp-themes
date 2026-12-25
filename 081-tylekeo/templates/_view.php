<?php
defined('ABSPATH') || exit;
(static function (string $tlk_template) {
    require $tlk_template;
})(tlk_view_file(tlk_ctx()['view']));

<?php
defined('ABSPATH') || exit;
(static function (string $tlp_template) {
    require $tlp_template;
})(tlp_view_file(tlp_ctx()['view']));

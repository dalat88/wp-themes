<?php
defined('ABSPATH') || exit;
(static function (string $tlh_template) {
    require $tlh_template;
})(tlh_view_file(tlh_ctx()['view']));

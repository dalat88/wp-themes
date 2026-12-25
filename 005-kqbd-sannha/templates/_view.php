<?php
defined('ABSPATH') || exit;
(static function (string $kzcn_template) {
    require $kzcn_template;
})(kzcn_view_file(kzcn_ctx()['view']));

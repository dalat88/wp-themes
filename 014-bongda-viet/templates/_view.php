<?php
defined('ABSPATH') || exit;
(static function (string $bdvn_template) {
    require $bdvn_template;
})(bdvn_view_file(bdvn_ctx()['view']));

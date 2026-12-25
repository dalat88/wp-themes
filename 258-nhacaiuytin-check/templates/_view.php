<?php
defined('ABSPATH') || exit;
(static function (string $ncc_template) {
    require $ncc_template;
})(ncc_view_file(ncc_ctx()['view']));

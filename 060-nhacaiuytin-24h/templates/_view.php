<?php
defined('ABSPATH') || exit;
(static function (string $nch_template) {
    require $nch_template;
})(nch_view_file(nch_ctx()['view']));

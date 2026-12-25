<?php
defined('ABSPATH') || exit;
(static function (string $nct_template) {
    require $nct_template;
})(nct_view_file(nct_ctx()['view']));

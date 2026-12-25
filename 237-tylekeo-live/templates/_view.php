<?php
defined('ABSPATH') || exit;
(static function (string $tll_template) {
    require $tll_template;
})(tll_view_file(tll_ctx()['view']));

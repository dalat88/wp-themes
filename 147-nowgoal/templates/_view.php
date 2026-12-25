<?php
defined('ABSPATH') || exit;
(static function (string $nwg_template) {
    require $nwg_template;
})(nwg_view_file(nwg_ctx()['view']));

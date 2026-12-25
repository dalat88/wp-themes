<?php
defined('ABSPATH') || exit;
(static function (string $gml_template) {
    require $gml_template;
})(gml_view_file(gml_ctx()['view']));

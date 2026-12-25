<?php
defined('ABSPATH') || exit;
(static function (string $md_template) {
    require $md_template;
})(md_view_file(md_ctx()['view']));

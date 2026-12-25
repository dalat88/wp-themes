<?php
defined('ABSPATH') || exit;
(static function (string $tyl_template) {
    require $tyl_template;
})(tyl_view_file(tyl_ctx()['view']));

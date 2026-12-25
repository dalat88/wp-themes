<?php
defined('ABSPATH') || exit;
(static function (string $tln_template) {
    require $tln_template;
})(tln_view_file(tln_ctx()['view']));

<?php
defined('ABSPATH') || exit;
(static function (string $bzde_template) {
    require $bzde_template;
})(bzde_view_file(bzde_ctx()['view']));

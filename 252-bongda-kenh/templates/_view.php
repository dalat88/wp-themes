<?php
defined('ABSPATH') || exit;
(static function (string $bzke_template) {
    require $bzke_template;
})(bzke_view_file(bzke_ctx()['view']));

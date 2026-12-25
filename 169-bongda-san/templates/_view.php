<?php
defined('ABSPATH') || exit;
(static function (string $bzsa_template) {
    require $bzsa_template;
})(bzsa_view_file(bzsa_ctx()['view']));

<?php
defined('ABSPATH') || exit;
(static function (string $kzlu_template) {
    require $kzlu_template;
})(kzlu_view_file(kzlu_ctx()['view']));

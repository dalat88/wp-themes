<?php
defined('ABSPATH') || exit;
(static function (string $gotv_template) {
    require $gotv_template;
})(gotv_view_file(gotv_ctx()['view']));

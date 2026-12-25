<?php
defined('ABSPATH') || exit;
(static function (string $tsk_template) {
    require $tsk_template;
})(tsk_view_file(tsk_ctx()['view']));

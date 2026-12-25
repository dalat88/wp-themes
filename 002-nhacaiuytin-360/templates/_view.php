<?php
defined('ABSPATH') || exit;
(static function (string $utts_template) {
    require $utts_template;
})(utts_view_file(utts_ctx()['view']));

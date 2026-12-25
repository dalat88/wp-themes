<?php
defined('ABSPATH') || exit;
(static function (string $bzba_template) {
    require $bzba_template;
})(bzba_view_file(bzba_ctx()['view']));

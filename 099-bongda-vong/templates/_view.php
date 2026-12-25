<?php
defined('ABSPATH') || exit;
(static function (string $bzvo_template) {
    require $bzvo_template;
})(bzvo_view_file(bzvo_ctx()['view']));

<?php
defined('ABSPATH') || exit;
(static function (string $ft_template) {
    require $ft_template;
})(ft_view_file(ft_ctx()['view']));

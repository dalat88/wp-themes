<?php
defined('ABSPATH') || exit;
$gohu_part = $args['side'] ?? 'all';
if (is_active_sidebar('gohu-beside')) {
    dynamic_sidebar('gohu-beside');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $gohu_part));
}

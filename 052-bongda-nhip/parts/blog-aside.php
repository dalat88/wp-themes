<?php
defined('ABSPATH') || exit;
$bznh_part = $args['side'] ?? 'all';
if (is_active_sidebar('bznh-side')) {
    dynamic_sidebar('bznh-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $bznh_part));
}

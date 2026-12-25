<?php
defined('ABSPATH') || exit;
$bdl_part = $args['side'] ?? 'all';
if (is_active_sidebar('bdl-sidebar')) {
    dynamic_sidebar('bdl-sidebar');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $bdl_part));
}

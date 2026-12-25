<?php
defined('ABSPATH') || exit;
$bzvi_part = $args['side'] ?? 'all';
if (is_active_sidebar('bzvi-side')) {
    dynamic_sidebar('bzvi-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $bzvi_part));
}

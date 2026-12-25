<?php
defined('ABSPATH') || exit;
$bzde_part = $args['side'] ?? 'all';
if (is_active_sidebar('bzde-side')) {
    dynamic_sidebar('bzde-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $bzde_part));
}

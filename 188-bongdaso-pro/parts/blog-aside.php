<?php
defined('ABSPATH') || exit;
$bdp_part = $args['side'] ?? 'all';
if (is_active_sidebar('bdp-side')) {
    dynamic_sidebar('bdp-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $bdp_part));
}

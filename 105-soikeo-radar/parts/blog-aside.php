<?php
defined('ABSPATH') || exit;
$skra_part = $args['side'] ?? 'all';
if (is_active_sidebar('skra-side')) {
    dynamic_sidebar('skra-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $skra_part));
}

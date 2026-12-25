<?php
defined('ABSPATH') || exit;
$skn_part = $args['side'] ?? 'all';
if (is_active_sidebar('skn-side')) {
    dynamic_sidebar('skn-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $skn_part));
}

<?php
defined('ABSPATH') || exit;
$knm_part = $args['side'] ?? 'all';
if (is_active_sidebar('knm-side')) {
    dynamic_sidebar('knm-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $knm_part));
}

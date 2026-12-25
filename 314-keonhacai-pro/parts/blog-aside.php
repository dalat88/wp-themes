<?php
defined('ABSPATH') || exit;
$knp_part = $args['side'] ?? 'all';
if (is_active_sidebar('knp-side')) {
    dynamic_sidebar('knp-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $knp_part));
}

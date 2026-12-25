<?php
defined('ABSPATH') || exit;
$lde_part = $args['side'] ?? 'all';
if (is_active_sidebar('lde-side')) {
    dynamic_sidebar('lde-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $lde_part));
}

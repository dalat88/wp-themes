<?php
defined('ABSPATH') || exit;
$ncu_part = $args['side'] ?? 'all';
if (is_active_sidebar('ncu-side')) {
    dynamic_sidebar('ncu-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $ncu_part));
}

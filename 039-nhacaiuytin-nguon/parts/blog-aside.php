<?php
defined('ABSPATH') || exit;
$utng_part = $args['side'] ?? 'all';
if (is_active_sidebar('utng-side')) {
    dynamic_sidebar('utng-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $utng_part));
}

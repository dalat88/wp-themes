<?php
defined('ABSPATH') || exit;
$tnu_part = $args['side'] ?? 'all';
if (is_active_sidebar('tnu-side')) {
    dynamic_sidebar('tnu-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $tnu_part));
}

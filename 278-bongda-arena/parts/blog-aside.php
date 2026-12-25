<?php
defined('ABSPATH') || exit;
$bzar_part = $args['side'] ?? 'all';
if (is_active_sidebar('bzar-side')) {
    dynamic_sidebar('bzar-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $bzar_part));
}

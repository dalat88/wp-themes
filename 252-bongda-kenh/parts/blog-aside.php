<?php
defined('ABSPATH') || exit;
$bzke_part = $args['side'] ?? 'all';
if (is_active_sidebar('bzke-side')) {
    dynamic_sidebar('bzke-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $bzke_part));
}

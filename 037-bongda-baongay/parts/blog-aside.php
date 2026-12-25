<?php
defined('ABSPATH') || exit;
$bzba_part = $args['side'] ?? 'all';
if (is_active_sidebar('bzba-side')) {
    dynamic_sidebar('bzba-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $bzba_part));
}

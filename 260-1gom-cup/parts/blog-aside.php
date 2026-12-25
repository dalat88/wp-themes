<?php
defined('ABSPATH') || exit;
$gocu_part = $args['side'] ?? 'all';
if (is_active_sidebar('gocu-flank')) {
    dynamic_sidebar('gocu-flank');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $gocu_part));
}

<?php
defined('ABSPATH') || exit;
$knbd_part = $args['side'] ?? 'all';
if (is_active_sidebar('knbd-flank')) {
    dynamic_sidebar('knbd-flank');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $knbd_part));
}

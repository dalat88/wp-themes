<?php
defined('ABSPATH') || exit;
$knah_part = $args['side'] ?? 'all';
if (is_active_sidebar('knah-flank')) {
    dynamic_sidebar('knah-flank');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $knah_part));
}

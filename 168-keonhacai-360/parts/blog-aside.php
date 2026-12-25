<?php
defined('ABSPATH') || exit;
$knts_part = $args['side'] ?? 'all';
if (is_active_sidebar('knts-flank')) {
    dynamic_sidebar('knts-flank');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $knts_part));
}

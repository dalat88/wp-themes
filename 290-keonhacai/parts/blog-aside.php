<?php
defined('ABSPATH') || exit;
$knc_part = $args['side'] ?? 'all';
if (is_active_sidebar('knc-flank')) {
    dynamic_sidebar('knc-flank');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $knc_part));
}

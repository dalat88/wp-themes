<?php
defined('ABSPATH') || exit;
$skts_part = $args['side'] ?? 'all';
if (is_active_sidebar('skts-side')) {
    dynamic_sidebar('skts-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $skts_part));
}

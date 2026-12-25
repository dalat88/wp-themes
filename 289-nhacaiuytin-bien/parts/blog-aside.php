<?php
defined('ABSPATH') || exit;
$utbi_part = $args['side'] ?? 'all';
if (is_active_sidebar('utbi-side')) {
    dynamic_sidebar('utbi-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $utbi_part));
}

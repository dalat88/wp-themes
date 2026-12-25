<?php
defined('ABSPATH') || exit;
$utgd_part = $args['side'] ?? 'all';
if (is_active_sidebar('utgd-side')) {
    dynamic_sidebar('utgd-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $utgd_part));
}

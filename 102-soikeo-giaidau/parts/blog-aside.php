<?php
defined('ABSPATH') || exit;
$skgd_part = $args['side'] ?? 'all';
if (is_active_sidebar('skgd-side')) {
    dynamic_sidebar('skgd-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $skgd_part));
}

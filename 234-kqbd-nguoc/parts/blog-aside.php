<?php
defined('ABSPATH') || exit;
$kzng_part = $args['side'] ?? 'all';
if (is_active_sidebar('kzng-side')) {
    dynamic_sidebar('kzng-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $kzng_part));
}

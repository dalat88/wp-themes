<?php
defined('ABSPATH') || exit;
$kbo_part = $args['side'] ?? 'all';
if (is_active_sidebar('kbo-side')) {
    dynamic_sidebar('kbo-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $kbo_part));
}

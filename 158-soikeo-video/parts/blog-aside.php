<?php
defined('ABSPATH') || exit;
$skvd_part = $args['side'] ?? 'all';
if (is_active_sidebar('skvd-side')) {
    dynamic_sidebar('skvd-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $skvd_part));
}

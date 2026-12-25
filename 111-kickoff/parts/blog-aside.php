<?php
defined('ABSPATH') || exit;
$kf_part = $args['side'] ?? 'all';
if (is_active_sidebar('kf-side')) {
    dynamic_sidebar('kf-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $kf_part));
}

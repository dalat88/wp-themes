<?php
defined('ABSPATH') || exit;
$kqb_part = $args['side'] ?? 'all';
if (is_active_sidebar('kqb-side')) {
    dynamic_sidebar('kqb-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $kqb_part));
}

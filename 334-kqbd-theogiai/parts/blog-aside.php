<?php
defined('ABSPATH') || exit;
$kztg_part = $args['side'] ?? 'all';
if (is_active_sidebar('kztg-side')) {
    dynamic_sidebar('kztg-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $kztg_part));
}

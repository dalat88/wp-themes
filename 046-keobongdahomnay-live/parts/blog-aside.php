<?php
defined('ABSPATH') || exit;
$kbl_part = $args['side'] ?? 'all';
if (is_active_sidebar('kbl-side')) {
    dynamic_sidebar('kbl-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $kbl_part));
}

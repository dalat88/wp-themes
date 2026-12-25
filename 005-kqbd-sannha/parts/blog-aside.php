<?php
defined('ABSPATH') || exit;
$kzcn_part = $args['side'] ?? 'all';
if (is_active_sidebar('kzcn-side')) {
    dynamic_sidebar('kzcn-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $kzcn_part));
}

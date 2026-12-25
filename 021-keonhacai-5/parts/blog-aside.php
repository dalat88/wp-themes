<?php
defined('ABSPATH') || exit;
$kna_part = $args['side'] ?? 'all';
if (is_active_sidebar('kna-side')) {
    dynamic_sidebar('kna-side');
} else {
    get_template_part('parts/football-sidebar', null, array('side' => $kna_part));
}
